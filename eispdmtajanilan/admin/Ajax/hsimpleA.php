<?php

require_once "../Controladores/HSimpleC.php";
require_once "../Modelos/HSimpleM.php";

class AjaxHSimple{

	public $HSid;

	public function EditarHSimpleA(){

		$item = "id";
		$valor = $this->HSid;

		$respuesta = HSimpleC::VerHSimpleC($item, $valor);

		echo json_encode($respuesta);

	}

}


if(isset($_POST["HSid"])){

	$editarG = new AjaxHSimple();
	$editarG -> HSid = $_POST["HSid"];
	$editarG -> EditarHSimpleA();

}