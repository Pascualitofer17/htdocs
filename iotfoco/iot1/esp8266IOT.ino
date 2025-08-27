#include <ESP8266HTTPClient.h>
#include <ESP8266WiFi.h>

const char* ssid = "PASCUALITOFER";    
const char* password = "111111110";     

String LED_id = "1";                  
bool toggle_pressed = false;          
String data_to_send = "";             
unsigned int Actual_Millis, Previous_Millis; 
int refresh_time = 200;               

int button1 = 13;  // GPIO13
int LED = 12;      // GPIO12

ICACHE_RAM_ATTR void isr() {
  toggle_pressed = true;
}

void setup() {
  delay(10);
  Serial.begin(115200);
  
  pinMode(LED, OUTPUT);                
  pinMode(button1, INPUT_PULLUP);
  
  attachInterrupt(digitalPinToInterrupt(button1), isr, FALLING);

  WiFi.begin(ssid, password);          
  Serial.print("Conectando...");
  
  while (WiFi.status() != WL_CONNECTED) { 
    delay(500);
    Serial.print(".");
  }

  Serial.print("\nConectado, IP: ");
  Serial.println(WiFi.localIP());
  
  Actual_Millis = millis();             
  Previous_Millis = Actual_Millis;
}

void loop() {  
  Actual_Millis = millis();
  
  if(Actual_Millis - Previous_Millis > refresh_time){
    Previous_Millis = Actual_Millis;
    
    if(WiFi.status() == WL_CONNECTED){                   
      HTTPClient http;
      WiFiClient wifiClient;  // <- Nuevo objeto cliente WiFi
      
      if(toggle_pressed){                           
        data_to_send = "toggle_LED=" + LED_id;  
        toggle_pressed = false;                         
      }
      else{
        data_to_send = "check_LED_status=" + LED_id;    
      }
      
      // Línea corregida con nuevo formato:
      http.begin(wifiClient, "http://iotfoco1.pascualitofer.pro/esp32_update.php");
      
      http.addHeader("Content-Type", "application/x-www-form-urlencoded");         
      
      int response_code = http.POST(data_to_send);                               
      
      if(response_code > 0){
        Serial.print("Código HTTP: ");
        Serial.println(response_code);                     
  
        if(response_code == 200){                                                 
          String response_body = http.getString();                                
          Serial.print("Respuesta: ");
          Serial.println(response_body);

          digitalWrite(LED, response_body == "LED_is_on" ? HIGH : LOW);
        }
      }
      else{
       Serial.print("Error en POST: ");
       Serial.println(response_code);
      }
      
      http.end();                                                              
    }
    else{
      Serial.println("Error en WiFi");
    }
  }
}