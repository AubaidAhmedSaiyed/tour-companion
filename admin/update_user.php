<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = isset($input['id']) ? intval($input['id']) : 0;
$tier = isset($input['tier']) ? $conn->real_escape_string($input['tier']) : null;
$status = isset($input['status']) ? $conn->real_escape_string($input['status']) : null;
$response = ['success' => false];
if ($id > 0) {
    $sets = [];
    $types = '';
    $vals = [];
    if ($tier !== null) { $sets[] = 'tier = ?'; $types .= 's'; $vals[] = $tier; }
    if ($status !== null) { $sets[] = 'status = ?'; $types .= 's'; $vals[] = $status; }
    if (count($sets) > 0) {
        $sql = 'UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?';
        $types .= 'i'; $vals[] = $id;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$vals);
        if ($stmt->execute()) $response['success'] = true;
    }
}
echo json_encode($response);
?>
