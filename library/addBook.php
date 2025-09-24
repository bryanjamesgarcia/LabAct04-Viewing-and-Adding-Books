<?php
require_once "Book.php";
$book = new Book();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $genre = $_POST["genre"];
    $year = $_POST["publication_year"];
    $publisher = trim($_POST["publisher"]);
    $copies = $_POST["copies"];

    $result = $book->addBook($title, $author, $genre, $year, $publisher, $copies);

    if ($result === "error_exists") {
        $message = "<p class='message'>This book is already in the library.</p>";
    } elseif ($result === "error_year") {
        $message = "<p class='message'>Publication year cannot be in the future.</p>";
    } elseif ($result === "success") {
        header("Location: viewBook.php?success=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add a New Book</h2>
    <?php if (!empty($message)) echo $message; ?>
    <form method="post" action="">
        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Author:</label>
        <input type="text" name="author" required>

        <label>Genre:</label>
        <select name="genre" required>
            <option value="history">History</option>
            <option value="science">Science</option>
            <option value="fiction">Fiction</option>
        </select>

        <label>Publication Year:</label>
        <input type="number" name="publication_year" required>

        <label>Publisher:</label>
        <input type="text" name="publisher">

        <label>Copies:</label>
        <input type="number" name="copies" value="1" min="1" required>

        <button type="submit">Add Book</button>
    </form>
    <br>
    <a href="viewBook.php" class="btn">View Books</a>
</div>
</body>
</html>
