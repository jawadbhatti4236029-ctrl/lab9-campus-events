<?php
declare(strict_types=1);

const DATA_FILE = __DIR__ . '/../data/events.json';

function loadEvents(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }

    $json = file_get_contents(DATA_FILE);
    if ($json === false || trim($json) === '') {
        return [];
    }

    try {
        $events = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return [];
    }

    return is_array($events) ? $events : [];
}

function saveEvents(array $events): void
{
    $json = json_encode(
        $events,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    );

    if (file_put_contents(DATA_FILE, $json, LOCK_EX) === false) {
        throw new RuntimeException('Unable to save events to ' . DATA_FILE);
    }
}

function nextId(array $events): int
{
    $highestId = 0;
    foreach ($events as $event) {
        if (is_array($event) && isset($event['id']) && is_numeric($event['id'])) {
            $highestId = max($highestId, (int) $event['id']);
        }
    }

    return $highestId + 1;
}

function findEvent(array $events, int $id): ?array
{
    foreach ($events as $event) {
        if (is_array($event) && isset($event['id']) && (int) $event['id'] === $id) {
            return $event;
        }
    }

    return null;
}
