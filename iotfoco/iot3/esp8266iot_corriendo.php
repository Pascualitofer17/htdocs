// Librerías necesarias para el funcionamiento
#include <HTTPClient.h>  // Permite hacer peticiones HTTP a servidores web               
#include <WiFi.h>       // Maneja la conexión WiFi del ESP32                     

// Credenciales de la red WiFi
const char* ssid = "PASCUALITOFER";    // Nombre de la red WiFi (SSID)            
const char* password = "00000007";     // Contraseña de la red WiFi           

// Variables para el control del LED
String LED_id = "1";                  // Identificador único para este LED (útil si hay múltiples dispositivos)                  
bool toggle_pressed = false;          // Bandera que indica si el botón fue presionado             
String data_to_send = "";             // Almacena los datos que se enviarán al servidor             
unsigned int Actual_Millis, Previous_Millis; // Variables para controlar el tiempo entre actualizaciones
int refresh_time = 200;               // Tiempo de refresco en milisegundos (200ms = 5 veces por segundo)               

// Configuración de pines físicos
int button1 = 13;                     // Pin GPIO13 conectado al botón                    
int LED = 12;                         // Pin GPIO12 conectado al LED                      

// Función de Interrupción (ISR) para el botón
// IRAM_ATTR asegura que el código se coloque en la RAM interna para rápido acceso
void IRAM_ATTR isr() {
  toggle_pressed = true; // Cuando se presiona el botón, activa esta bandera
}

// Configuración inicial del dispositivo
void setup() {
  delay(10); // Pequeña pausa para estabilización
  
  Serial.begin(115200); // Inicia comunicación serial a 115200 baudios                 
  
  // Configuración de pines
  pinMode(LED, OUTPUT); // Configura el pin del LED como salida                  
  pinMode(button1, INPUT_PULLDOWN); // Configura el pin del botón como entrada con resistencia PULLDOWN    
  
  // Configura interrupción para el botón:
  // - Se activa en el flanco de subida (RISING)
  // - Llama a la función isr() cuando ocurre
  attachInterrupt(button1, isr, RISING);  

  // Conexión a la red WiFi
  WiFi.begin(ssid, password); // Inicia la conexión con las credenciales             
  Serial.print("Conectando...");
  
  // Espera hasta que la conexión WiFi esté establecida
  while (WiFi.status() != WL_CONNECTED) { 
    delay(500); // Espera 500ms entre intentos
    Serial.print("."); // Muestra progreso en el monitor serial
  }

  // Una vez conectado, muestra la IP asignada
  Serial.print("Conectado, mi IP es: ");
  Serial.println(WiFi.localIP());
  
  // Inicializa variables de control de tiempo
  Actual_Millis = millis(); // Obtiene el tiempo actual desde que inició el programa               
  Previous_Millis = Actual_Millis; // Inicializa el tiempo anterior
}

// Bucle principal que se ejecuta continuamente
void loop() {  
  // Actualiza el tiempo actual
  Actual_Millis = millis();
  
  // Verifica si ha pasado el tiempo de refresco (200ms)
  if(Actual_Millis - Previous_Millis > refresh_time){
    Previous_Millis = Actual_Millis; // Actualiza el tiempo anterior
    
    // Verifica si hay conexión WiFi
    if(WiFi.status() == WL_CONNECTED){                   
      HTTPClient http; // Crea un objeto HTTPClient para manejar la conexión                                 
      
      // Decide qué datos enviar al servidor
      if(toggle_pressed){ // Si se presionó el botón                               
        data_to_send = "toggle_LED=" + LED_id; // Envía comando para cambiar estado del LED  
        toggle_pressed = false; // Reinicia la bandera                         
      }
      else{ // Si no se presionó el botón
        data_to_send = "check_LED_status=" + LED_id; // Solo verifica el estado actual    
      }
      
      // Configura la conexión HTTP
      http.begin("http://iotfoco1.pascualitofer.pro/esp32_update.php"); // URL del servidor   
      http.addHeader("Content-Type", "application/x-www-form-urlencoded"); // Tipo de contenido         
      
      // Envía los datos via POST y obtiene el código de respuesta
      int response_code = http.POST(data_to_send);                               
      
      // Procesa la respuesta del servidor
      if(response_code > 0){ // Si hubo respuesta
        Serial.println("HTTP code " + String(response_code)); // Muestra el código HTTP                     
  
        if(response_code == 200){ // Si la respuesta fue exitosa (200 OK)                                                 
          String response_body = http.getString(); // Obtiene el cuerpo de la respuesta                                
          Serial.print("Respuesta del servidor: ");                                         
          Serial.println(response_body);

          // Acciona el LED según la respuesta del servidor
          if(response_body == "LED_is_off"){
            digitalWrite(LED, LOW); // Apaga el LED
          }
          else if(response_body == "LED_is_on"){
            digitalWrite(LED, HIGH); // Enciende el LED
          }  
        }
      }
      else{ // Si hubo error en la conexión
       Serial.print("Error al enviar con el metodo POST: ");
       Serial.println(response_code); // Muestra el código de error
      }
      
      http.end(); // Cierra la conexión HTTP                                                               
    }
    else{ // Si no hay conexión WiFi
      Serial.println("Conexion de Wifi erronea"); // Muestra mensaje de error
    }
  }
}