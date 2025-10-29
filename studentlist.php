<!-- yeh sab same to same hy apply karen  -->
<?php
include "connection.php";
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student List</title>
</head>
<body>
  <h2>Student List</h2>
  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Photo</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['email']; ?></td>
      <td><img src="uploads/<?php echo $row['photo']; ?>" width="500"></td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
