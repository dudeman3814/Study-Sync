<?php

function getUserDataPath(string $userId): string
{
    if (!preg_match('/^\d{8}$/D', $userId)) {
        throw new InvalidArgumentException('Invalid user ID.');
    }

    return __DIR__ . '/../assets/data/user-' . $userId . '.json';
}

function loadUserData(string $userId): array
{
    $path = getUserDataPath($userId);
    $contents = file_get_contents($path);

    if ($contents === false) {
        throw new RuntimeException('Unable to read user data.');
    }

    $data = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

    if (
        !is_array($data)
        || !isset($data['tasks'])
        || !is_array($data['tasks'])
        || !in_array($data['theme'] ?? null, ['light', 'dark'], true)
    ) {
        throw new UnexpectedValueException('User data has an invalid format.');
    }

    return $data;
}

function saveUserData(string $userId, array $data): void
{
    $path = getUserDataPath($userId);
    $contents = json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );

    if (file_put_contents($path, $contents . PHP_EOL, LOCK_EX) === false) {
        throw new RuntimeException('Unable to save user data.');
    }
}
