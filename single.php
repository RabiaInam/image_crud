<?php
// database link karen 
include "connection.php";

// user data php mein get karen 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    // Image file or name get karen 
    $photo = $_FILES['photo']['name'];
    // folder ko ek variable k name de den 
    $target = "uploads/" . basename($photo);

    // Upload photo
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
        // Insert into database
        $sql = "INSERT INTO students (name, email, photo) VALUES ('$name', '$email', '$photo')";
        if ($conn->query($sql) === TRUE) {
            // Redirect after success
            header("Location: studentlist.php");
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Failed to upload photo.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Student</title>
</head>
<body>
  <h2>Add Student</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Profile Photo:</label>
    <input type="file" name="photo" required><br><br>

    <button type="submit" name="submit">Add Student</button>
  </form>
</body>
</html>
