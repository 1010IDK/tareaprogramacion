<?php
require('../fpdf/fpdf.php'); 
include_once("conex.php");
conectar();

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Reporte de Usuarios',0,1,'C');
        $this->Ln(5);
    }
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Pagina '.$this->PageNo(),0,0,'C');
    }
}

if (isset($_GET['cedula']) && !empty($_GET['cedula'])) {
    $cedula = intval($_GET['cedula']);
    $sql = "SELECT * FROM usuario WHERE cedula = $cedula";
    $rs = $con->query($sql);

    if ($rs->num_rows > 0) {
        $row = $rs->fetch_assoc();
        $pdf = new PDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(0,10,"Reporte Individual",0,1,'C');
        $pdf->Ln(5);
        $pdf->Cell(50,10,"Nombre:",0,0);
        $pdf->Cell(0,10,utf8_decode($row['nombrecompleto']),0,1);
        $pdf->Cell(50,10,"Cedula:",0,0);
        $pdf->Cell(0,10,$row['cedula'],0,1);
        $pdf->Cell(50,10,"Login:",0,0);
        $pdf->Cell(0,10,$row['login'],0,1);
        $pdf->Cell(50,10,"Nivel:",0,0);
        $pdf->Cell(0,10,$row['nivel'],0,1);
        $pdf->Output('I', 'reporte_individual.pdf');
        exit;
    } else {
        echo "Usuario no encontrado.";
        exit;
    }
} else {
    // Reporte general
    $sql = "SELECT * FROM usuario";
    $rs = $con->query($sql);

    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,10,"Reporte General",0,1,'C');
    $pdf->Ln(5);

    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(50,10,"Nombre",1);
    $pdf->Cell(30,10,"Cedula",1);
    $pdf->Cell(40,10,"Login",1);
    $pdf->Cell(40,10,"Nivel",1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',10);
    while ($row = $rs->fetch_assoc()) {
        $pdf->Cell(50,10,utf8_decode($row['nombrecompleto']),1);
        $pdf->Cell(30,10,$row['cedula'],1);
        $pdf->Cell(40,10,$row['login'],1);
        $pdf->Cell(40,10,$row['nivel'],1);
        $pdf->Ln();
    }
    $pdf->Output('I', 'reporte_general.pdf');
    exit;
}
?>