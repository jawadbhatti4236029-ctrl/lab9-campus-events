<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Method not allowed. Delete events using the POST form.';
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false) {
    redirect('events.php?msg=notfound');
}

$events = loadEvents();
$event = findEvent($events, $id);
if ($event === null) {
    redirect('events.php?msg=notfound');
}

if (!empty($event['poster']) && is_scalar($event['poster'])) {
    $posterPath = __DIR__ . "/uploads/" . basename((string) $event['poster']);
    if (is_file($posterPath) && !unlink($posterPath)) {
        throw new RuntimeException('Unable to delete the event poster.');
    }
}

$events = array_values(array_filter(
    $events,
    static fn (mixed $candidate): bool => !is_array($candidate)
        || (int) ($candidate['id'] ?? 0) !== $id
));
saveEvents($events);
redirect('events.php?msg=deleted');
