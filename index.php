<?php 
 require 'connect.php';
 try {
  $sql = "SELECT id, petName, species FROM exam_pets";
  // Execute the SQL query
  $result = $con->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>ID</th><th>Pet Name</th><th>Species</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['petID'] . "</td>";
      echo "<td>" . $row['petname'] . "</td>";
      echo "<td>" . $row['species'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

 ?>
<!DOCTYPE html>
<html>
<head>
<title>My Pets</title>
</head>
<body>
	<h1>My Pets </h1><br><br>

<table>
    <tr>
      <th>Name</th><th>Email</th><th>Age</th>
    </tr>
    <?php foreach ($rows as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['petID']) ?></td>
      <td><?= htmlspecialchars($row['petName']) ?></td>
      <td><?= htmlspecialchars($row['species']) ?></td>
      <td>
        <a href="add.php?id=<?= $row['id'] ?>">Edit</a>
        
      </td>
    </tr>
    <?php endforeach; ?>
  </table>

<br><br><a href="add.php">Add Pets</a>

</body>
</html>