<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/storage.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$categories = ['Workshop', 'Talk', 'Competition', 'Social'];
$rawCategory = $_GET['category'] ?? '';
$category = is_string($rawCategory) && in_array($rawCategory, $categories, true)
    ? $rawCategory
    : '';

$rawWhen = $_GET['when'] ?? 'all';
$when = is_string($rawWhen) && in_array($rawWhen, ['upcoming', 'past', 'all'], true)
    ? $rawWhen
    : 'all';
$today = (new DateTimeImmutable('today', new DateTimeZone('Asia/Karachi')))->format('Y-m-d');

$events = array_values(array_filter(
    loadEvents(),
    static function (mixed $event) use ($category, $when, $today): bool {
        if (!is_array($event)) {
            return false;
        }

        if ($category !== '' && ($event['category'] ?? '') !== $category) {
            return false;
        }

        $eventDate = isset($event['date']) ? (string) $event['date'] : '';
        if ($when === 'upcoming' && ($eventDate === '' || $eventDate < $today)) {
            return false;
        }
        if ($when === 'past' && ($eventDate === '' || $eventDate >= $today)) {
            return false;
        }

        return true;
    }
));

echo json_encode(
    ['count' => count($events), 'events' => $events],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);
