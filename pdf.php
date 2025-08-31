<?php
 include "fpdf/fpdf.php";
 if(isset($_GET['id'])){
    $id = $_GET['id'];
    include "db_pm.php";

    $sql = "SELECT id, school_id, full_name, grade_section, age, gender, complaint,
                    intervention, description, 
                     DATE_FORMAT(date_time, '%M %e, %Y') AS formatted_date, 
                     DATE_FORMAT(time, '%h:%i:%s %p') AS formatted_time,
                     Temperature, pulse_rate, blood_pressure, height, weight
                     FROM `patient_db` WHERE id=$id";
   $result = $connection->query($sql);

   $row = mysqli_fetch_array($result);
 }
   
 

   $pdf = new FPDF();
   $pdf->AddPage();
   
   $pdf->SetFont('Arial' ,'b', 15);
   $pdf->SetTextColor(128, 0, 0);
   $pdf->Cell(0,10,'Philippine Womens College of Davao',0,1,'C');
  
   
   $pdf->SetFont('Arial' ,'', 10);
   $pdf->SetTextColor(0,0,0);
   $pdf->Cell(0,5,'University Avenue, Juna Subdivision, Matina, Davao City',0,1,'C');
   $pdf->Cell(0,5,'Tel. No. (028) 297-8035',0,1,'C');
   $pdf->Cell(0,5,'Patient Information',0,1,'C');
   
   $pdf->Ln(15);
   $pdf->SetFont('Arial' ,'', 12);
   $pdf->SetTextColor(0,0,0);
   $cellWidthLabel = 50; // Width for labels
   $cellWidthValue = 100; // Width for values
   $pdf->Cell($cellWidthLabel, 10, 'Date:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['formatted_date'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Time:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['formatted_time'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'ID Number:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['school_id'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Full Name:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['full_name'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Grade & Section:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['grade_section'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Age:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['age'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Gender:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['gender'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Complaint:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['complaint'], 0, 1); // Use MultiCell for potentially long text
   $pdf->Cell($cellWidthLabel, 10, 'Intervention:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['intervention'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Temperature:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['Temperature'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Pulse Rate:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['pulse_rate'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Blood Pressure:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['blood_pressure'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Height:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['height'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Weight:', 0, 0);
   $pdf->Cell($cellWidthValue, 10, $row['weight'], 0, 1);
   $pdf->Cell($cellWidthLabel, 10, 'Notes:', 0, 0);
   $pdf->MultiCell($cellWidthValue, 10, $row['description'], 0, 1);


   //line here
$pdf->Ln(10);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

$pdf->Ln(30);

$pdf->SetFont('Arial' ,'b', 12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(50,10,'Signature By: Nurse/Doctor','T');



 $pdf->Output();







?>





