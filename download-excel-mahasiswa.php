<?php
require 'config/app.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$activeWorksheet = $spreadsheet->getActiveSheet();

// Header kolom
$activeWorksheet->setCellValue('A2', 'No');
$activeWorksheet->setCellValue('B2', 'Nama');
$activeWorksheet->setCellValue('C2', 'Program Studi');
$activeWorksheet->setCellValue('D2', 'Jenis Kelamin');
$activeWorksheet->setCellValue('E2', 'Telepon');
$activeWorksheet->setCellValue('F2', 'Email');
$activeWorksheet->setCellValue('G2', 'Foto');

// Ambil data mahasiswa
$data_mahasiswa = select("SELECT * FROM mahasiswa");

$no = 1;
$start = 3;

// Isi data ke dalam tabel Excel
foreach ($data_mahasiswa as $mahasiswa) {
    $activeWorksheet->setCellValue('A' . $start, $no++);
    $activeWorksheet->setCellValue('B' . $start, $mahasiswa['nama']);
    $activeWorksheet->setCellValue('C' . $start, $mahasiswa['prodi']);
    $activeWorksheet->setCellValue('D' . $start, $mahasiswa['jk']);
    $activeWorksheet->setCellValue('E' . $start, $mahasiswa['telepon']);
    $activeWorksheet->setCellValue('F' . $start, $mahasiswa['email']);
    $activeWorksheet->setCellValue('G' . $start, 'http://localhost/phpcruds/assets/img/' . $mahasiswa['foto']);
    $start++;
}

// Border excel
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['argb' => '000000'],
        ],
    ],
];

$border = $start - 1;

// Terapkan border dari A2 sampai G (baris terakhir)
$activeWorksheet->getStyle('A2:G' . $border)->applyFromArray($styleArray);

// Simpan dan kirim ke browser
$writer = new Xlsx($spreadsheet);
$filename = 'Laporan_Data_Mahasiswa_' . date('Y-m-d') . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Langsung kirim file tanpa perlu simpan dulu di server
$writer->save('php://output');
exit;

