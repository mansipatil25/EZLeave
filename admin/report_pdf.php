<?php
require('../assets/libs/fpdf.php');
include '../common/db.php';
include '../common/auth.php';
checkRole('admin');

$status = $_GET['status'] ?? 'all';
$month  = $_GET['month'] ?? '';

$where = "1=1";

if ($status != 'all') {
    $where .= " AND l.status = '" . $conn->real_escape_string($status) . "'";
}

if (!empty($month)) {
    $where .= " AND DATE_FORMAT(l.from_date, '%Y-%m') = '" . $conn->real_escape_string($month) . "'";
}

$result = $conn->query("
    SELECT l.*, u.username 
    FROM leave_requests l 
    JOIN users u ON u.id = l.student_id
    WHERE $where
    ORDER BY l.from_date DESC
");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(190, 10, 'Leave Report', 1, 1, 'C');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(30, 10, 'Username', 1);
$pdf->Cell(20, 10, 'Type', 1);
$pdf->Cell(30, 10, 'From', 1);
$pdf->Cell(30, 10, 'To', 1);
$pdf->Cell(25, 10, 'Status', 1);
$pdf->Cell(55, 10, 'Reason', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 10);

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(30, 10, $row['username'], 1);
    $pdf->Cell(20, 10, $row['type'], 1);
    $pdf->Cell(30, 10, $row['from_date'], 1);
    $pdf->Cell(30, 10, $row['to_date'], 1);
    $pdf->Cell(25, 10, ucfirst($row['status']), 1);
    $pdf->Cell(55, 10, substr($row['reason'], 0, 35), 1);
    $pdf->Ln();
}

$pdf->Output();
?>
