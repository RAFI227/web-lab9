<?php
namespace Tests;

use App\BookValidator;
use PHPUnit\Framework\TestCase;

class BookValidatorTest extends TestCase {

    public function testValidBookPassesValidation(): void {
        $data = [
            'title'  => '1984',
            'author' => 'George Orwell',
            'year'   => 1949,
            'format' => 'print',
        ];

        $this->assertTrue(BookValidator::isValid($data));
        $this->assertEmpty(BookValidator::validate($data));
    }

    public function testEmptyTitleFails(): void {
        $data = ['title' => '', 'author' => 'Author', 'year' => 2000, 'format' => 'print'];
        $errors = BookValidator::validate($data);

        $this->assertContains('Название обязательно', $errors);
    }

    public function testEmptyAuthorFails(): void {
        $data = ['title' => 'Book', 'author' => '', 'year' => 2000, 'format' => 'print'];
        $errors = BookValidator::validate($data);

        $this->assertContains('Автор обязателен', $errors);
    }

    public function testInvalidYearFails(): void {
        $data = ['title' => 'Book', 'author' => 'Author', 'year' => 500, 'format' => 'print'];
        $errors = BookValidator::validate($data);

        $this->assertContains('Некорректный год', $errors);
    }

    public function testInvalidFormatFails(): void {
        $data = ['title' => 'Book', 'author' => 'Author', 'year' => 2000, 'format' => 'audio'];
        $errors = BookValidator::validate($data);

        $this->assertContains('Некорректный формат', $errors);
    }

    public function testMultipleErrorsReturned(): void {
        $data   = ['title' => '', 'author' => '', 'year' => 0];
        $errors = BookValidator::validate($data);

        $this->assertGreaterThanOrEqual(2, count($errors));
    }

    // Сломанный тест — для демонстрации падения pipeline (закомментирован)
    // public function testBrokenExample(): void {
    //     $this->assertEquals(2, 1 + 2); // ❌ намеренная ошибка
    // }
}
