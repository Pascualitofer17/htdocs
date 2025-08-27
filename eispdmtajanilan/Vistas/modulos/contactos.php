<div class="contact py-5" id="contact">
         <div class="container  py-md-3">
		 <div class="w3-head-all mb-3 w3-head-col">
		         <h3>Contactos</h3>
            <h4>Ubicación en Google Maps</h4>
               


               
<div style="position: relative; overflow: hidden; padding-top: 56.25%;">
  <iframe id="mapa" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3842.4135730541784!2d-69.0689353994751!3d-15.62295017393724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915dfbe9475bf659%3A0xe337913e5b22fc8!2sInstituto%20Tecnol%C3%B3gico%20Escuela%20Industrial%20Superior%20Pedro%20Domingo%20Murillo%20IT.%20EISPDM%20Subsede%20Tajani!5e0!3m2!1ses!2sbo!4v1704470301340!5m2!1ses!2sbo" style="border:0; position: absolute; top: 0; left: 0; width: 100%; height: 100%;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

<script>
  window.addEventListener('DOMContentLoaded', adjustMapSize);
  window.addEventListener('resize', adjustMapSize);
  function adjustMapSize() {
    const mapIframe = document.getElementById('mapa');
    const aspectRatio = 9 / 16; // Proporción 16:9
    const containerWidth = mapIframe.offsetWidth;
    const containerHeight = containerWidth * aspectRatio;
    mapIframe.style.height = containerHeight + 'px';
  }
</script>
</div>



		 </div>
			 <div class="address-below">
            <div class="contact-icons text-center row">
               <div class="col-md-4 col-sm-4 col-xs-4 footer_grid_left">
                  <div class="icon_grid_left">
                     <span class="fas fa-map-marker" aria-hidden="true"></span>
                  </div>

                  <?php

                  $contactos = new InicioC();
                  $contactos -> VerContactosC();

                  ?>
                 
               </div>
               <div class="clearfix"> </div>
            </div>
         </div>