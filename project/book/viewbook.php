<?php

require_once "../classes/book.php";
$bookObj = new Book();
$books = $bookObj->viewBook();
$search = "";
if($_SERVER["REQUEST_METHOD"] == "GET"){
    $search = isset($_GET["search"])? trim(htmlspecialchars($_GET["search"])) : "";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <div class="container">
     <h1>Library</h1>
    <form action="" method="get" class="search-container">
        <label for="">Search:</label>
        <input type="text" id="search" name="search" placeholder="Search by title" class="search-input" value="<?= $search ?>">
        <input type="submit" value="Search" class="btn  btn-search">
    </form>
    <button class="btn btn-add"><a href="addbook.php">Add Book</a></button>
    <table border=1>
        <tr>
            <th>No.</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Publication Year</th>
            <th>Action</th>
        </tr>
        <?php
        if($books):
        $no = 1;
        foreach($bookObj->viewBook($search) as $book){
            $message = "Are you sure you want to delete the book " . $book["title"] . "?";
                    ?>
        <tr>
            <td><?= $no++?></td>
            <td><?= $book["title"] ?></td>
            <td><?= $book["author"] ?></td>
            <td><?= $book["genre"] ?></td>
            <td><?= $book["publication_year"] ?></td>
            <td>
                <a href="editbook.php?id=<?= $book["id"]?>" style="color: black">Edit</a>
                <a href="deletebook.php?id=<?= $book["id"]?>" onclick="return confirm('<?=$message?>')" style="color: black">Delete</a>
            </td>
        </tr>
        <?php }
        else: ?>
        <tr>
         <td colspan="5">No books found</td>
        </tr>
        <?php endif; ?>
    </table>
   </div>
</body>
</html>