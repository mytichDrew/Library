<?php

require_once "Controllers.php";
require_once "models/Category.php";
require_once "models/Book.php";

class BookController extends Controllers
{
    static function index()
    {
        session_start();
        $dataLogin = $_SESSION["is_login"] ?? false;
        $book = new Book();
        $data = $book->getAll();
        return self::view("views/book.php", $data, $dataLogin);
    }

    static function create()
    {
        session_start();
        $role = $_SESSION['role'] ?? null;

        if ($role !== 'admin') {
            return header('Location: /book');
        }

        $category = new Category();
        $book = new Book();
        $data = [
            'categories' => $category->getData(),
            'books' => $book->getAll(),
            'created_id' => null
        ];

        return self::view("views/admin/create_book.php", $data);
    }

    static function store()
    {
        session_start();
        $role = $_SESSION['role'] ?? null;

        if ($role !== 'admin') {
            return header('Location: /book');
        }

        $required = ['title', 'author', 'year', 'qty', 'category_id'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['ERROR'] = "All fields must be filled!";
                return header('Location: /book/create');
            }
        }

        try {
            $book = new Book();
            $createdId = $book->create([
                'title' => $_POST['title'],
                'author' => $_POST['author'],
                'year' => $_POST['year'],
                'qty' => $_POST['qty'],
                'category_id' => $_POST['category_id']
            ]);

            if ($createdId) {
                $_SESSION['SUCCESS'] = "Book created successfully.";
            } else {
                $_SESSION['ERROR'] = "Failed to create book.";
            }

            // Instead of redirecting, render the create page with fresh data and created id
            $category = new Category();
            $books = $book->getAll();
            $data = [
                'categories' => $category->getData(),
                'books' => $books,
                'created_id' => $createdId ? (int)$createdId : null
            ];

            return self::view('views/admin/create_book.php', $data);
        } catch (Throwable $th) {
            $_SESSION['ERROR'] = "Error: " . $th->getMessage();
            return header('Location: /create-book');
        }
    }

    static function edit($id)
    {
        $book = new Book();
        $category = new Category();
        $data = [
            "book" => $book->getById($id),
            "category" => $category->getData()
        ];
        return self::view("views/admin/update_book.php", $data);
    }

    static function update($id)
    {
        $book = new Book();
        $book->update($id, $_POST);
        header("Location: /book");
    }

    static function destroy($id)
    {
        $book = new Book();
        $book->delete($id);
        header("Location: /book");
    }
}
