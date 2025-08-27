<?php 

	class ConexionBD{

		public static function cBD(){
			//$bd = new PDO("mysql:host=localhost;dbname=pascuali_eispdmt","pascuali_tofer","@1pascualitofer");
            
			$bd = new PDO("mysql:host=localhost;dbname=pascuali_eispdmt","root","");
			$bd -> exec("set names utf8");

			

			return $bd;
		}
	}

 

