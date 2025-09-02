<?php
require('fpdf.php');

class PDF extends FPDF {


    function FillQuarterPageWithBlue() {

        $this->SetFillColor(135, 206, 235);

        $width = $this->GetPageWidth();
        $height = $this->GetPageHeight();
        $this->Rect(0, 0, $width / 3, $height / 1, 'F');
    }


}



// Create PDF instance
$pdf = new PDF();
$pdf->AddPage();
$pdf->FillQuarterPageWithBlue();

$about_me = 'I experience some programming language syntax for the past 3 years. Includeing Java, C#, Python, PHP. Aside from knowing different programming language syntax, I also have experience about handling database and used softwares like workbench, microsoft sql.';
$experience1 = "I learned java during my first year in college because its the language that we used to create the console program that we made. I lead a team of 4 in a case study before. We made a website using PHP, myphpadmin as our case study for the third year project.";
$experience2 = "I also studied the syntax of python before I graduated K-12. I learned about the programming fundamentals and made my first game using python and pygame library.";

$recent_projects = ['Grading system', 'Order taking System', 'Beauty salon Website'];
$project_description = ['The console project we did during first year college using java', 'Using C#, .NET framework and MicrosoftSQL, we made a order taking system for my second year in college', 'We made a beauty salon Website using PHP, phpmyadmin, and joined with bootstrap for seamless designs'];

$contact = ['belenjohnjosephg.bsit@gmail.com', '09157315157', 'Caloocan City'];

$bullet = chr(149);

$school = 'University of caloocan City BS, Information Technology';

$skills = '1.) java
2.) C#
3.) php
4.) MYSQL
5.) Web Development';

$cell_width = 115;
$cell_height = 6;
$left_margin = 15;
$right_margin = 10;
$another_left_margin = 73;

$name = 'John Joseph G. Belen';

$pdf->SetFont('times', 'B', 25);
$pdf->Cell($cell_width / 2, 20, "Education", 0, 0, 'L');

$pdf->SetFont('times', 'B', 50);
$pdf->SetX($pdf->GetX() + $left_margin);
$pdf->MultiCell($cell_width, 20, $name, 0, 'L');
$pdf->Ln(5);

$pdf->SetY(30);
$pdf->SetFont('times', '', 15);
$pdf->Multicell($cell_width / 2, 8, "$school", 0, 'L');
$pdf->Ln(10);

$pdf->SetFont('times', 'B', 25);
$pdf->Cell($cell_width / 2, 20, "Skills", 0, 0, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->SetX($pdf->GetX() + $left_margin);
$pdf->MultiCell($cell_width, $cell_height, $about_me, 0, 'L');
$pdf->Ln(5);


$pdf->SetY(85);
$pdf->SetFont('times', '', 15);
$pdf->MultiCell($cell_width / 2, 8, $skills, 0, 'L');
$pdf->Ln(0);


$pdf->Image('', 15, 175, 40);
$pdf->Image('', 10, 235, 50);


$pdf->SetY(95);
$pdf->SetFont('', '', 10);
$pdf->SetLineWidth(1);
$pdf->SetX($pdf->GetX() + $another_left_margin);
$pdf->Cell($cell_width, 0, '', 'T', 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 15);
$pdf->SetLineWidth(0);
$pdf->SetX($pdf->GetX() + $another_left_margin);
$pdf->Multicell($cell_width, $cell_height, 'Experience', 0, 'L');
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 10);
$pdf->SetX($pdf->GetX() + $another_left_margin);
$pdf->Multicell($cell_width, $cell_height, $experience1, 0, 'L');
$pdf->Ln(2);

$pdf->SetFont('Arial', '', 10);
$pdf->SetX($pdf->GetX() + $another_left_margin);
$pdf->Multicell($cell_width, $cell_height, $experience2, 0, 'L');
$pdf->Ln(5);

$pdf->SetFont('', '', 10);
$pdf->SetLineWidth(1);
$pdf->SetX($pdf->GetX() + $another_left_margin);
$pdf->Cell($cell_width, 0, '', 'T', 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 15);
$pdf->SetLineWidth(0);
$pdf->SetX($pdf->GetX() + $another_left_margin);
$pdf->Multicell($cell_width, $cell_height, 'Recent Projects', 0, 'L');
$pdf->Ln(5);


for ($i=0; $i < count($recent_projects); $i++) {
  $pdf->SetFont('Arial', 'B', 10);
  $pdf->SetX($pdf->GetX() + $another_left_margin);
  $pdf->Cell($cell_width, $cell_height, $i + 1 . '.)' . ' ' . $recent_projects[$i], 0, 'L');
  $pdf->Ln(1);
  $pdf->SetFont('Arial', '', 10);
  $pdf->SetX($pdf->GetX() + $another_left_margin);
  $pdf->MultiCell($cell_width, $cell_height, $bullet . ' ' . $project_description[$i], 0, 'L');
  $pdf->Ln(1);
}
$pdf->Ln(5);

$pdf->SetFont('', '', 10);
$pdf->SetLineWidth(1);
$pdf->SetX($pdf->GetX() + $another_left_margin);
$pdf->Cell($cell_width, 0, '', 'T', 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 15);
$pdf->SetLineWidth(0);
$pdf->SetX($pdf->GetX() + $another_left_margin);
$pdf->Multicell($cell_width, $cell_height, 'Contact', 0, 'L');
$pdf->Ln(5);

for ($i=0; $i < count($contact); $i++) {
  $pdf->SetFont('Arial', 'B', 10);
  $pdf->SetX($pdf->GetX() + $another_left_margin);
  $pdf->Cell($cell_width, $cell_height, $bullet . ' ' . $contact[$i], 0, 'L');
  $pdf->Ln(1);
}
$pdf->Ln(10);

$pdf->Output();
?>
