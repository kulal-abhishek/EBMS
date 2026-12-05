<?php
// api/machines.php
require_once __DIR__ . '/../db/init.php';
session_start();
header('Content-Type: application/json');

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        $rows = $db->query("SELECT id, machine_no, description, enabled FROM machines ORDER BY id")->fetchAll();
        foreach ($rows as &$r) {
            $r['id']      = (int)$r['id'];
            $r['enabled'] = (bool)$r['enabled'];
        }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) { http_response_code(400); echo json_encode(['error'=>'Invalid JSON']); break; }

        if ($action === 'toggle_enabled') {
            $id  = (int)$data['id'];
            $cur = $db->query("SELECT enabled FROM machines WHERE id=$id")->fetch();
            $new = $cur['enabled'] ? 0 : 1;
            $db->prepare("UPDATE machines SET enabled=? WHERE id=?")->execute([$new, $id]);
            echo json_encode(['success'=>true, 'enabled'=>(bool)$new]);
            break;
        }

        $no      = trim($data['machine_no'] ?? '');
        $desc    = trim($data['description'] ?? '');
        $enabled = isset($data['enabled']) ? (int)(bool)$data['enabled'] : 1;

        if (!$no) { http_response_code(400); echo json_encode(['error'=>'Machine number required']); break; }

        $stmt = $db->prepare("INSERT INTO machines (machine_no, description, enabled) VALUES (?,?,?)");
        $stmt->execute([$no, $desc, $enabled]);
        $id = (int)$db->lastInsertId();
        echo json_encode(['success'=>true, 'id'=>$id]);
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        $id   = (int)($data['id'] ?? 0);
        $db->prepare("DELETE FROM machines WHERE id=?")->execute([$id]);
        echo json_encode(['success'=>true]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error'=>'Method not allowed']);
}
