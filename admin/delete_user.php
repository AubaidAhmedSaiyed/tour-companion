<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = isset($input['id']) ? intval($input['id']) : 0;
$response = ['success' => false];
if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) $response['success'] = true;
}
echo json_encode($response);
?>

<style>
.back-button {
    display: inline-block;
    margin: 10px 0;
    padding: 8px 15px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
}

.back-button:hover {
    background-color: #0056b3;
}
</style>

<?php
// Add a back button navigation
if (isset($_SERVER['HTTP_REFERER'])) {
    echo '<a href="' . htmlspecialchars($_SERVER['HTTP_REFERER']) . '" class="back-button">&larr; Back</a>';
}
?>
