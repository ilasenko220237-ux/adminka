<?php
// save.php — просто сохраняем и всё
$pdo = new PDO('mysql:host=localhost;dbname=x92351hi_123', 'x92351hi_123', 'x92351hi-123');

$data = json_decode(file_get_contents('php://input'), true);

$stmt = $pdo->prepare("INSERT INTO bookings SET 
  name=?, surname=?, phone=?, email=?, category=?, room_name=?, checkin=?, checkout=?");
  
$stmt->execute([
  $data['name'], $data['surname'], $data['phone'], $data['email'],
  $data['category'], $data['roomName'], $data['checkin'], $data['checkout']
]);

echo json_encode(['ok' => true]);
?>