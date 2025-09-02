<?php

require('fpdf1860/fpdf.php');
require_once 'db_helper.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$payment_id = isset($_GET['payment_id']) ? intval($_GET['payment_id']) : 0;

$stmt = $conn->prepare("  SELECT p.*, u.full_name, u.email, u.phone_number
    FROM payments p
    JOIN users u ON p.user_id = u.user_id
    WHERE p.payment_id = ?
");
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();

if (!$payment) {
    die("Payment record not found");
}

if ($payment['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] != 'admin') {
    die("You are not authorized to view this receipt");
}

class PDF extends FPDF {
    function Header() {
        $this->Image('uploads/logo.png', 10, 6, 30);
        $this->SetFont('Arial','B',15);
        $this->Cell(80);
        $this->Cell(30,10,'Payment Receipt',0,0,'C');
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
$pdf->Cell(0,10,'Bike Alert',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'346 Teresa Ext. Maypajo, Caloocan City',0,1,'C');
$pdf->Cell(0,10,'Phone: 090000000000 | Email: bikealert.2024@gmail.com',0,1,'C');
$pdf->Ln(10);

// Receipt Info
$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Receipt Number:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'BG-'.str_pad($payment['payment_id'], 5, '0', STR_PAD_LEFT),0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Date Issued:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,date('F j, Y \a\t g:i A', strtotime($payment['payment_date'])),0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Transaction ID:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,$payment['paypal_transaction_id'],0,1);
$pdf->Ln(10);

// Customer Info
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Customer Details',0,1);
$pdf->SetFont('Arial','',12);

$pdf->Cell(40,10,'Name:',0,0);
$pdf->Cell(0,10,$payment['full_name'],0,1);

$pdf->Cell(40,10,'Email:',0,0);
$pdf->Cell(0,10,$payment['email'],0,1);

$pdf->Cell(40,10,'Phone:',0,0);
$pdf->Cell(0,10,$payment['phone_number'],0,1);
$pdf->Ln(15);

// Payment Details
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Payment Details',0,1);
$pdf->SetFont('Arial','',12);

// Table
$pdf->SetFillColor(200,220,255);
$pdf->Cell(120,10,'Description',1,0,'L',true);
$pdf->Cell(30,10,'Amount',1,1,'R',true);

$pdf->Cell(120,10,$payment['plan_name'],1,0);
$pdf->Cell(30,10,'₱'.number_format($payment['amount'], 2),1,1,'R');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(120,10,'Total',1,0,'R');
$pdf->Cell(30,10,'₱'.number_format($payment['amount'], 2),1,1,'R');
$pdf->Ln(20);

// Footer
$pdf->SetFont('Arial','I',12);
$pdf->Cell(0,10,'Thank you for your business!',0,1,'C');
$pdf->Cell(0,10,'This receipt serves as your official record of payment.',0,1,'C');

$pdf->Output('D', 'Receipt_'.$payment_id.'.pdf');
?>
