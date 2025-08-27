<?php

require_once "admin/Modelos/ConexionBD.php";

class HSimpleM extends ConexionBD{

	static public function VerHSimpleM($tablaBD){

		$pdo = ConexionBD::cBD()->prepare("SELECT imagen, titulo, descripcion FROM $tablaBD ORDER BY orden ASC");

		$pdo -> execute();

		return $pdo -> fetchAll();

		$pdo -> close();

	}

}