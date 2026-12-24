<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Karachi');

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function formatDate(string $date): string
{
    return (new DateTimeImmutable($date))->format('d M Y');
}
