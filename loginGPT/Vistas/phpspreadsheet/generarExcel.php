<?php
require 'vendor/autoload.php'; // Incluir autoload de Composer para PhpSpreadsheet
require_once '../../Modelos/ConexionBD.php'; // Incluir la conexión a la base de datos

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

date_default_timezone_set('America/La_Paz');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Título del documento
    $sheet->setCellValue('A2', 'Reporte de Usuarios');
    $sheet->mergeCells('A2:H2'); 
    $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(18)->getColor()->setRGB('0080FF');
    $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Insertar la imagen del logo si está en la ruta correcta
    $drawing = new Drawing();
    $drawing->setName('Logo');
    $drawing->setDescription('Logo');
    $drawing->setPath('../img/perfil.png'); // Asegúrate de que esta ruta sea correcta
    $drawing->setHeight(80);
    $drawing->setCoordinates('I1'); 
    $drawing->setWorksheet($sheet);
    
    // Encabezados de la tabla
    $headers = ['ID', 'Usuario', 'Nombre', 'Apellidos', 'Colegio', 'Celular', 'Carrera', 'Fecha de Creación'];
    $colIndex = 'B';
    $startRow = 5;
    foreach ($headers as $header) {
        $sheet->setCellValue($colIndex . $startRow, $header);
        $sheet->getStyle($colIndex . $startRow)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($colIndex . $startRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('0080FF');
        $sheet->getStyle($colIndex . $startRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($colIndex . $startRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $colIndex++;
    }

    // Conectar a la base de datos
    $conn = ConexionBD::conectar();
    $sql = "SELECT id, username, nombre, apellidos, colegio, celular, carrera, created_at FROM usuarios";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Rellenar datos en la tabla de Excel
    $row = $startRow + 1;
    foreach ($result as $usuario) {
        $sheet->setCellValue('B' . $row, $usuario['id']);
        $sheet->setCellValue('C' . $row, $usuario['username']);
        $sheet->setCellValue('D' . $row, $usuario['nombre']);
        $sheet->setCellValue('E' . $row, $usuario['apellidos']);
        $sheet->setCellValue('F' . $row, $usuario['colegio']);
        $sheet->setCellValue('G' . $row, $usuario['celular']);
        $sheet->setCellValue('H' . $row, $usuario['carrera']);
        $sheet->setCellValue('I' . $row, $usuario['created_at']);

        $sheet->getStyle('B' . $row . ':I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . $row . ':I' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $row++;
    }

    // Pie de página con fecha y hora
    $currentDateTime = date('d/m/Y H:i:s');
    $sheet->setCellValue('B' . ($row + 1), 'Fecha de reporte: ' . $currentDateTime);
    $sheet->getStyle('B' . ($row + 1))->getFont()->setItalic(true);
    $sheet->getStyle('B' . ($row + 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

    // Ajuste de columnas
    foreach (range('B', 'I') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    // Configuración de salida del archivo
    $writer = new Xlsx($spreadsheet);
    $filename = 'reporte_usuarios.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer->save('php://output');
    exit;
}
