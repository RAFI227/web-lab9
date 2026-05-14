<?php
namespace Tests;

use App\Book;
use PHPUnit\Framework\TestCase;

class BookTest extends TestCase {

    public function testBookCreation(): void {
        $book = new Book(1, '1984', 'George Orwell', 1949);

        $this->assertEquals(1, $book->id);
        $this->assertEquals('1984', $book->title);
        $this->assertEquals('George Orwell', $book->author);
        $this->assertEquals(1949, $book->year);
        $this->assertTrue($book->available);
        $this->assertEquals('print', $book->format);
    }

    public function testBookToArray(): void {
        $book = new Book(2, 'The Great Gatsby', 'F. Scott Fitzgerald', 1925, true, 'ebook');
        $arr  = $book->toArray();

        $this->assertIsArray($arr);
        $this->assertEquals(2, $arr['id']);
        $this->assertEquals('The Great Gatsby', $arr['title']);
        $this->assertEquals('F. Scott Fitzgerald', $arr['author']);
        $this->assertEquals(1925, $arr['year']);
        $this->assertTrue($arr['available']);
        $this->assertEquals('ebook', $arr['format']);
    }

    public function testGetFormatLabelPrint(): void {
        $book = new Book(3, 'Test', 'Author', 2000, true, 'print');
        $this->assertEquals('Бумажная', $book->getFormatLabel());
    }

    public function testGetFormatLabelEbook(): void {
        $book = new Book(4, 'Test', 'Author', 2000, true, 'ebook');
        $this->assertEquals('Электронная', $book->getFormatLabel());
    }

    public function testIsAvailableTrue(): void {
        $book = new Book(5, 'Test', 'Author', 2000, true);
        $this->assertTrue($book->isAvailable());
    }

    public function testIsAvailableFalse(): void {
        $book = new Book(6, 'Test', 'Author', 2000, false);
        $this->assertFalse($book->isAvailable());
    }
}
