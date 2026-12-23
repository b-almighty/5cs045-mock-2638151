<?php 
    require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = 'INSERT INTO exam_pets (petName, species)
            VALUES (?, ?)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['petName'],
        $_POST['species'],
        
    ]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
</head>
<body>
   <h1>Add Pets</h1>

  <form method="post" action="add.php" class="form-grid">
    <label for="petName">Name</label>
    <input type="text" id="petName" name="petName" placeholder="Pet Name" required>

    

    <label for="category">Category</label>
    <select id="category" name="species" required>
      <option value="Cat">Cat</option>
      <option value="Dog">Dog</option>
      <option value="Others">Others</option>
      <br><br>

      <button type="submit">Save</button>

      
    </select>

</body>
</html>