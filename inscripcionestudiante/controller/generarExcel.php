<?php
// controller/generarExcel.php

// Incluir el autoload de Composer para cargar PhpSpreadsheet y demás dependencias
require_once __DIR__ . '/../vendor/autoload.php';
// Incluir la conexión a la base de datos
require_once __DIR__ . '/../model/Database.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Crear la conexión a la base de datos
$database = new Database();
$db = $database->getConnection();

// Consulta para obtener todos los registros de la tabla "students"
$query = "SELECT id, apellido_paterno, apellido_materno, nombres, whatsapp, carrera, fecha_nacimiento, genero, cedula_identidad, fecha_registro, telefono_movil, correo_electronico, persona_contacto, telefono_contacto 
          FROM students ORDER BY id DESC";
$result = $db->query($query);

// Crear un nuevo objeto Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Estudiantes');

// Definir los encabezados y ubicarlos en la primera fila
$headers = [
    'A1' => 'ID',
    'B1' => 'Apellido Paterno',
    'C1' => 'Apellido Materno',
    'D1' => 'Nombres',
    'E1' => 'WhatsApp',
    'F1' => 'Carrera',
    'G1' => 'Fecha Nacimiento',
    'H1' => 'Género',
    'I1' => 'Cédula Identidad',
    'J1' => 'Fecha Registro',
    'K1' => 'Teléfono Móvil',
    'L1' => 'Correo Electrónico',
    'M1' => 'Persona Contacto',
    'N1' => 'Teléfono Contacto'
];

foreach ($headers as $cell => $headerText) {
    $sheet->setCellValue($cell, $headerText);
}

// Estilo para el encabezado
$headerStyle = [
    'font' => [
        'bold' => true,
        'color' => ['argb' => 'FFFFFFFF'],
        'size' => 12,
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FF4472C4'], // Azul profesional
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical'   => Alignment::VERTICAL_CENTER,
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
        ],
    ],
];
$sheet->getStyle('A1:N1')->applyFromArray($headerStyle);
$sheet->getRowDimension(1)->setRowHeight(30);

// Rellenar los datos de la consulta a partir de la fila 2
$rowNum = 2;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $rowNum, $row['id']);
        $sheet->setCellValue('B' . $rowNum, $row['apellido_paterno']);
        $sheet->setCellValue('C' . $rowNum, $row['apellido_materno']);
        $sheet->setCellValue('D' . $rowNum, $row['nombres']);
        $sheet->setCellValue('E' . $rowNum, $row['whatsapp']);
        $sheet->setCellValue('F' . $rowNum, $row['carrera']);
        $sheet->setCellValue('G' . $rowNum, $row['fecha_nacimiento']);
        $sheet->setCellValue('H' . $rowNum, $row['genero']);
        $sheet->setCellValue('I' . $rowNum, $row['cedula_identidad']);
        $sheet->setCellValue('J' . $rowNum, $row['fecha_registro']);
        $sheet->setCellValue('K' . $rowNum, $row['telefono_movil']);
        $sheet->setCellValue('L' . $rowNum, $row['correo_electronico']);
        $sheet->setCellValue('M' . $rowNum, $row['persona_contacto']);
        $sheet->setCellValue('N' . $rowNum, $row['telefono_contacto']);

        // Aplicar borde fino a cada fila de datos
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        $sheet->getStyle("A{$rowNum}:N{$rowNum}")->applyFromArray($dataStyle);
        $rowNum++;
    }
}

// Autoajustar el ancho de las columnas
foreach (range('A', 'N') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Configurar los encabezados HTTP para la descarga del archivo Excel (.xlsx)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Estudiantes.xlsx"');

// Crear el objeto Writer y enviar el archivo al navegador
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
