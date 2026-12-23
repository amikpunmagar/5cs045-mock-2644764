<?php 
require 'connect.php';
 ?>
 <p><a href="add.php">Add Record</a></p>
 <?php
 try {
   $sql = "SELECT movieID, title,rating FROM exam_movies";
   $result = $pdo->query($sql);
   if ($result->rowCount() > 0) {
     echo "<table><tr><th>movieID</th><th>title</th><th>rating</th><th></th><th>Actions</th></tr>";
     while ($row = $result->fetch()) {
       echo "<tr>";
       echo "<td>" . htmlspecialchars($row['movieID']) . "</td>";
       echo "<td>" . htmlspecialchars($row['title']) . "</td>";
       echo "<td>" . htmlspecialchars($row['rating']) . "</td>";
       echo "<td><a href=\"edit.php?movieID=" . (int) $row['movieID'] . "\">Edit</a> ";
       echo "<a href=\"delete.php?movieID=" . (int) $row['movieID'] . "\">Delete</a></td>";
       echo "</tr>";
     }
     echo "</table>";
     unset($result);
   } else {
     echo "No records found.";
   }
 } catch (PDOException $e) {
   echo "Error: " . $e->getMessage();
 }
  ?>