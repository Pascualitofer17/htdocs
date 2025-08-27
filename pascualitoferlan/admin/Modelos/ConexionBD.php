<?php 

	class ConexionBD{

		public static function cBD(){


          	//$bd = new PDO("mysql:host=localhost;dbname=pascuali_pascual","pascuali_tofer","@1pascualitofer");
			$bd = new PDO("mysql:host=localhost;dbname=pascuali_pascual","root","");
			$bd -> exec("set names utf8");

			

			return $bd;
		}
	}

 

