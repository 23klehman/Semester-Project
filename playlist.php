<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "music_app");

if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$userId = isset($_GET['userId']) ? intval($_GET['userId']) : 0;

if ($userId == 0) {
    echo json_encode(["error" => "Invalid userId"]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();

if ($userResult->num_rows == 0) {
    echo json_encode(["error" => "User not found"]);
    exit;
}

$user = $userResult->fetch_assoc();

$userGenre = strtolower($user['favorite_genre']);
$userMood  = strtolower($user['mood']); // ✅ ONLY DB mood now

$data = json_decode(file_get_contents("music_data.json"), true);

if (!$data) {
    echo json_encode(["error" => "Music data not found"]);
    exit;
}

$playlist = [];

foreach ($data as $song) {

    $songGenre = strtolower($song['genre']);
    $songMood  = strtolower($song['mood']);

    if ($songGenre == $userGenre && $songMood == $userMood) {
        $playlist[] = $song;
    }
}

echo json_encode([
    "userId" => $userId,
    "mood" => $user['mood'],
    "genre" => $user['favorite_genre'],
    "playlist" => $playlist
]);

$conn->close();
?>