<?php
// api/auth.php
require_once __DIR__ . '/../db/init.php';
session_start();
header('Content-Type: application/json');

$db   = getDB();
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

if ($action === 'login_admin') {
    $user = $data['username'] ?? '';
    $pwd  = $data['password'] ?? '';
    if ($user === 'admin' && $pwd === 'admin@123') {
        $_SESSION['role'] = 'admin';
        $_SESSION['employee_id'] = null;
        echo json_encode(['success'=>true, 'role'=>'admin']);
    } else {
        http_response_code(401);
        echo json_encode(['error'=>'Invalid admin credentials']);
    }

} elseif ($action === 'login_employee') {
    $emp_id = (int)($data['employee_id'] ?? 0);
    $pwd    = $data['password'] ?? '';
    $emp    = $db->query("SELECT id, name, password FROM employees WHERE id=$emp_id AND enabled=1")->fetch();
    if ($emp && $emp['password'] === $pwd) {
        $_SESSION['role']        = 'employee';
        $_SESSION['employee_id'] = $emp['id'];
        $_SESSION['employee_name'] = $emp['name'];
        echo json_encode(['success'=>true, 'role'=>'employee', 'employee_id'=>$emp['id'], 'employee_name'=>$emp['name']]);
    } else {
        http_response_code(401);
        echo json_encode(['error'=>'Invalid employee password']);
    }

} elseif ($action === 'logout') {
    session_destroy();
    echo json_encode(['success'=>true]);

} elseif ($action === 'check') {
    if (isset($_SESSION['role'])) {
        echo json_encode([
            'logged_in'     => true,
            'role'          => $_SESSION['role'],
            'employee_id'   => $_SESSION['employee_id'] ?? null,
            'employee_name' => $_SESSION['employee_name'] ?? null
        ]);
    } else {
        echo json_encode(['logged_in'=>false]);
    }

} else {
    http_response_code(400);
    echo json_encode(['error'=>'Unknown action']);
}
