<?php 
require_once "../classes/book.php";
$bookObj = new Book();

$book = ["title" => "", "author" => "", "genre" => "", "publication_year" => ""];
$error = ["title" => "", "author" => "", "genre" => "","publication_year" => ""];

if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(isset($_GET["id"])){
        $bid = trim(htmlspecialchars($_GET["id"]));
        $book = $bookObj->fetchBook($bid);

        if(!$book){
            echo "<a href='viewbook.php'>View Book</a>";
            exit("No book found");
        }
    }else{
        echo "<a href='viewbook.php'>View Book</a>";
        exit("No book found");
    }
}

else if($_SERVER["REQUEST_METHOD"]=="POST"){
    
    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["publication_year"] = trim(htmlspecialchars($_POST["publication_year"]));

   
    if(empty($book["title"])){
        $error["title"] = "Title is required";
    }else if($bookObj->isBookExist($book["title"])){
        $error["title"] = "The book is already exists";
    }

    if(empty($book["author"])){   
        $error["author"] = "Author's name is required";
    }
    if(empty($book["genre"])){
        $error["genre"] = "Please select a genre";
    }

    if(empty($book["publication_year"]) && $book["publication_year"] !=0){
        $error["publication_year"] = "Publication year is required";
    }else if(!is_numeric($book["publication_year"]) || strlen($book["publication_year"]) != 4){
         $error["publication_year"] = "Please enter a valid 4-digit year.";
    }else if(!is_numeric($book["publication_year"]) || $book["publication_year"] > date("Y")){
        $error["publication_year"] = "Please do not exceed. Publication year cannot be in the future";
    }

    if(empty(array_filter($error))){
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre = $book["genre"];
        $bookObj->publication_year = $book["publication_year"];

        if($bookObj->editBook($_GET["id"])){
            header("Location: viewbook.php");
        }else{
            echo "Failed to save book";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 <div class="form-container">
       <h1>Edit Book</h1>
     <label for="">Field with <span>*</span> are required</label>
    <form action="" method="post">
       
        <label for="title">Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?= $book["title"] ?>">
        <p class="errorb"><?= $error["title"]?></p>
        <label for="author">Author <span>*</span></label>
        <input type="text" name="author" id="author" value="<?= $book["author"] ?>">
        <p class="errorb"><?= $error["author"]?></p>
        <label for="genre">Genre <span>*</span></label>
    <select name="genre" id="genre">
        <option value="">--Select Genre--</option>
        <option value="History" <?=($book["genre"] == "History")?"selected":"" ?>>History</option>
        <option value="Science" <?=($book["genre"] == "Science")?"selected":"" ?>>Science</option>
        <option value="Fiction" <?=($book["genre"] == "Fiction")?"selected":"" ?>>Fiction</option>
    </select>
    <p class="errorb"><?= $error["genre"]?></p>
        <label for="publication_year">Publication Year <span>*</span></label>
        <input type="number" name="publication_year" id="publication_year" value="<?= $book["publication_year"] ?>"min="1000" max="<?= date("Y") ?>">
        <p class="errorb"><?= $error["publication_year"]?></p>
        <br><br>
        <input type="submit" value="Confirm">
        <br>
        <button class="btn btn-add"><a href="viewbook.php">Cancel</a></button>
    </form>
        
 </div>
    
</body>
</html>

