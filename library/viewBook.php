<?php
require_once "Book.php";
$bookObj = new Book();

$search = $genre = "";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $search = isset($_GET["search"]) ? trim(htmlspecialchars($_GET["search"])) : "";
    $genre  = isset($_GET["genre"]) ? trim(htmlspecialchars($_GET["genre"])) : "";
}

$books = $bookObj->getBooks($search, $genre);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
</head>
<body>
    <h1>Books</h1>

  
    <form action="" method="get">
        <label for="search">Search:</label>
        <input type="search" name="search" id="search" placeholder="Title" value="<?= $search ?>">

        <label for="genre">Genre:</label>
        <select name="genre" id="genre">
            <option value="">All</option>
            <option value="Fiction" <?= ($genre == "Fiction") ? "selected" : "" ?>>Fiction</option>
            <option value="Science" <?= ($genre == "Science") ? "selected" : "" ?>>Science</option>
            <option value="History" <?= ($genre == "History") ? "selected" : "" ?>>History</option>
        </select>

        <input type="submit" value="Search">
    </form>

    <button><a href="addBook.php">Add Book</a></button>

    
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Year</th>
            <th>Publisher</th>
            <th>Copies</th>
            <th>Action</th>
        </tr>
        <?php
        if (!empty($books)) {
            $no = 1;
            foreach ($books as $book) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$book['title']}</td>
                        <td>{$book['author']}</td>
                        <td>{$book['genre']}</td>
                        <td>{$book['publication_year']}</td>
                        <td>{$book['publisher']}</td>
                        <td>{$book['copies']}</td>
                        <td>
                            <a href='deleteBook.php?id={$book['id']}' onclick=\"return confirm('Are you sure you want to delete this book?');\">Delete</a>
                        </td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='8'>No books found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
