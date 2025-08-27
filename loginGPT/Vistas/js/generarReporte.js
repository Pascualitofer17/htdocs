// Abrir el modal de selección de formato de reporte
document.getElementById('btn-generar-reporte').addEventListener('click', function() {
    var myModal = new bootstrap.Modal(document.getElementById('reporteModal'), {});
    myModal.show();
});

// Generar PDF
document.getElementById('btn-pdf').addEventListener('click', function() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({
        orientation: 'portrait',
        unit: 'pt',
        format: 'letter'
    });

    const img = new Image();
    img.src = 'Vistas/img/perfil.png'; 
    img.onload = function() {
        doc.addImage(img, 'PNG', 500, 10, 50, 50);
        doc.setFontSize(18);
        doc.setTextColor(0, 128, 255);
        doc.text("Reporte de Usuarios", doc.internal.pageSize.getWidth() / 2, 30, { align: 'center' });

        const usuarios = JSON.parse(document.getElementById('usuarios-data').textContent);
        const columns = [
            { header: 'ID', dataKey: 'id' },
            { header: 'Usuario', dataKey: 'username' },
            { header: 'Nombre', dataKey: 'nombre' },
            { header: 'Apellidos', dataKey: 'apellidos' },
            { header: 'Colegio', dataKey: 'colegio' },
            { header: 'Celular', dataKey: 'celular' },
            { header: 'Carrera', dataKey: 'carrera' }
        ];
        const data = usuarios.map(usuario => ({
            id: usuario.id,
            username: usuario.username,
            nombre: usuario.nombre,
            apellidos: usuario.apellidos,
            colegio: usuario.colegio,
            celular: usuario.celular,
            carrera: usuario.carrera
        }));

        doc.autoTable({
            columns: columns,
            body: data,
            startY: 70,
            theme: 'grid',
            headStyles: {
                fillColor: [0, 128, 255],
                textColor: [255, 255, 255],
                fontStyle: 'bold'
            },
            bodyStyles: {
                fillColor: [245, 245, 245]
            },
            alternateRowStyles: {
                fillColor: [255, 255, 255]
            },
            styles: {
                fontSize: 10
            },
            margin: { top: 70, bottom: 40 }
        });

        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            const pageSize = doc.internal.pageSize;
            const pageHeight = pageSize.height ? pageSize.height : pageSize.getHeight();

            const currentDate = new Date();
            const dateStr = currentDate.toLocaleDateString();
            const timeStr = currentDate.toLocaleTimeString();

            doc.setFontSize(10);
            doc.text(`Fecha de impresión: ${dateStr} ${timeStr}`, 40, pageHeight - 20);
        }

        doc.save("reporte_usuarios.pdf");
    };
});

// Generar Excel
document.getElementById('btn-excel').addEventListener('click', function() {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'Vistas/phpspreadsheet/generarExcel.php', true);
    xhr.responseType = 'blob';
    xhr.onload = function() {
        if (xhr.status === 200) {
            var blob = new Blob([xhr.response], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = 'reporte_usuarios.xlsx';
            document.body.appendChild(a);
            a.click();
            URL.revokeObjectURL(url);
        } else {
            Swal.fire({
                title: 'Error',
                text: 'Hubo un error al generar el archivo Excel.',
                icon: 'error',
                confirmButtonText: 'Intentar de nuevo'
            });
        }
    };
    xhr.send();
});
