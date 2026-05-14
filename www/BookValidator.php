<?php
namespace App;

class BookValidator {
    public static function validate(array $data): array {
        $errors = [];

        if (empty($data['title'])) {
            $errors[] = 'Название обязательно';
        }

        if (empty($data['author'])) {
            $errors[] = 'Автор обязателен';
        }

        if (empty($data['year']) || (int)$data['year'] < 1000 || (int)$data['year'] > (int)date('Y')) {
            $errors[] = 'Некорректный год';
        }

        if (!empty($data['format']) && !in_array($data['format'], ['print', 'ebook'])) {
            $errors[] = 'Некорректный формат';
        }

        return $errors;
    }

    public static function isValid(array $data): bool {
        return count(self::validate($data)) === 0;
    }
}
