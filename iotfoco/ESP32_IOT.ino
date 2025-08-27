#include <HTTPClient.h>
#include <WiFi.h>
#include <ArduinoJson.h>

// Configuración de WiFi
const char* ssid = "PASCUAL";
const char* password = "09090909";

// Configuración de pines para 4 focos
const int buttonPins[] = {13, 14, 27, 26};  // Pines para los 4 botones
const int ledPins[] = {12, 25, 33, 32};     // Pines para los 4 LEDs
bool togglePressed[] = {false, false, false, false};

// Configuración del servidor
const char* serverUrl = "http://iotfoco.pascualitofer.pro/esp32_update.php";
unsigned long previousMillis = 0;
const long interval = 200;  // Intervalo de actualización en ms

// Interrupt Service Routines para cada botón
void IRAM_ATTR isr0() { togglePressed[0] = true; }
void IRAM_ATTR isr1() { togglePressed[1] = true; }
void IRAM_ATTR isr2() { togglePressed[2] = true; }
void IRAM_ATTR isr3() { togglePressed[3] = true; }

void setup() {
  Serial.begin(115200);
  
  // Configurar pines
  for (int i = 0; i < 4; i++) {
    pinMode(ledPins[i], OUTPUT);
    pinMode(buttonPins[i], INPUT_PULLDOWN);
    digitalWrite(ledPins[i], LOW);  // Iniciar apagados
  }
  
  // Configurar interrupciones
  attachInterrupt(digitalPinToInterrupt(buttonPins[0]), isr0, RISING);
  attachInterrupt(digitalPinToInterrupt(buttonPins[1]), isr1, RISING);
  attachInterrupt(digitalPinToInterrupt(buttonPins[2]), isr2, RISING);
  attachInterrupt(digitalPinToInterrupt(buttonPins[3]), isr3, RISING);

  // Conectar a WiFi
  WiFi.begin(ssid, password);
  Serial.print("Conectando a WiFi...");
  
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  
  Serial.println("\nConectado! Dirección IP:");
  Serial.println(WiFi.localIP());
}

void loop() {
  unsigned long currentMillis = millis();
  
  if (currentMillis - previousMillis >= interval) {
    previousMillis = currentMillis;
    
    if (WiFi.status() == WL_CONNECTED) {
      // Verificar cada foco
      for (int i = 0; i < 4; i++) {
        String dataToSend;
        
        if (togglePressed[i]) {
          dataToSend = "toggle_LED=" + String(i+1);  // Los IDs son 1-4
          togglePressed[i] = false;
          Serial.println("Botón presionado para Foco " + String(i+1));
        } else {
          dataToSend = "check_LED_status=" + String(i+1);
        }
        
        HTTPClient http;
        http.begin(serverUrl);
        http.addHeader("Content-Type", "application/x-www-form-urlencoded");
        
        int httpCode = http.POST(dataToSend);
        
        if (httpCode > 0) {
          if (httpCode == HTTP_CODE_OK) {
            String payload = http.getString();
            Serial.println("Foco " + String(i+1) + ": " + payload);
            
            if (payload == "LED_is_off") {
              digitalWrite(ledPins[i], LOW);
            } else if (payload == "LED_is_on") {
              digitalWrite(ledPins[i], HIGH);
            }
          }
        } else {
          Serial.println("Error en petición HTTP para Foco " + String(i+1));
        }
        
        http.end();
      }
    } else {
      Serial.println("Error en conexión WiFi. Reconectando...");
      WiFi.reconnect();
    }
  }
}