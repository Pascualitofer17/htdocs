<?php

class UsuariosC{

	/*//Ingresar
    public function IngresoUsuariosC() {

        if (isset($_POST["usuario-Ing"])) {

            if (preg_match('/^[a-zA-Z0-9]+$/', $_POST["usuario-Ing"]) && preg_match('/^[a-zA-Z0-9]+$/', $_POST["clave-Ing"])) {

                $datosC = array("usuario" => $_POST["usuario-Ing"]);
                $tablaBD = "usuarios";

                $respuesta = UsuariosM::IngresoUsuariosM($datosC, $tablaBD);

                if ($respuesta && password_verify($_POST["clave-Ing"], $respuesta["clave"])) {

                    $_SESSION["Ingreso"] = true;

                    $_SESSION["id"] = $respuesta["id"];
                    $_SESSION["usuario"] = $respuesta["usuario"];
                    $_SESSION["clave"] = $respuesta["clave"];
                    $_SESSION["foto"] = $respuesta["foto"];
                    $_SESSION["rol"] = $respuesta["rol"];

                    echo '<script>window.location = "inicio";</script>';

                } else {

                    echo 'ERROR AL INGRESAR';

                }

            }

        }

    }*/

    // Ingresar
public function IngresoUsuariosC() {

    if (isset($_POST["usuario-Ing"])) {

        // Cambiamos las expresiones regulares para permitir letras, números y caracteres especiales
        if (preg_match('/^[\w\.\-\@]+$/', $_POST["usuario-Ing"]) && preg_match('/^[\w\W]+$/', $_POST["clave-Ing"])) {

            $datosC = array("usuario" => $_POST["usuario-Ing"]);
            $tablaBD = "usuarios";

            $respuesta = UsuariosM::IngresoUsuariosM($datosC, $tablaBD);

            if ($respuesta && password_verify($_POST["clave-Ing"], $respuesta["clave"])) {

                $_SESSION["Ingreso"] = true;

                $_SESSION["id"] = $respuesta["id"];
                $_SESSION["usuario"] = $respuesta["usuario"];
                $_SESSION["clave"] = $respuesta["clave"];
                $_SESSION["foto"] = $respuesta["foto"];
                $_SESSION["rol"] = $respuesta["rol"];

                echo '<script>window.location = "inicio";</script>';

            } else {

                echo 'ERROR AL INGRESAR';

            }

        } else {
            echo 'Formato de usuario o contraseña no válido';
        }

    }

}




























    


		// Ver Usuarios Controlador
	public function VerUsuariosC(){

	    $tablaBD = "usuarios";

	    $respuesta = UsuariosM::VerUsuariosM($tablaBD);

	    foreach ($respuesta as $key => $value) {
	        
	        echo '<tr>
	                <td>'.($key+1).'</td>
	                <td>'.$value["usuario"].'</td>
	                <td>********</td>'; // Contraseña oculta

	                if($value["foto"] != ""){
	                    echo '<td><img src="'.$value["foto"].'" class="user-image" alt="User Image" width="40px;"></td>';
	                } else {
	                    echo '<td><img src="Vistas/img/usuarios/defecto.png" class="user-image" alt="User Image" width="40px;"></td>';
	                }
	                
	                echo '<td>'.$value["rol"].'</td>

	                <td>
	                  <div class="btn-group">
	                    <button class="btn btn-success EditarU" Uid="'.$value["id"].'"><i class="fa fa-pencil" data-toggle="modal" data-target="#EditarU"></i></button>
	                    <button class="btn btn-danger BorrarU" Uid="'.$value["id"].'" Ufoto="'.$value["foto"].'"><i class="fa fa-times"></i></button>
	                  </div>
	                </td>
	              </tr>';
	    }
	}




	 //Crear Usuarios
    public function CrearUsuariosC() {

        if (isset($_POST["usuarioN"])) {

            $rutaImg = "";

            if (isset($_FILES["fotoN"]["tmp_name"]) && !empty($_FILES["fotoN"]["tmp_name"])) {

                if ($_FILES["fotoN"]["type"] == "image/jpeg") {

                    $nombre = mt_rand(10, 999);

                    $rutaImg = "Vistas/img/usuarios/U".$nombre.".jpg";

                    $foto = imagecreatefromjpeg($_FILES["fotoN"]["tmp_name"]);

                    imagejpeg($foto, $rutaImg);

                }

                if ($_FILES["fotoN"]["type"] == "image/png") {

                    $nombre = mt_rand(10, 999);

                    $rutaImg = "Vistas/img/usuarios/U".$nombre.".png";

                    $foto = imagecreatefrompng($_FILES["fotoN"]["tmp_name"]);

                    imagepng($foto, $rutaImg);

                }

            }

            $tablaBD = "usuarios";






/*
            $datosC = array(
                "usuario" => $_POST["usuarioN"],
                "clave" => password_hash($_POST["claveN"], PASSWORD_BCRYPT),
                "rol" => $_POST["rolN"],
                "foto" => $rutaImg
            );
*/ 


            // En la función CrearUsuariosC
			/*$datosC = array(
			    "usuario" => $_POST["usuarioN"],
			    "clave" => password_hash($_POST["claveN"], PASSWORD_ARGON2ID),  // Cambiamos a ARGON2ID
			    "rol" => $_POST["rolN"],
			    "foto" => $rutaImg
			);*/


			$options = [
			    'memory_cost' => 1 << 18,  // 256 MB de memoria
			    'time_cost'   => 10,        // 10 iteraciones
			    'threads'     => 8         // 8 hilos
			];

			$datosC = array(
			    "usuario" => $_POST["usuarioN"],
			    "clave" => password_hash($_POST["claveN"], PASSWORD_ARGON2ID, $options),  // Cambiamos a ARGON2ID con opciones
			    "rol" => $_POST["rolN"],
			    "foto" => $rutaImg
			);







            $respuesta = UsuariosM::CrearUsuariosM($tablaBD, $datosC);

            if ($respuesta == true) {

                echo '<script>window.location = "usuarios";</script>';

            } else {

                echo 'ERROR AL CREAR USUARIO';

            }

        }

    }



	//Borrar Usuarios
	public function BorrarUsuariosC(){

		if(isset($_GET["Uid"])){

			$tablaBD = "usuarios";
			$datosC = $_GET["Uid"];

			if($_GET["Ufoto"] != ""){

				unlink($_GET["Ufoto"]);

			}

			$respuesta = UsuariosM::BorrarUsuariosM($tablaBD, $datosC);

			if($respuesta == true){

				echo '<script>

						window.location = "usuarios";
						</script>';

				}else{

					echo 'ERROR AL BORRAR USUARIO';

				}

		}

	}



	// Llamar datos para editarlos
	static public function EUsuariosC($item, $valor){

	    $tablaBD = "usuarios";

	    $respuesta = UsuariosM::EUsuariosM($tablaBD, $item, $valor);

	    // Eliminar la contraseña antes de devolverla al frontend
	    if ($respuesta) {
	        unset($respuesta["clave"]);
	    }

	    return $respuesta;
	}




		// Actualizar Usuarios Controlador
	public function ActualizarUsuariosC(){

	    if(isset($_POST["Uid"])){

	        $rutaImg = $_POST["FotoActual"];

	        if(isset($_FILES["fotoE"]["tmp_name"]) && !empty($_FILES["fotoE"]["tmp_name"])){

	            if(!empty($_POST["FotoActual"])){
	                unlink($_POST["FotoActual"]);
	            }else{
	                mkdir($direc, 0755);
	            }

	            if($_FILES["fotoE"]["type"] == "image/jpeg"){
	                $nombre = mt_rand(10,999);
	                $rutaImg = "Vistas/img/usuarios/U".$nombre.".jpg";
	                $foto = imagecreatefromjpeg($_FILES["fotoE"]["tmp_name"]);
	                imagejpeg($foto, $rutaImg);
	            }

	            if($_FILES["fotoE"]["type"] == "image/png"){
	                $nombre = mt_rand(10,999);
	                $rutaImg = "Vistas/img/usuarios/U".$nombre.".png";
	                $foto = imagecreatefrompng($_FILES["fotoE"]["tmp_name"]);
	                imagepng($foto, $rutaImg);
	            }
	        }

	        $tablaBD = "usuarios";




	       /* // Hash de la contraseña antes de enviarla al modelo
	        $claveHash = password_hash($_POST["claveE"], PASSWORD_BCRYPT);

	        $datosC = array(
	            "id" => $_POST["Uid"],
	            "usuario" => $_POST["usuarioE"],
	            "clave" => $claveHash,
	            "rol" => $_POST["rolE"],
	            "foto" => $rutaImg
	        );*/


	        /*$claveHash = password_hash($_POST["claveE"], PASSWORD_ARGON2ID);  // Cambiamos a ARGON2ID

			$datosC = array(
			    "id" => $_POST["Uid"],
			    "usuario" => $_POST["usuarioE"],
			    "clave" => $claveHash,
			    "rol" => $_POST["rolE"],
			    "foto" => $rutaImg
			);*/
			$options = [
			    'memory_cost' => 1 << 18,  // 256 MB de memoria
			    'time_cost'   => 10,        // 10 iteraciones
			    'threads'     => 8         // 8 hilos
			];

			$claveHash = password_hash($_POST["claveE"], PASSWORD_ARGON2ID, $options);  // Aplicamos las mismas opciones

			$datosC = array(
			    "id" => $_POST["Uid"],
			    "usuario" => $_POST["usuarioE"],
			    "clave" => $claveHash,
			    "rol" => $_POST["rolE"],
			    "foto" => $rutaImg
			);















	        $respuesta = UsuariosM::ActualizarUsuariosM($tablaBD, $datosC);

	        if($respuesta == true){
	            echo '<script>
	                    window.location = "usuarios";
	                  </script>';
	        } else {
	            echo 'ERROR AL EDITAR USUARIO';
	        }
	    }
	}



	// Ver Perfil del Usuario Actual
	public function VerPerfilC(){

	    $tablaBD = "usuarios";
	    $id = $_SESSION["id"];

	    $respuesta = UsuariosM::VerPerfilM($tablaBD, $id);

	    // La contraseña no se debe mostrar en el perfil
	    echo '<tr>
	            <td>'.$respuesta["usuario"].'</td>';
	            
	    // No mostramos la contraseña en el perfil
	    echo '<td>********</td>';

	    if ($respuesta["foto"] != "") {
	        echo '<td>
	                <img src="'.$respuesta["foto"].'" class="user-image" alt="User Image" width="40px;">
	              </td>';
	    } else {
	        echo '<td>
	                <img src="Vistas/img/usuarios/defecto.png" class="user-image" alt="User Image" width="40px;">
	              </td>';
	    }

	    echo '<td>
	            <div class="btn-group">
	                <button class="btn btn-success EditarU" Uid="'.$respuesta["id"].'">
	                    <i class="fa fa-pencil" data-toggle="modal" data-target="#EditarU"></i>
	                </button>
	            </div>
	          </td>
	         </tr>';
	}



}