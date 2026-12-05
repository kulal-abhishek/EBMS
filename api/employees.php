<?php
// api/employees.php
require_once __DIR__ . '/../db/init.php';
session_start();
header('Content-Type: application/json');

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        // List all employees
        $rows = $db->query("SELECT id, name, default_wage, password, enabled FROM employees ORDER BY id")->fetchAll();
        // cast types
        foreach ($rows as &$r) {
            $r['id']           = (int)$r['id'];
            $r['default_wage'] = (float)$r['default_wage'];
            $r['enabled']      = (bool)$r['enabled'];
        }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) { http_response_code(400); echo json_encode(['error'=>'Invalid JSON']); break; }

        if ($action === 'toggle_enabled') {
            $id  = (int)$data['id'];
            $cur = $db->prepare("SELECT enabled FROM employees WHERE id=?")->execute([$id]);
            $cur = $db->query("SELECT enabled FROM employees WHERE id=$id")->fetch();
            $new = $cur['enabled'] ? 0 : 1;
            $db->prepare("UPDATE employees SET enabled=? WHERE id=?")->execute([$new, $id]);
            echo json_encode(['success'=>true, 'enabled'=>(bool)$new]);
            break;
        }

        if ($action === 'update_password') {
            $id  = (int)$data['id'];
            $pwd = trim($data['password'] ?? '');
            $db->prepare("UPDATE employees SET password=? WHERE id=?")->execute([$pwd, $id]);
            echo json_encode(['success'=>true]);
            break;
        }

        // Add employee
        $name    = trim($data['name'] ?? '');
        $wage    = max(0, (float)($data['default_wage'] ?? 0));
        $pwd     = trim($data['password'] ?? 'emp123') ?: 'emp123';
        $enabled = isset($data['enabled']) ? (int)(bool)$data['enabled'] : 1;

        if (!$name) { http_response_code(400); echo json_encode(['error'=>'Name required']); break; }
        if (!preg_match('/^[A-Za-z\s]+$/', $name)) { http_response_code(400); echo json_encode(['error'=>'Name must contain only letters and spaces']); break; }

        try {
            $stmt = $db->prepare("INSERT INTO employees (name, default_wage, password, enabled) VALUES (?,?,?,?)");
            $stmt->execute([$name, $wage, $pwd, $enabled]);
            $id = (int)$db->lastInsertId();
            echo json_encode(['success'=>true, 'id'=>$id]);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error'=>'Employee already exists']);
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        $id   = (int)($data['id'] ?? 0);
        $db->prepare("DELETE FROM employees WHERE id=?")->execute([$id]);
        echo json_encode(['success'=>true]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error'=>'Method not allowed']);
}
