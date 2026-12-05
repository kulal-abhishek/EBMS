<?php
// api/customers.php
require_once __DIR__ . '/../db/init.php';
session_start();
header('Content-Type: application/json');

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $date = $_GET['date'] ?? '';
        if ($date) {
            $stmt = $db->prepare("SELECT * FROM customers WHERE customer_date=? ORDER BY id");
            $stmt->execute([$date]);
        } else {
            $stmt = $db->query("SELECT * FROM customers ORDER BY customer_date DESC, id");
        }
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['id']           = (int)$r['id'];
            $r['work_day']     = (float)$r['work_day'];
            $r['amount']       = (float)$r['amount'];
            $r['discount']     = (float)$r['discount'];
            $r['total_amount'] = (float)$r['total_amount'];
        }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) { http_response_code(400); echo json_encode(['error'=>'Invalid JSON']); break; }

        $name   = trim($data['name'] ?? '');
        $phone  = trim($data['phone_no'] ?? '');
        $date   = $data['customer_date'] ?? date('Y-m-d');
        $amt    = (float)($data['amount'] ?? 0);
        $disc   = (float)($data['discount'] ?? 0);
        $total  = $amt - $disc;

        if (!$name) { http_response_code(400); echo json_encode(['error'=>'Customer name required']); break; }
        if (!preg_match('/^[A-Za-z\s]+$/', $name)) { http_response_code(400); echo json_encode(['error'=>'Name must contain only letters and spaces']); break; }
        if ($phone && !preg_match('/^\d{10}$/', $phone)) { http_response_code(400); echo json_encode(['error'=>'Phone must be exactly 10 digits']); break; }

        $stmt = $db->prepare("
            INSERT INTO customers (customer_date, name, phone_no, work_day, payment_method, amount, discount, total_amount)
            VALUES (?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $date, $name, $phone,
            (float)($data['work_day'] ?? 0),
            $data['payment_method'] ?? '',
            $amt, $disc, $total
        ]);
        echo json_encode(['success'=>true, 'id'=>(int)$db->lastInsertId(), 'total_amount'=>$total]);
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        $id   = (int)($data['id'] ?? 0);
        $db->prepare("DELETE FROM customers WHERE id=?")->execute([$id]);
        echo json_encode(['success'=>true]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error'=>'Method not allowed']);
}
