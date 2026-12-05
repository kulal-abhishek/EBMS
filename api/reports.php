<?php
// api/reports.php
require_once __DIR__ . '/../db/init.php';
header('Content-Type: application/json');

$db    = getDB();
$type  = $_GET['type'] ?? '';
$month = $_GET['month'] ?? '';  // format: YYYY-MM  e.g. 2025-05

if ($type === 'profit_loss' || $type === 'monthly_summary') {

    if ($month) {
        // Extract YEAR and MONTH from the passed value (e.g. "2025-05")
        $parts = explode('-', $month);
        $yr    = isset($parts[0]) ? (int)$parts[0] : 0;
        $mo    = isset($parts[1]) ? (int)$parts[1] : 0;

        $wageStmt = $db->prepare(
            "SELECT COALESCE(SUM(emp_wage),0) AS total
               FROM daily_entries
              WHERE attendance = 1
                AND emp_wage > 0
                AND YEAR(entry_date) = ?
                AND MONTH(entry_date) = ?"
        );
        $wageStmt->execute([$yr, $mo]);

        $machineExpStmt = $db->prepare(
            "SELECT COALESCE(SUM(machine_expenses),0) AS total
               FROM daily_entries
              WHERE attendance = 1
                AND machine_expenses > 0
                AND YEAR(entry_date) = ?
                AND MONTH(entry_date) = ?"
        );
        $machineExpStmt->execute([$yr, $mo]);

        $salesStmt = $db->prepare(
            "SELECT COALESCE(SUM(total_amount),0) AS total
               FROM customers
              WHERE YEAR(customer_date) = ?
                AND MONTH(customer_date) = ?"
        );
        $salesStmt->execute([$yr, $mo]);

    } else {
        // No month filter — sum everything
        $wageStmt       = $db->query("SELECT COALESCE(SUM(emp_wage),0) AS total FROM daily_entries WHERE attendance=1 AND emp_wage>0");
        $machineExpStmt = $db->query("SELECT COALESCE(SUM(machine_expenses),0) AS total FROM daily_entries WHERE attendance=1 AND machine_expenses>0");
        $salesStmt      = $db->query("SELECT COALESCE(SUM(total_amount),0) AS total FROM customers");
    }

    $wages          = (float)($wageStmt->fetch()['total'] ?? 0);
    $machineExpenses = (float)($machineExpStmt->fetch()['total'] ?? 0);
    $sales          = (float)($salesStmt->fetch()['total'] ?? 0);
    $totalExpenses  = $wages + $machineExpenses;
    $pl             = $sales - $totalExpenses;

    echo json_encode([
        'wages'           => $wages,
        'machine_expenses'=> $machineExpenses,
        'total_expenses'  => $totalExpenses,
        'sales'           => $sales,
        'pl'              => $pl
    ]);

} elseif ($type === 'search') {
    $filterType = $_GET['filter_type'] ?? '';
    $filterId   = (int)($_GET['filter_id'] ?? 0);
    $from       = $_GET['from'] ?? '';
    $to         = $_GET['to'] ?? '';

    $results = [];

    if ($filterType === 'employee') {
        $sql    = "SELECT * FROM daily_entries WHERE employee_id=? AND attendance=1";
        $params = [$filterId];
        if ($from) { $sql .= " AND entry_date>=?"; $params[] = $from; }
        if ($to)   { $sql .= " AND entry_date<=?"; $params[] = $to;   }
        $sql .= " ORDER BY entry_date";
        $stmt = $db->prepare($sql); $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as $r) {
            $results[] = [
                'date'       => $r['entry_date'],
                'name'       => $r['employee_name'],
                'attendance' => 'Yes',
                'machine_no' => $r['machine_no'] ?: 'None',
                'wage'       => (int)$r['emp_wage'],
                'workhour'   => (int)$r['machine_workhour'],
                'expenses'   => (int)$r['machine_expenses'],
            ];
        }

    } elseif ($filterType === 'machine') {
        $sql    = "SELECT * FROM daily_entries WHERE machine_id=? AND attendance=1";
        $params = [$filterId];
        if ($from) { $sql .= " AND entry_date>=?"; $params[] = $from; }
        if ($to)   { $sql .= " AND entry_date<=?"; $params[] = $to;   }
        $sql .= " ORDER BY entry_date";
        $stmt = $db->prepare($sql); $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as $r) {
            $results[] = [
                'date'      => $r['entry_date'],
                'machine_no'=> $r['machine_no'],
                'user'      => $r['employee_name'],
                'workhour'  => (int)$r['machine_workhour'],
                'expenses'  => (int)$r['machine_expenses'],
            ];
        }

    } elseif ($filterType === 'customer') {
        $filterName = $_GET['filter_name'] ?? '';
        $sql    = "SELECT * FROM customers WHERE name=?";
        $params = [$filterName];
        if ($from) { $sql .= " AND customer_date>=?"; $params[] = $from; }
        if ($to)   { $sql .= " AND customer_date<=?"; $params[] = $to;   }
        $sql .= " ORDER BY customer_date";
        $stmt = $db->prepare($sql); $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as $r) {
            $results[] = [
                'date'           => $r['customer_date'],
                'name'           => $r['name'],
                'phone_no'       => $r['phone_no'],
                'work_day'       => $r['work_day'],
                'payment_method' => $r['payment_method'],
                'amount'         => (float)$r['amount'],
                'discount'       => (float)$r['discount'],
                'total_amount'   => (float)$r['total_amount'],
            ];
        }
    }

    echo json_encode(['type'=>$filterType, 'results'=>$results]);

} else {
    http_response_code(400);
    echo json_encode(['error'=>'Unknown report type']);
}
