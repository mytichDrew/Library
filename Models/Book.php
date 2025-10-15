<?php
require_once "Model.php";

class Book extends Model
{
    public function getAll()
    {
        $query = "SELECT book.*, category.category_name 
                  FROM book 
                  JOIN category ON book.category_id = category.id";
        return $this->getAllData($query);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM book WHERE id = ?";
        return $this->getOne($query, [$id]);
    }

    public function create($data)
    {
        $query = "INSERT INTO book (title, author, year, qty, category_id)
                  VALUES (?, ?, ?, ?, ?)";
        $conn = $this->connect();
        $stmt = $conn->prepare($query);
        $success = $stmt->execute([
            $data['title'],
            $data['author'],
            $data['year'],
            $data['qty'],
            $data['category_id']
        ]);

        if ($success) {
            return (int)$conn->lastInsertId();
        }

        return false;
    }

    public function update($id, $data)
    {
        $query = "UPDATE book SET title=?, author=?, year=?, qty=?, category_id=? WHERE id=?";
        return $this->execute($query, [
            $data['title'],
            $data['author'],
            $data['year'],
            $data['qty'],
            $data['category_id'],
            $id
        ]);
    }

    public function delete($id)
    {
        $query = "DELETE FROM book WHERE id=?";
        return $this->execute($query, [$id]);
    }
}
