<?php
// 1. Database connection setup
$servername = "localhost";
$username = "root";  // Default for XAMPP
$password = "";      // Leave blank if you haven’t set one
$dbname = "photography_db";

// 2. Create a new connection
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Check the connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// 4. Collect the form data from POST request
$name = $_POST['t1'];
$email = $_POST['t2'];
$message = $_POST['t3'];

// 5. Insert data into the table
$sql = "INSERT INTO contact (name, email, message) VALUES ('$name', '$email', '$message')";

// 6. Display a message to the user
if ($conn->query($sql) === TRUE) {
  echo "<h2 style='font-family: Arial; color: green; text-align:center;'>Thank you, $name! Your message has been saved successfully.</h2>";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

// 7. Close the connection
$conn->close();
?>
