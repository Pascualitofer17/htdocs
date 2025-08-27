<?php

class HSimpleC{

	//Crear Comunicados
	public function CrearHSimpleC(){

		if(isset($_POST["tituloN"])){

			$rutaImg = "";

			if(isset($_FILES["imagenN"]["tmp_name"]) && !empty($_FILES["imagenN"]["tmp_name"])){

				if($_FILES["imagenN"]["type"] == "image/png"){

					$nombre = mt_rand(10,999);

					$rutaImg = "Vistas/img/hsimple/Gal".$nombre.".png";

					$imagen = imagecreatefrompng($_FILES["imagenN"]["tmp_name"]);

					imagepng($imagen, $rutaImg);

				}


				if($_FILES["imagenN"]["type"] == "image/jpeg"){

					$nombre = mt_rand(10,999);

					$rutaImg = "Vistas/img/hsimple/Gal".$nombre.".jpeg";

					$imagen = imagecreatefromjpeg($_FILES["imagenN"]["tmp_name"]);

					imagejpeg($imagen, $rutaImg);

				}

			}


			$tablaBD = "hsimple";

			$datosC = array("titulo"=>$_POST["tituloN"], "descripcion"=>$_POST["descripcionN"], "orden"=>$_POST["ordenN"], "imagen"=>$rutaImg);

			$respuesta = HSimpleM::CrearHSimpleM($tablaBD, $datosC);

			if($respuesta == true){

				echo '<script>

					window.location = "hsimple";

				</script>';

			}else{

				echo 'ERROR AL CREAR IMAGEN';

			}

		}
	}

	//Ver Comunicados
	static public function VerHSimpleC($item, $valor){

		$respuesta = HSimpleM::VerHSimpleM("hsimple", $item, $valor);

		return $respuesta;
	}

	//Borrar Comunicados
	public function BorrarHSimpleC(){

		if(isset($_GET["HSid"])){

			$tablaBD = "hsimple";
			$id = $_GET["HSid"];

			if($_GET["HSimagen"] != ""){

				unlink($_GET["HSimagen"]);

			}

			$respuesta = HSimpleM::BorrarHSimpleM($tablaBD, $id);

			if($respuesta == true){

				echo '<script>

					window.location = "hsimple";

				</script>';

			}else{

				echo 'ERROR AL BORRAR IMAGEN';

			}

		}
	}

	//Actualizar Comunicados
	public function ActualizarHSimpleC(){

		if(isset($_POST["HSid"])){

			$rutaImg = $_POST["imagenActualED"];

			if(isset($_FILES["imagenED"]["tmp_name"]) && !empty($_FILES["imagenED"]["tmp_name"])){

				if(!empty($_POST["imagenActualED"])){

					unlink($_POST["imagenActualED"]);

				}else{

					mkdir($direc, 0755);

				}


				if($_FILES["imagenED"]["type"] == "image/png"){

					$nombre = mt_rand(10, 999);

					$rutaImg = "Vistas/img/hsimple/Gal".$nombre.".png";

					$imagen = imagecreatefrompng($_FILES["imagenED"]["tmp_name"]);

					imagepng($imagen, $rutaImg);

				}

				if($_FILES["imagenED"]["type"] == "image/jpeg"){

					$nombre = mt_rand(10, 999);

					$rutaImg = "Vistas/img/hsimple/Gal".$nombre.".jpg";

					$imagen = imagecreatefromjpeg($_FILES["imagenED"]["tmp_name"]);

					imagejpeg($imagen, $rutaImg);

				}

			}


			$tablaBD = "hsimple";

			$datosC = array("id"=>$_POST["HSid"], "titulo"=>$_POST["tituloED"], "descripcion"=>$_POST["descripcionED"], "orden"=>$_POST["ordenED"], "imagen"=>$rutaImg);

			$respuesta = HSimpleM::ActualizarHSimpleM($tablaBD, $datosC);

			if($respuesta == true){
			
				echo '<script>

					window.location = "hsimple";

				</script>';

			}else{

				echo 'ERROR AL ACTUALIZAR IMAGEN';

			}

		}
	}
}