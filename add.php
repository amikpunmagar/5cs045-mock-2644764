<?php 
require 'connect.php';
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $title = trim($_POST['title'] ?? '');
     $rating = trim($_POST['rating'] ?? '');
 
     $stmt = $pdo->prepare('INSERT INTO exam_movies (title, rating) VALUES (?, ?)');
     $stmt->execute([$title, $rating]);
 
     header('Location: index.php');
     exit;
 }
 ?>
 <p><a href="index.php">Back to list</a></p>
 <form action="add.php" method="post">
   <label for="title">title: </label>
   <input type="text" id="title" name="title"><br><br>
   <label for="rating">rating:</label>
   <select id="rating" name="rating">
     <option value="option1">1</option>
     <option value="option2">2</option>
     <option value="option3">3</option>
     <option value="option4">4</option>
     <option value="option5">5</option>
   </select>
   <br><br>
   <input type="submit" value="Submit">
 </form>
  ?>