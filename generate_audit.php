<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require('fpdf1860/fpdf.php');
require_once 'db_helper.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

if ($_SESSION['role'] != 'admin') {
    die("Admin access required");
}

class PDF extends FPDF {
    function Header() {
        $this->Image('uploads/logo.png', 10, 6, 30);
        $this->SetFont('Arial','B',15);
        $this->Cell(80);
        $this->Cell(30,10,'System Audit Report',0,0,'C');
        $this->Ln(20);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Company Info
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Bike Alert ',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'346 Teresa Ext. Maypajo, Caloocan City',0,1,'C');
$pdf->Cell(0,10,'Phone: 090000000000 | Email: bikealert.2024@gmail.com',0,1,'C');
$pdf->Ln(15);

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) FROM ba_users")->fetch_row()[0];
$active_users = $conn->query("SELECT COUNT(*) FROM ba_users WHERE status = 'active'")->fetch_row()[0];
$total_subs = $conn->query("SELECT COUNT(*) FROM ba_payments WHERE status = 'completed'")->fetch_row()[0];
$total_revenue = $conn->query("SELECT SUM(amount) FROM ba_payments WHERE status = 'completed'")->fetch_row()[0];
$popular_plan = $conn->query("SELECT plan_name, COUNT(*) as count FROM ba_payments WHERE status = 'completed' GROUP BY plan_name ORDER BY count DESC LIMIT 1")->fetch_assoc();
$total_plans = $conn->query("SELECT COUNT(*) FROM ba_plans")->fetch_row()[0];

// User Statistics
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'User Statistics',0,1);
$pdf->SetFont('Arial','',10);
$pdf->Cell(100,8,'Total Users:',0,0);
$pdf->Cell(0,8,number_format($total_users),0,1);
$pdf->Cell(100,8,'Active Users:',0,0);
$pdf->Cell(0,8,number_format($active_users).' ('.round(($active_users/$total_users)*100,2).'%)',0,1);
$pdf->Ln(5);

// Subscription Statistics
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Subscription Statistics',0,1);
$pdf->SetFont('Arial','',10);
$pdf->Cell(100,8,'Total Subscriptions:',0,0);
$pdf->Cell(0,8,number_format($total_subs),0,1);
$pdf->Cell(100,8,'Total Revenue:',0,0);
$pdf->Cell(0,8,'₱'.number_format($total_revenue,2),0,1);
$pdf->Cell(100,8,'Most Popular Plan:',0,0);
$pdf->Cell(0,8,$popular_plan['plan_name'].' ('.$popular_plan['count'].' purchases)',0,1);
$pdf->Cell(100,8,'Total Plans Available:',0,0);
$pdf->Cell(0,8,number_format($total_plans),0,1);
$pdf->Ln(10);

// Recent Subscriptions (last 7 days)
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Recent Subscriptions (Last 7 Days)',0,1);
$pdf->SetFont('Arial','',8);

$result = $conn->query("SELECT p.plan_name, p.amount, u.full_name, p.payment_date FROM ba_payments p JOIN ba_users u ON p.user_id = u.user_id WHERE p.status = 'completed' AND p.payment_date >= DATE_SUB(NOW(), INTERVAL 7 DAY) ORDER BY p.payment_date DESC LIMIT 10");

$pdf->Cell(40,8,'Date',1,0,'C');
$pdf->Cell(60,8,'Customer',1,0,'C');
$pdf->Cell(50,8,'Plan',1,0,'C');
$pdf->Cell(40,8,'Amount',1,1,'C');

while($row = $result->fetch_assoc()) {
    $pdf->Cell(40,8,date('m/d/Y',strtotime($row['payment_date'])),1,0);
    $pdf->Cell(60,8,$row['full_name'],1,0);
    $pdf->Cell(50,8,$row['plan_name'],1,0);
    $pdf->Cell(40,8,'₱'.number_format($row['amount'],2),1,1,'R');
}

$pdf->Output('D','audit_report_'.date('Ymd').'.pdf');
exit();
?>
