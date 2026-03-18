<?php
// Connect to the MySQL database
$host = "localhost"; // Change to your database host
$username = "root"; // Change to your database username
$password = ""; // Change to your database password
$database = "chama_db"; // Change to your database name

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$fullName = $_POST['fullName'];
$idNumber = $_POST['idNumber'];
$dob = $_POST['dob'];
$county = $_POST['county'];
$subCounty = $_POST['subCounty'];
$newPassword = $_POST['newPassword'];

// Insert data into the table
$sql = "INSERT INTO members (fullName, idNumber, dob, county, subCounty, newPassword) 
        VALUES ('$fullName', '$idNumber', '$dob', '$county', '$subCounty', '$newPassword')";

if (mysqli_query($conn, $sql)) {
    echo "Registration successful!";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
