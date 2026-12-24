<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

const CATEGORIES = ['Workshop', 'Talk', 'Competition', 'Social'];
const UPLOAD_DIR = __DIR__ . "/uploads/";

$pageTitle = 'Add an Event';
$activePage = 'add.php';
$fields = ['title', 'category', 'date', 'place', 'seats', 'email', 'description'];
$old = array_fill_keys($fields, '');
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($fields as $field) {
        $submittedValue = $_POST[$field] ?? '';
        $old[$field] = is_string($submittedValue) ? $submittedValue : '';
    }

    $title = trim($old['title']);
    if (mb_strlen($title) < 3 || mb_strlen($title) > 80) {
        $errors['title'] = 'Title must be between 3 and 80 characters.';
    }

    $category = $old['category'];
    if (!in_array($category, CATEGORIES, true)) {
        $errors['category'] = 'Choose a valid event category.';
    }

    $dateInput = trim($old['date']);
    $eventDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateInput);
    $dateIssues = DateTimeImmutable::getLastErrors();
    if (
        $eventDate === false
        || $eventDate->format('Y-m-d') !== $dateInput
        || ($dateIssues !== false && ($dateIssues['warning_count'] > 0 || $dateIssues['error_count'] > 0))
    ) {
        $errors['date'] = 'Enter a valid event date.';
    } elseif ($eventDate < new DateTimeImmutable('today')) {
        $errors['date'] = 'The event date cannot be in the past.';
    }

    $place = trim($old['place']);
    if ($place === '' || mb_strlen($place) > 60) {
        $errors['place'] = 'Place is required and must be no more than 60 characters.';
    }

    $seats = filter_var(trim($old['seats']), FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 500],
    ]);
    if ($seats === false) {
        $errors['seats'] = 'Seats must be a whole number from 1 to 500.';
    }

    $email = trim($old['email']);
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address.';
    }

    $description = $old['description'];
    if (mb_strlen($description) > 300) {
        $errors['description'] = 'Description must be no more than 300 characters.';
    }

    $poster = null;
    $uploadTmpName = null;
    if (array_key_exists('poster', $_FILES)) {
        $posterFile = $_FILES['poster'];
        if (!is_array($posterFile) || !isset($posterFile['error']) || !is_int($posterFile['error'])) {
            $errors['poster'] = 'The poster upload could not be processed.';
        } elseif ($posterFile['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($posterFile['error'] !== UPLOAD_ERR_OK) {
                $errors['poster'] = 'Poster upload failed with error code ' . $posterFile['error'] . '.';
            } else {
                $uploadSize = $posterFile['size'] ?? null;
                $tmpName = $posterFile['tmp_name'] ?? null;
                if (!is_int($uploadSize) || $uploadSize < 0 || $uploadSize > 1_000_000) {
                    $errors['poster'] = 'Poster file size must not exceed 1,000,000 bytes.';
                } elseif (!is_string($tmpName) || $tmpName === '' || !is_uploaded_file($tmpName)) {
                    $errors['poster'] = 'The uploaded poster file is not valid.';
                } else {
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($tmpName);
                    $finfo->close();
                    $extensions = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp',
                    ];
                    $imageInfo = @getimagesize($tmpName);
                    if (
                        !is_string($mime)
                        || !isset($extensions[$mime])
                        || $imageInfo === false
                        || ($imageInfo['mime'] ?? null) !== $mime
                    ) {
                        $errors['poster'] = 'Poster must be a valid JPEG, PNG, or WebP image.';
                    } else {
                        $poster = bin2hex(random_bytes(8)) . '.' . $extensions[$mime];
                        $uploadTmpName = $tmpName;
                    }
                }
            }
        }
    }

    if ($errors === []) {
        if ($uploadTmpName !== null && $poster !== null && !move_uploaded_file($uploadTmpName, UPLOAD_DIR . $poster)) {
            $errors['poster'] = 'The poster could not be saved.';
            $poster = null;
        }

        if ($errors === []) {
            $events = loadEvents();
            $events[] = [
                'id' => nextId($events),
                'title' => $title,
                'category' => $category,
                'date' => $dateInput,
                'place' => $place,
                'venue' => $place,
                'seats' => $seats,
                'email' => $email,
                'description' => $description,
                'poster' => $poster,
            ];
            saveEvents($events);
            redirect('events.php?msg=added');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="intro">
    <h1>Add an Event</h1>
    <p>Complete the form to add an event to the campus calendar.</p>
</section>

<?php if ($errors !== []): ?>
    <div class="card" role="alert">
        <p>Please correct the following errors:</p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section class="section-card">
    <form method="post" action="add.php" enctype="multipart/form-data" novalidate>
        <p>
            <label for="title">Event title</label><br>
            <input type="text" id="title" name="title" minlength="3" maxlength="80" required value="<?= e($old['title']) ?>">
            <?php if (isset($errors['title'])): ?><span role="alert"><?= e($errors['title']) ?></span><?php endif; ?>
        </p>
        <p>
            <label for="category">Category</label><br>
            <select id="category" name="category" required>
                <option value="">Choose a category</option>
                <?php foreach (CATEGORIES as $categoryOption): ?>
                    <option value="<?= e($categoryOption) ?>"<?= $old['category'] === $categoryOption ? ' selected' : '' ?>><?= e($categoryOption) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])): ?><span role="alert"><?= e($errors['category']) ?></span><?php endif; ?>
        </p>
        <p>
            <label for="date">Date</label><br>
            <input type="date" id="date" name="date" min="<?= e(date('Y-m-d')) ?>" required value="<?= e($old['date']) ?>">
            <?php if (isset($errors['date'])): ?><span role="alert"><?= e($errors['date']) ?></span><?php endif; ?>
        </p>
        <p>
            <label for="place">Place</label><br>
            <input type="text" id="place" name="place" maxlength="60" required value="<?= e($old['place']) ?>">
            <?php if (isset($errors['place'])): ?><span role="alert"><?= e($errors['place']) ?></span><?php endif; ?>
        </p>
        <p>
            <label for="seats">Seats</label><br>
            <input type="number" id="seats" name="seats" min="1" max="500" required value="<?= e($old['seats']) ?>">
            <?php if (isset($errors['seats'])): ?><span role="alert"><?= e($errors['seats']) ?></span><?php endif; ?>
        </p>
        <p>
            <label for="email">Contact email</label><br>
            <input type="email" id="email" name="email" required value="<?= e($old['email']) ?>">
            <?php if (isset($errors['email'])): ?><span role="alert"><?= e($errors['email']) ?></span><?php endif; ?>
        </p>
        <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" maxlength="300" rows="5"><?= e($old['description']) ?></textarea>
            <?php if (isset($errors['description'])): ?><span role="alert"><?= e($errors['description']) ?></span><?php endif; ?>
        </p>
        <p>
            <label for="poster">Poster (optional)</label><br>
            <input type="file" id="poster" name="poster" accept="image/jpeg, image/png, image/webp">
            <?php if (isset($errors['poster'])): ?><span role="alert"><?= e($errors['poster']) ?></span><?php endif; ?>
        </p>
        <p><button type="submit">Add event</button></p>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
