<?php
// connect to database
$conn = new mysqli("localhost", "root", "", "myproject_db");

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// get data from form
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// insert into database
$sql = "INSERT INTO users (username, email, password)
VALUES ('$username', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Data saved successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>