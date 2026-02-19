<?php
include "connect.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $regno = $_POST['regno'];
    $county = $_POST['county'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];

    $stmt = $conn->prepare("INSERT INTO students 
        (name, email, regno, county, dob, gender, course)
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssss", 
        $name, $email, $regno, 
        $county, $dob, $gender, $course);

    if ($stmt->execute()) {
        $message = "success";
    } else {
        $message = "error";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Status</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); max-width: 400px; width: 90%; text-align: center; }
        .success { color: #2e7d32; font-size: 24px; margin-bottom: 20px; }
        .error { color: #c62828; font-size: 24px; margin-bottom: 20px; }
        a { display: inline-block; margin-top: 20px; padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; transition: 0.3s; }
        a:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102,126,234,0.4); }
    </style>
</head>
<body>
    <div class="container">
        <?php if($message == "success"): ?>
            <div class="success">✓ Registration Successful!</div>
            <p>Your details have been submitted successfully.</p>
        <?php elseif($message == "error"): ?>
            <div class="error">✗ Registration Failed!</div>
            <p>Please try again.</p>
        <?php endif; ?>
        <a href="index.php">Back to Form</a>
    </div>
</body>
</html>
