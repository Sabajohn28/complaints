<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;

/* =========================
   FILTERS
========================= */

$status = $_GET['status'] ?? 'all';
$from   = $_GET['from'] ?? null;
$to     = $_GET['to'] ?? null;

/* =========================
   BASE QUERY
========================= */

$sql = "
SELECT c.*, u.full_name, cat.name AS category_name
FROM complaints c
LEFT JOIN users u ON c.user_id = u.id
LEFT JOIN categories cat ON c.category_id = cat.id
WHERE 1=1
";

$params = [];

/* =========================
   STATUS FILTER
========================= */

if ($status !== 'all') {
    $sql .= " AND c.status = :status ";
    $params['status'] = $status;
}

/* =========================
   DATE RANGE FILTER
========================= */

if ($from && $to) {
    $sql .= " AND DATE(c.created_at) BETWEEN :from AND :to ";
    $params['from'] = $from;
    $params['to'] = $to;
}

$sql .= " ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   PDF CONTENT
========================= */

$html = "
<h2 style='text-align:center;'>MUST Complaint Report</h2>
<p style='text-align:center;'>
Status: $status | From: $from | To: $to
</p>

<table border='1' width='100%' cellpadding='5'>
<tr style='background:#0d1b4c;color:white;'>
<th>ID</th>
<th>Student</th>
<th>Category</th>
<th>Title</th>
<th>Status</th>
<th>Date</th>
</tr>
";

foreach ($data as $r) {

$html .= "
<tr>
<td>{$r['tracking_id']}</td>
<td>{$r['full_name']}</td>
<td>{$r['category_name']}</td>
<td>{$r['title']}</td>
<td>{$r['status']}</td>
<td>{$r['created_at']}</td>
</tr>";
}

$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("report.pdf", ["Attachment" => true]);