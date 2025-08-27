//Borrar Comunicado

$(".TB").on("click", ".BorrarHSimple", function(){

	var HSid = $(this).attr("HSid");
	var HSimagen = $(this).attr("HSimagen");

	window.location = "index.php?url=hsimple&HSid="+HSid+"&HSimagen="+HSimagen;

})


// Traer Datos para Actualizar
$(".TB").on("click", ".EditarHSimple", function(){

	var HSid = $(this).attr("HSid");
	var datos = new FormData();

	datos.append("HSid", HSid);

	$.ajax({

		url: "Ajax/hsimpleA.php",
		method: "POST",
		data: datos,
		cache: false,
		contentType: false,
		processData: false,
		dataType: "json",

		success: function(resultado){

			$("#HSid").val(resultado["id"]);

			$("#tituloED").val(resultado["titulo"]);

			$("#descripcionED").val(resultado["descripcion"]);

			$("#ordenED").val(resultado["orden"]);

			$("#imagenActualED").val(resultado["imagen"]);
			
			$(".visor").attr("src", resultado["imagen"]);

		}

	})

})