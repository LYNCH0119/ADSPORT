<?php
header("Content-Type: application/json");
include_once '../classes/database.php';
include_once '../classes/skill.class.php'; // Change for each

$db = (new Database())->connect();
$skill = new Skill($db); // Change for each

$action = $_GET['action'] ?? 'read';

switch ($action) {
    case 'read':
        $info_id = $_GET['info_id'] ?? 1;
        $data = $skill->readAll($info_id)->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
        break;

    case 'create':
        $payload = json_decode(file_get_contents("php://input"), true);
        echo json_encode(['success' => $skill->create($payload)]);
        break;

    case 'update':
        $payload = json_decode(file_get_contents("php://input"), true);
        $id = $_GET['id'] ?? null;
        echo json_encode(['success' => $skill->update($id, $payload)]);
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        echo json_encode(['success' => $skill->delete($id)]);
        break;

    default:
        echo json_encode(["error" => "Unknown action"]);
}
?>
