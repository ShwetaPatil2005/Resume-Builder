<?php
// Database connection parameters
$servername = "localhost"; // Change as needed
$username = "root"; // Change as needed
$password = ""; // Change as needed
$dbname = "your_database_name"; // Change as needed

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $bio = $_POST['bio'];

    // Handle file upload
    if (isset($_FILES['profile-picture']) && $_FILES['profile-picture']['error'] == 0) {
        $target_dir = "uploads/"; // Ensure this directory exists
        $target_file = $target_dir . basename($_FILES["profile-picture"]["name"]);
        move_uploaded_file($_FILES["profile-picture"]["tmp_name"], $target_file);
    } else {
        $target_file = null; // Handle case where no file is uploaded
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO profiles (name, email, bio, profile_picture) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $bio, $target_file);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Profile created successfully!";
        // Redirect to a profile view page or another page as needed
        header("Location: profile.html"); // Change to the desired page
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
}

$conn->close();
?>