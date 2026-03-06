<?php
require_once __DIR__ . '/../vendor/autoload.php';
include '../koneksi.php';

if (!$conn) {
    die('Koneksi database gagal');
}

$query = mysqli_query($conn, "SELECT * FROM pendaftar");
if (!$query) {
    die('Query gagal: ' . mysqli_error($conn));
}

// Create new PDF document
$pdf = new TCPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator('Sistem Pendaftaran');
$pdf->SetTitle('Data Pendaftar');
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(10, 15, 10);
$pdf->SetAutoPageBreak(TRUE, 15);
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 10);

// Title
$pdf->Cell(0, 15, 'DATA PENDAFTAR', 0, 1, 'C');
$pdf->Ln(5);

// Table Header
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(8, 8, 'No', 1, 0, 'C', 1);
$pdf->Cell(30, 8, 'Nama', 1, 0, 'C', 1);
$pdf->Cell(25, 8, 'Alamat', 1, 0, 'C', 1);
$pdf->Cell(25, 8, 'Tempat Lahir', 1, 0, 'C', 1);
$pdf->Cell(22, 8, 'Tgl Lahir', 1, 0, 'C', 1);
$pdf->Cell(15, 8, 'JK', 1, 0, 'C', 1);
$pdf->Cell(15, 8, 'Ayah', 1, 0, 'C', 1);
$pdf->Cell(15, 8, 'Ibu', 1, 0, 'C', 1);
$pdf->Cell(25, 8, 'Telepon', 1, 0, 'C', 1);
$pdf->Cell(20, 8, 'Hasil', 1, 0, 'C', 1);  // Kolom hasil
$pdf->Cell(20, 8, 'Foto', 1, 1, 'C', 1);   // Kolom foto

$pdf->SetFillColor(255, 255, 255);
$no = 1;

while ($data = mysqli_fetch_array($query)) {
    $currentY = $pdf->GetY();
    $rowHeight = 18;

    // Data teks
    $pdf->Cell(8, $rowHeight, $no++, 1, 0, 'C', 1);
    $pdf->Cell(30, $rowHeight, substr($data['nama'] ?? '', 0, 20), 1, 0, 'L', 1);
    $pdf->Cell(25, $rowHeight, substr($data['alamat'] ?? '', 0, 15), 1, 0, 'L', 1);
    $pdf->Cell(25, $rowHeight, substr($data['tempat_lahir'] ?? '', 0, 15), 1, 0, 'L', 1);
    $pdf->Cell(22, $rowHeight, $data['tanggal_lahir'] ?? '', 1, 0, 'C', 1);
    $pdf->Cell(15, $rowHeight, $data['jenis_kelamin'] ?? '', 1, 0, 'C', 1);
    $pdf->Cell(15, $rowHeight, substr($data['ayah'] ?? '', 0, 8), 1, 0, 'L', 1);
    $pdf->Cell(15, $rowHeight, substr($data['ibu'] ?? '', 0, 8), 1, 0, 'L', 1);
    $pdf->Cell(25, $rowHeight, $data['telepon'] ?? '', 1, 0, 'C', 1);

    // Kolom hasil
    $hasil = $data['status'] ?? '-';
    $pdf->Cell(20, $rowHeight, $hasil, 1, 0, 'C', 1);

    // Kolom foto (kosong dulu, gambar akan ditambahkan di atas cell ini)
    $fotoPath = __DIR__ . '/../uploads/' . $data['foto'];
    if (!empty($data['foto']) && file_exists($fotoPath)) {
        $xFoto = $pdf->GetX() + 2;
        $yFoto = $pdf->GetY() + 1;
        try {
            $pdf->Cell(20, $rowHeight, '', 1, 1, 'C', 1); // Buat cell kosong
            $pdf->Image($fotoPath, $xFoto, $yFoto, 16, 14, '', '', '', false, 300);
        } catch (Exception $e) {
            $pdf->Cell(20, $rowHeight, 'Err', 1, 1, 'C', 1);
        }
    } else {
        $pdf->Cell(20, $rowHeight, '-', 1, 1, 'C', 1);
    }
}

$pdf->Output('data_pendaftar.pdf', 'I');
