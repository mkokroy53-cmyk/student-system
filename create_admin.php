<?php
include "connect.php";

$username = "roy";
$password = password_hash("1234", PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (username, password) VALUES ('$username', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Admin created successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>
