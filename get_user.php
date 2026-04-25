<?php
$conn = new mysqli("localhost", "root", "", "music_app");

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM users WHERE id=$id");

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode(["error" => "User not found"]);
}
?>