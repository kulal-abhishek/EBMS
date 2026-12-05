<?php
// api/daily_entries.php
require_once __DIR__ . '/../db/init.php';
session_start();
header('Content-Type: application/json');

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $date = $_GET['date'] ?? '';
        if ($date) {
            $stmt = $db->prepare("SELECT * FROM daily_entries WHERE entry_date=? ORDER BY id");
            $stmt->execute([$date]);
        } else {
            $stmt = $db->query("SELECT * FROM daily_entries ORDER BY entry_date DESC, id");
        }
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['id']               = (int)$r['id'];
            $r['employee_id']      = (int)$r['employee_id'];
            $r['attendance']       = (bool)$r['attendance'];
            $r['machine_id']       = $r['machine_id'] ? (int)$r['machine_id'] : null;
            $r['machine_workhour'] = (int)$r['machine_workhour'];
            $r['machine_expenses'] = (int)$r['machine_expenses'];
            $r['emp_wage']         = (int)$r['emp_wage'];
        }
        echo json_encode($rows);
        break;

    case 'POST':
        // Save all entries for a date (replace existing)
        $data    = json_decode(file_get_contents('php://input'), true);
        $date    = $data['date'] ?? '';
        $entries = $data['entries'] ?? [];

        if (!$date) { http_response_code(400); echo json_encode(['error'=>'Date required']); break; }

        $db->beginTransaction();
        try {
            // Delete existing entries for that date
            $db->prepare("DELETE FROM daily_entries WHERE entry_date=?")->execute([$date]);

            $stmt = $db->prepare("
                INSERT INTO daily_entries
                    (entry_date, employee_id, employee_name, attendance,
                     machine_id, machine_no, machine_workhour, machine_expenses, emp_wage, description)
                VALUES (?,?,?,?,?,?,?,?,?,?)
            ");

            foreach ($entries as $e) {
                $stmt->execute([
                    $date,
                    (int)$e['employee_id'],
                    $e['employee_name'],
                    (int)(bool)$e['attendance'],
                    $e['machine_id'] ? (int)$e['machine_id'] : null,
                    $e['machine_no'] ?? null,
                    (int)($e['machine_workhour'] ?? 0),
                    (int)($e['machine_expenses'] ?? 0),
                    (int)($e['emp_wage'] ?? 0),
                    $e['description'] ?? ''
                ]);
            }
            $db->commit();
            echo json_encode(['success'=>true]);
        } catch (Exception $ex) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(['error'=>$ex->getMessage()]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error'=>'Method not allowed']);
}
