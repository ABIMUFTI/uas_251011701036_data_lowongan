<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../view/auth/login.php');
    exit();
}
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../model/LowonganModel.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$lowonganModel = new LowonganModel();
$dataLowongan = $lowonganModel->getAllLowongan();

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Lowongan');

$sheet->mergeCells('A1:G1');
$sheet->setCellValue('A1', 'LAPORAN DATA LOWONGAN PEKERJAAN');
$sheet->getStyle('A1')->applyFromArray([
    'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2c3e50']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
]);
$sheet->getRowDimension(1)->setRowHeight(30);

$sheet->mergeCells('A2:G2');
$sheet->setCellValue('A2', 'Tanggal: ' . date('d F Y'));
$sheet->getStyle('A2')->applyFromArray([
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    'font' => ['italic' => true]
]);

$headers = ['No', 'ID', 'Perusahaan', 'Posisi', 'Lokasi', 'Gaji', 'Status'];
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '3', $header);
    $sheet->getStyle($col . '3')->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4ca1af']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
    ]);
    $col++;
}

$row = 4;
$no = 1;
foreach ($dataLowongan as $lowongan) {
    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, $lowongan['id']);
    $sheet->setCellValue('C' . $row, $lowongan['nama_perusahaan']);
    $sheet->setCellValue('D' . $row, $lowongan['posisi']);
    $sheet->setCellValue('E' . $row, $lowongan['lokasi']);
    $sheet->setCellValue('F' . $row, $lowongan['gaji']);
    $sheet->setCellValue('G' . $row, $lowongan['status']);

    if ($no % 2 == 0) {
        $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'dce6f1']]
        ]);
    }
    $row++;
}

foreach (range('A', 'G') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="laporan_lowongan.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>