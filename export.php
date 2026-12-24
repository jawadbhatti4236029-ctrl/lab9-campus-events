<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/storage.php';

$events = array_values(array_filter(loadEvents(), 'is_array'));
usort(
    $events,
    static fn (array $first, array $second): int => strcmp(
        (string) ($first['date'] ?? ''),
        (string) ($second['date'] ?? '')
    )
);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="events-' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'wb');
if ($output === false) {
    throw new RuntimeException('Unable to open CSV output stream.');
}

if (fwrite($output, "\xEF\xBB\xBF") !== 3) {
    throw new RuntimeException('Unable to write the UTF-8 BOM.');
}
$columns = ['ID', 'Title', 'Category', 'Date', 'Place', 'Seats', 'Email', 'Description', 'Poster'];
if (fputcsv($output, $columns, ',', '"', '') === false) {
    throw new RuntimeException('Unable to write the CSV header.');
}

foreach ($events as $event) {
    $row = [
        $event['id'] ?? '',
        $event['title'] ?? '',
        $event['category'] ?? '',
        $event['date'] ?? '',
        $event['place'] ?? $event['venue'] ?? '',
        $event['seats'] ?? '',
        $event['email'] ?? '',
        $event['description'] ?? '',
        $event['poster'] ?? '',
    ];
    if (fputcsv($output, $row, ',', '"', '') === false) {
        throw new RuntimeException('Unable to write an event row to the CSV.');
    }
}

fclose($output);
