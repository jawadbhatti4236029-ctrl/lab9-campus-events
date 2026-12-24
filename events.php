<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

const CATEGORIES = ['Workshop', 'Talk', 'Competition', 'Social'];

$messages = [
    'added' => 'The event was added successfully.',
    'deleted' => 'The event was deleted successfully.',
    'notfound' => 'The requested event was not found.',
];

$rawCategory = $_GET['category'] ?? '';
$selectedCategory = is_string($rawCategory) && in_array($rawCategory, CATEGORIES, true)
    ? $rawCategory
    : '';

$rawWhen = $_GET['when'] ?? 'upcoming';
$when = is_string($rawWhen) && in_array($rawWhen, ['upcoming', 'past', 'all'], true)
    ? $rawWhen
    : 'upcoming';

$rawMessage = $_GET['msg'] ?? '';
$message = is_string($rawMessage) && isset($messages[$rawMessage])
    ? $messages[$rawMessage]
    : null;

$rawQuery = $_GET['q'] ?? '';
$query = is_string($rawQuery) ? trim($rawQuery) : '';

$allEvents = array_values(array_filter(loadEvents(), 'is_array'));
$today = date('Y-m-d');
$upcomingEvents = array_filter(
    $allEvents,
    static fn (array $event): bool => isset($event['date']) && (string) $event['date'] >= $today
);
$totalSeats = array_sum(array_column($allEvents, 'seats'));
$categoryCounts = array_count_values(array_column($allEvents, 'category'));

$filteredEvents = array_values(array_filter(
    $allEvents,
    static function (array $event) use ($selectedCategory, $when, $query, $today): bool {
        $eventDate = isset($event['date']) ? (string) $event['date'] : '';
        if ($when === 'upcoming' && ($eventDate === '' || $eventDate < $today)) {
            return false;
        }
        if ($when === 'past' && ($eventDate === '' || $eventDate >= $today)) {
            return false;
        }
        if ($selectedCategory !== '' && ($event['category'] ?? '') !== $selectedCategory) {
            return false;
        }

        $searchableText = implode(' ', array_map(
            static fn (mixed $value): string => is_scalar($value) ? (string) $value : '',
            [
                $event['title'] ?? '',
                $event['description'] ?? '',
                $event['venue'] ?? '',
                $event['category'] ?? '',
            ]
        ));

        return $query === '' || stripos($searchableText, $query) !== false;
    }
));

usort(
    $filteredEvents,
    static fn (array $first, array $second): int => strcmp(
        (string) ($first['date'] ?? ''),
        (string) ($second['date'] ?? '')
    )
);

$pageTitle = 'Events';
$activePage = 'events.php';
require __DIR__ . '/includes/header.php';
?>
<section class="intro">
    <h1>Campus Events</h1>
    <p>Browse campus events, search the list, or narrow it by category and date.</p>
</section>

<?php if ($message !== null): ?>
    <div class="card" role="status"><?= e($message) ?></div>
<?php endif; ?>

<section aria-label="Event statistics">
    <div class="card">
        <h2>Total events</h2>
        <p><?= e(count($allEvents)) ?></p>
    </div>
    <div class="card">
        <h2>Upcoming events</h2>
        <p><?= e(count($upcomingEvents)) ?></p>
    </div>
    <div class="card">
        <h2>Total seats</h2>
        <p><?= e($totalSeats) ?></p>
    </div>
    <div class="card">
        <h2>Categories</h2>
        <p><?= e(count($categoryCounts)) ?></p>
    </div>
</section>

<section class="section-card">
    <h2>Find events</h2>
    <form method="get" action="events.php">
        <label for="q">Search</label>
        <input type="search" id="q" name="q" value="<?= e($query) ?>">

        <label for="category">Category</label>
        <select id="category" name="category">
            <option value="">All categories</option>
            <?php foreach (CATEGORIES as $category): ?>
                <option value="<?= e($category) ?>"<?= $selectedCategory === $category ? ' selected' : '' ?>><?= e($category) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="when">Date</label>
        <select id="when" name="when">
            <option value="upcoming"<?= $when === 'upcoming' ? ' selected' : '' ?>>Upcoming</option>
            <option value="past"<?= $when === 'past' ? ' selected' : '' ?>>Past</option>
            <option value="all"<?= $when === 'all' ? ' selected' : '' ?>>All events</option>
        </select>

        <button type="submit">Apply filters</button>
    </form>
    <p>
        <a href="add.php">Add an event</a> |
        <a href="events.php">Clear filters</a> |
        <a href="export.php">Download CSV</a>
    </p>
</section>

<section class="section-card">
    <h2>Events</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Venue</th>
                    <th>Poster</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($filteredEvents === []): ?>
                    <tr><td colspan="7">No events match these filters.</td></tr>
                <?php else: ?>
                    <?php foreach ($filteredEvents as $ev): ?>
                        <tr>
                            <td><?= e($ev['title'] ?? '') ?></td>
                            <td><?= e($ev['category'] ?? '') ?></td>
                            <td><?= isset($ev['date']) ? e(formatDate((string) $ev['date'])) : '' ?></td>
                            <td><?= e($ev['time'] ?? '') ?></td>
                            <td><?= e($ev['venue'] ?? '') ?></td>
                            <td>
                                <?php if (!empty($ev['poster'])): ?>
                                    <img class="thumb" src="uploads/<?= e(basename((string) $ev['poster'])) ?>" alt="Poster of <?= e($ev['title'] ?? '') ?>">
                                <?php else: ?>
                                    None
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="post" action="delete.php" onsubmit="return confirm('Delete this event?');">
                                    <input type="hidden" name="id" value="<?= e($ev['id'] ?? '') ?>">
                                    <button type="submit" class="danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
