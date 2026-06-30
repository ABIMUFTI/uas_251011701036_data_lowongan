<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../view/auth/login.php');
    exit();
}
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../model/LowonganModel.php';

$lowonganModel = new LowonganModel();
$dataLowongan = $lowonganModel->getAllLowongan();

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator('Portal Lowongan Kerja');
$pdf->SetAuthor($_SESSION['nama_lengkap']);
$pdf->SetTitle('Laporan Data Lowongan Pekerjaan');
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, '💼 Laporan Data Lowongan Pekerjaan', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 8, 'Tanggal: ' . date('d F Y'), 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFillColor(44, 62, 80);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 9);
$pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'ID', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Perusahaan', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Posisi', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Lokasi', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Status', 1, 1, 'C', true);

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 9);
$no = 1;
foreach ($dataLowongan as $lowongan) {
    $pdf->Cell(10, 7, $no++, 1, 0, 'C');
    $pdf->Cell(25, 7, $lowongan['id'], 1, 0, 'C');
    $pdf->Cell(50, 7, $lowongan['nama_perusahaan'], 1, 0, 'L');
    $pdf->Cell(40, 7, $lowongan['posisi'], 1, 0, 'L');
    $pdf->Cell(35, 7, $lowongan['lokasi'], 1, 0, 'C');
    $pdf->Cell(30, 7, $lowongan['status'], 1, 1, 'C');
}

$pdf->Output('laporan_lowongan.pdf', 'I');
?>