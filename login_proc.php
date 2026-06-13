<?php
$host = "localhost";
$dbname = "ishin_db";
$dbuser = "ishin";
$dbpass = "ishin";

$id = $_POST['ID'] ?? '';
$passwd = $_POST['PassWD'] ?? '';

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("MariaDB connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$sql = "SELECT * FROM users WHERE ID = '$id' AND password = '$passwd'";

echo $sql;
echo "<br>";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Login Succeed";
} else {
    echo "Login Failed";
}

$conn->close();
?>
