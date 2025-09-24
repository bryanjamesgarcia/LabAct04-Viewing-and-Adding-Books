<?php
require_once "Database.php";

class Book {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->pdo;
    }


    public function addBook($title, $author, $genre, $year, $publisher, $copies) {
        $sql = "SELECT * FROM book WHERE title = :title AND author = :author";
        $query = $this->pdo->prepare($sql);
        $query->bindParam(":title", $title);
        $query->bindParam(":author", $author);
        $query->execute();

        if ($query->rowCount() > 0) {
            return "error_exists";
        }

        if ($year > date("Y")) {
            return "error_year";
        }

        $sql = "INSERT INTO book (title, author, genre, publication_year, publisher, copies) 
                VALUES (:title, :author, :genre, :year, :publisher, :copies)";
        $query = $this->pdo->prepare($sql);
        $query->bindParam(":title", $title);
        $query->bindParam(":author", $author);
        $query->bindParam(":genre", $genre);
        $query->bindParam(":year", $year);
        $query->bindParam(":publisher", $publisher);
        $query->bindParam(":copies", $copies);

        $query->execute();
        return "success";
    }


    public function getBooks($search = "", $genre = "") {
        $sql = "SELECT * FROM book 
                WHERE title LIKE CONCAT('%', :search, '%') 
                AND genre LIKE CONCAT('%', :genre, '%') 
                ORDER BY title ASC";

        $query = $this->pdo->prepare($sql);
        $query->bindParam(":search", $search);
        $query->bindParam(":genre", $genre);

        if ($query->execute()) {
            return $query->fetchAll();
        } else {
            return null;
        }
    }


    public function deleteBook($id) {
        $sql = "DELETE FROM book WHERE id = :id";
        $query = $this->pdo->prepare($sql);
        $query->bindParam(":id", $id);
        return $query->execute();
    }
}
