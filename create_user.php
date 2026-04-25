<?php
$conn = new mysqli("localhost", "root", "", "music_app");

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$genre = $data['favoriteGenre'];
$mood = $data['mood'];

$sql = "INSERT INTO users (name, favorite_genre, mood)
        VALUES ('$name', '$genre', '$mood')";

if ($conn->query($sql)) {
    echo json_encode([
        "message" => "User created",
        "userId" => $conn->insert_id
    ]);
} else {
    echo json_encode(["error" => "Failed"]);
}
?>