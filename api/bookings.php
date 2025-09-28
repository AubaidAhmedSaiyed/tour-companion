<?php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');
session_start();
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    // list bookings (admin) or user bookings
    if (isset($_GET['user_id'])) {
        $uid = intval($_GET['user_id']);
        $stmt = $conn->prepare('SELECT * FROM bookings WHERE user_id = ?');
        $stmt->bind_param('i',$uid);
        $stmt->execute(); $res = $stmt->get_result(); $out = $res->fetch_all(MYSQLI_ASSOC);
        echo json_encode($out); exit;
    }
    $res = $conn->query('SELECT * FROM bookings'); echo json_encode($res->fetch_all(MYSQLI_ASSOC)); exit;
}
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = intval($data['user_id'] ?? 0);
    $details = $data['details'] ?? '';
    $date = $data['date'] ?? null;
    $stmt = $conn->prepare('INSERT INTO bookings (user_id, details, date) VALUES (?, ?, ?)');
    $stmt->bind_param('iss', $user_id, $details, $date);
    echo json_encode(['success' => $stmt->execute()]); exit;
}
if ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']); $details = $data['details'] ?? '';$date=$data['date']??null;
    $stmt = $conn->prepare('UPDATE bookings SET details=?, date=? WHERE id=?');
    $stmt->bind_param('ssi',$details,$date,$id);
    echo json_encode(['success'=>$stmt->execute()]); exit;
}
if ($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']); $stmt = $conn->prepare('DELETE FROM bookings WHERE id=?'); $stmt->bind_param('i',$id); echo json_encode(['success'=>$stmt->execute()]); exit;
}
?>
