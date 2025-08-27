<?php
// controller/generarPDF.php

// Incluir el autoload de Composer para cargar Dompdf y demás dependencias
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../model/Database.php';

use Dompdf\Dompdf;

// Crear la conexión a la base de datos
$database = new Database();
$db = $database->getConnection();

// Consulta para obtener todos los registros de estudiantes
$query = "SELECT id, apellido_paterno, apellido_materno, nombres, whatsapp, carrera, fecha_nacimiento, genero, cedula_identidad, fecha_registro, telefono_movil, correo_electronico, persona_contacto, telefono_contacto 
          FROM students ORDER BY id DESC";
$result = $db->query($query);

// Construir el contenido HTML del reporte con estilos reducidos
$html = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Reporte de Estudiantes</title>
  <style>
    /* Reducir márgenes y espacio en la página */
    @page { margin: 5px; }
    body { 
      font-family: DejaVu Sans, sans-serif; 
      margin: 2px; 
      font-size: 8px; 
    }
    h2 { 
      text-align: center; 
      font-size: 10px; 
      margin-bottom: 5px;
    }
    table { 
      width: 100%; 
      border-collapse: collapse; 
      table-layout: fixed; 
      word-wrap: break-word; 
      margin-top: 5px;
    }
    table, th, td { 
      border: 1px solid #000; 
    }
    th { 
      background-color: #4472C4; 
      color: #fff; 
      padding: 2px; 
      text-align: center;
    }
    td { 
      padding: 2px; 
      text-align: left; 
      overflow-wrap: break-word;
    }
  </style>
</head>
<body>
  <h2>Reporte de Estudiantes Inscritos</h2>
  <table>
    <thead>
      <tr>
        <th style="width:3%;">ID</th>
        <th style="width:7%;">Apellido Paterno</th>
        <th style="width:7%;">Apellido Materno</th>
        <th style="width:8%;">Nombres</th>
        <th style="width:7%;">WhatsApp</th>
        <th style="width:7%;">Carrera</th>
        <th style="width:7%;">F. Nac.</th>
        <th style="width:5%;">Género</th>
        <th style="width:7%;">Cédula</th>
        <th style="width:7%;">F. Reg.</th>
        <th style="width:7%;">Teléfono Móvil</th>
        <th style="width:7%;">Correo</th>
        <th style="width:7%;">Persona Contacto</th>
        <th style="width:7%;">Teléfono Contacto</th>
      </tr>
    </thead>
    <tbody>
';

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($row['id']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['apellido_paterno']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['apellido_materno']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['nombres']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['whatsapp']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['carrera']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['fecha_nacimiento']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['genero']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['cedula_identidad']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['fecha_registro']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['telefono_movil']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['correo_electronico']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['persona_contacto']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['telefono_contacto']) . '</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="14" style="text-align: center;">No se encontraron registros.</td></tr>';
}

$html .= '
    </tbody>
  </table>
</body>
</html>
';

// Instanciar Dompdf y cargar el HTML
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// Configurar el tamaño y la orientación de la página a Legal en horizontal
$dompdf->setPaper('Legal', 'landscape');

// Renderizar el HTML a PDF
$dompdf->render();

// Enviar el PDF generado al navegador para descarga
$dompdf->stream("ReporteEstudiantes.pdf", ["Attachment" => 1]);
exit();
