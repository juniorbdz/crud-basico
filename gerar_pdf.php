<?php
include 'conexao.php'; require('fpdf/fpdf.php');
$id=$_GET['id'];
$res=$con->query("SELECT * FROM projetos WHERE id=$id");
$d=$res->fetch_assoc();
$pdf=new FPDF();$pdf->AddPage();$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Relatorio de Projeto',0,1,'C');$pdf->Ln(5);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,"ID: ".$d['id'],0,1);
$pdf->Cell(0,10,"Nome: ".$d['nome'],0,1);
$pdf->Cell(0,10,"Responsavel: ".$d['responsavel'],0,1);
$pdf->Cell(0,10,"Data: ".$d['data_inicio'],0,1);
$pdf->Ln(5);
$pdf->MultiCell(0,8,"Descricao:\n".$d['descricao']);
$pdf->Output();
?>