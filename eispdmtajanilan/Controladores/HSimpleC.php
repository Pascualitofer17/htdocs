<?php

class HSimpleC{

	public function VerHSimpleC(){

		$tablaBD = "hsimple";

		$respuesta = HSimpleM::VerHSimpleM($tablaBD);

		foreach ($respuesta as $key => $value) {
			
			
			
			
			
			
			
			
			if($value["descripcion"] == "oculto"){
	

} else{
    	echo '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 proj_gallery_grid" data-aos="zoom-in">

					<div class="section_1_gallery_grid">

						<div class="price-block agile">

						<a title="'.$value["descripcion"].'" href="admin/'.$value["imagen"].'" class="img-fluid">

								<div class="section_1_gallery_grid1">
									<div class="price-gd-top">

									<h5>'.$value["titulo"].'</h5>
								<img src="admin/'.$value["imagen"].'" alt=" " class="img-fluid" />
								<br>
									<h6>'.$value["descripcion"].'</h6>
								</div>
								

							</div>

						</a>

						</div>

					</div>

				</div>



				';
}











		}

	}

}
