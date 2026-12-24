<?php
declare(strict_types=1);

$pageTitle = 'PHP Arrays';
$activePage = 'arrays.php';
require __DIR__ . '/includes/header.php';

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
$event = [
    'title' => 'Campus Welcome Fair',
    'venue' => 'Main Lawn',
    'date' => '2026-09-05',
];
$events = [
    ['title' => 'Campus Welcome Fair', 'category' => 'Community', 'attendees' => 120],
    ['title' => 'Web Technologies Workshop', 'category' => 'Academic', 'attendees' => 45],
    ['title' => 'Spring Music Night', 'category' => 'Arts', 'attendees' => 90],
];
$attendeeCounts = array_column($events, 'attendees');
$totalAttendees = array_sum($attendeeCounts);
$averageAttendees = count($attendeeCounts) > 0 ? $totalAttendees / count($attendeeCounts) : 0;
$eventNames = array_column($events, 'title');
$eventLine = implode(', ', $eventNames);
$eventNameList = explode(', ', $eventLine);
$uniqueCategories = array_values(array_unique(array_column($events, 'category')));
$additionalEvents = [
    ['title' => 'Career Networking Session', 'category' => 'Careers', 'attendees' => 60],
];
$combinedEvents = [...$events, ...$additionalEvents];
$sortedEvents = $events;
usort(
    $sortedEvents,
    static fn (array $first, array $second): int => $first['attendees'] <=> $second['attendees']
);
?>
<section class="intro">
    <h1>PHP Arrays</h1>
    <p>Examples of common PHP array types and operations, using campus event data.</p>
</section>

<section class="section-card">
    <h2>1. Indexed arrays</h2>
    <p>An indexed array uses numeric keys, assigned automatically when values are added.</p>
    <p>Weekdays: <?= e(implode(', ', $days)) ?></p>
    <p>First day: <?= e($days[0]) ?></p>
</section>

<section class="section-card">
    <h2>2. Associative arrays</h2>
    <p>An associative array stores values under named keys.</p>
    <ul class="data-list">
        <li>Event: <?= e($event['title']) ?></li>
        <li>Venue: <?= e($event['venue']) ?></li>
        <li>Date: <?= e(formatDate($event['date'])) ?></li>
    </ul>
</section>

<section class="section-card">
    <h2>3. Arrays of records</h2>
    <p>A multidimensional array can store a list of records, with each record represented by an associative array.</p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Event</th><th>Category</th><th>Attendees</th></tr>
            </thead>
            <tbody>
                <?php foreach ($events as $record): ?>
                    <tr>
                        <td><?= e($record['title']) ?></td>
                        <td><?= e($record['category']) ?></td>
                        <td><?= e($record['attendees']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="section-card">
    <h2>4. Array functions</h2>
    <p>There are <?= e(count($events)) ?> event records and <?= e($totalAttendees) ?> attendees in total.</p>
    <p>Average attendees per event: <?= e(number_format($averageAttendees, 1)) ?></p>
    <p>Event names: <?= e(implode(', ', $eventNames)) ?></p>
</section>

<section class="section-card">
    <h2>5. explode, implode, unique, spread, and sort</h2>
    <p><code>implode()</code> joins an array into a string: <?= e($eventLine) ?></p>
    <p><code>explode()</code> splits that string back into values: <?= e(implode(' | ', $eventNameList)) ?></p>
    <p>Unique categories: <?= e(implode(', ', $uniqueCategories)) ?></p>
    <p>The spread operator adds records to another array; the combined list has <?= e(count($combinedEvents)) ?> records.</p>
    <p>Sorted by attendee count, lowest first:</p>
    <ol class="data-list">
        <?php foreach ($sortedEvents as $record): ?>
            <li><?= e($record['title']) ?> (<?= e($record['attendees']) ?> attendees)</li>
        <?php endforeach; ?>
    </ol>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
