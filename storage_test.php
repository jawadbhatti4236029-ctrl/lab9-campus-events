<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

$pageTitle = 'Storage Test';
$activePage = 'events.php';
$originalEvents = loadEvents();
$testEvents = $originalEvents;
$temporaryEvent = [
    'id' => nextId($originalEvents),
    'title' => 'Temporary Storage Test Event',
    'description' => 'Temporary record used to verify JSON storage.',
    'date' => '2027-04-01',
    'time' => '09:00',
    'venue' => 'Test Room',
    'category' => 'Test',
    'poster' => null,
];
$lookupPassed = false;
$testError = null;

try {
    $testEvents[] = $temporaryEvent;
    saveEvents($testEvents);
    $lookupPassed = findEvent(loadEvents(), $temporaryEvent['id']) !== null;
} catch (Throwable $error) {
    $testError = $error->getMessage();
} finally {
    saveEvents($originalEvents);
}

require __DIR__ . '/includes/header.php';
?>
<section class="intro">
    <h1>Storage Test</h1>
    <p>This page temporarily adds an event, checks that it can be found, and restores the original events file.</p>
</section>

<section class="section-card">
    <h2>Test result</h2>
    <?php if ($testError !== null): ?>
        <p role="alert">Storage test failed: <?= e($testError) ?></p>
    <?php elseif ($lookupPassed): ?>
        <p>Passed: the temporary event was found. The original events have been restored.</p>
    <?php else: ?>
        <p role="alert">Failed: the temporary event could not be found. The original events have been restored.</p>
    <?php endif; ?>
</section>

<section class="section-card">
    <h2>Seven event records used in the test</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>ID</th><th>Event</th><th>Date</th><th>Venue</th><th>Poster</th></tr>
            </thead>
            <tbody>
                <?php foreach ($testEvents as $event): ?>
                    <tr>
                        <td><?= e($event['id'] ?? '') ?></td>
                        <td><?= e($event['title'] ?? '') ?></td>
                        <td><?= isset($event['date']) ? e(formatDate((string) $event['date'])) : '' ?></td>
                        <td><?= e($event['venue'] ?? '') ?></td>
                        <td><?= e($event['poster'] ?? 'None') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
