<?php
header("Content-Type: application/json");
include_once '../classes/database.php';
include_once '../classes/profile.class.php';

$db = (new Database())->connect();
$profile = new Profile($db);

$action = $_GET['action'] ?? 'read';

switch ($action) {
    case 'read':
        $info_id = $_GET['info_id'] ?? null;
        $stmt = $profile->readAll($info_id);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
        break;

    case 'create':
        $payload = json_decode(file_get_contents("php://input"), true);
        echo json_encode(['success' => $profile->create($payload)]);
        break;

    case 'update':
        $payload = json_decode(file_get_contents("php://input"), true);
        $id = $_GET['id'] ?? null;
        echo json_encode(['success' => $profile->update($id, $payload)]);
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        echo json_encode(['success' => $profile->delete($id)]);
        break;

    default:
        echo json_encode(["error" => "Unknown action"]);
}
?>
