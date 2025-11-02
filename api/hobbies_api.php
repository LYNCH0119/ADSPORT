<?php
header("Content-Type: application/json");
include_once '../classes/database.php';
include_once '../classes/hobbies.class.php'; // Change for each

$db = (new Database())->connect();
$hobbies = new Hobbies($db); // Change for each

$action = $_GET['action'] ?? 'read';

switch ($action) {
    case 'read':
        $info_id = $_GET['info_id'] ?? 1;
        $data = $hobbies->readAll($info_id)->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
        break;

    case 'create':
        $payload = json_decode(file_get_contents("php://input"), true);
        echo json_encode(['success' => $hobbies->create($payload)]);
        break;

    case 'update':
        $payload = json_decode(file_get_contents("php://input"), true);
        $id = $_GET['id'] ?? null;
        echo json_encode(['success' => $hobbies->update($id, $payload)]);
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        echo json_encode(['success' => $hobbies->delete($id)]);
        break;

    default:
        echo json_encode(["error" => "Unknown action"]);
}
?>
