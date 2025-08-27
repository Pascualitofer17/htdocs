#include <ESP8266HTTPClient.h>
#include <ESP8266WiFi.h>

// Configuración WiFi
const char* nombre_red = "PASCUALITOFER";
const char* contrasena_red = "00006666";

// Variables de control
String id_led_1 = "1", id_led_2 = "2", id_led_3 = "3", id_led_4 = "4";
bool boton1_presionado = false, boton2_presionado = false, 
     boton3_presionado = false, boton4_presionado = false;
String datos_a_enviar = "";

// Temporización
unsigned int tiempo_actual, tiempo_anterior;
int intervalo_actualizacion = 200;

// Configuración de pines
const int boton1 = D7;    // GPIO13 
const int led1 = D6;      // GPIO12 
const int boton2 = D1;    // GPIO5  
const int led2 = D2;      // GPIO4  
const int boton3 = D5;    // GPIO14
const int led3 = D8;      // GPIO15
const int boton4 = D3;    // GPIO0 
const int led4 = D4;      // GPIO2 

// Interrupciones
ICACHE_RAM_ATTR void interrupcion_boton1() { boton1_presionado = true; }
ICACHE_RAM_ATTR void interrupcion_boton2() { boton2_presionado = true; }
ICACHE_RAM_ATTR void interrupcion_boton3() { boton3_presionado = true; }
ICACHE_RAM_ATTR void interrupcion_boton4() { boton4_presionado = true; }

void setup() {
  Serial.begin(115200);
  
  // Configuración de pines
  pinMode(led1, OUTPUT); pinMode(led2, OUTPUT);
  pinMode(led3, OUTPUT); pinMode(led4, OUTPUT);
  pinMode(boton1, INPUT_PULLUP); pinMode(boton2, INPUT_PULLUP);
  pinMode(boton3, INPUT_PULLUP); pinMode(boton4, INPUT_PULLUP);
  
  // Configurar interrupciones
  attachInterrupt(digitalPinToInterrupt(boton1), interrupcion_boton1, FALLING);
  attachInterrupt(digitalPinToInterrupt(boton2), interrupcion_boton2, FALLING);
  attachInterrupt(digitalPinToInterrupt(boton3), interrupcion_boton3, FALLING);
  attachInterrupt(digitalPinToInterrupt(boton4), interrupcion_boton4, FALLING);

  // Conexión WiFi
  Serial.print("\nConectando a ");
  Serial.println(nombre_red);
  WiFi.begin(nombre_red, contrasena_red);
  
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  
  Serial.print("\nConectado! IP: ");
  Serial.println(WiFi.localIP());
  
  tiempo_actual = millis();
  tiempo_anterior = tiempo_actual;
}

void loop() {
  tiempo_actual = millis();
  
  if(tiempo_actual - tiempo_anterior > intervalo_actualizacion){
    tiempo_anterior = tiempo_actual;
    
    if(WiFi.status() == WL_CONNECTED){
      HTTPClient cliente_http;
      WiFiClient cliente_wifi;

      // Debug: Botones presionados
      if(boton1_presionado) Serial.println("[DEBUG] Boton 1 presionado");
      if(boton2_presionado) Serial.println("[DEBUG] Boton 2 presionado");
      if(boton3_presionado) Serial.println("[DEBUG] Boton 3 presionado");
      if(boton4_presionado) Serial.println("[DEBUG] Boton 4 presionado");
      
      // Determinar datos a enviar
      if(boton1_presionado){
        datos_a_enviar = "alternar_led=" + id_led_1;
        boton1_presionado = false;
      }
      else if(boton2_presionado){
        datos_a_enviar = "alternar_led=" + id_led_2;
        boton2_presionado = false;
      }
      else if(boton3_presionado){
        datos_a_enviar = "alternar_led=" + id_led_3;
        boton3_presionado = false;
      }
      else if(boton4_presionado){
        datos_a_enviar = "alternar_led=" + id_led_4;
        boton4_presionado = false;
      }
      else{
        datos_a_enviar = "consultar_estado_led=" + id_led_1 + "," 
                        + id_led_2 + "," + id_led_3 + "," + id_led_4;
      }
      
      // Debug: Mostrar petición
      Serial.print("[HTTP] Enviando: ");
      Serial.println(datos_a_enviar);
      
      cliente_http.begin(cliente_wifi, "http://iotpascual.webcindario.com/actualizacion_led.php");
      cliente_http.addHeader("Content-Type", "application/x-www-form-urlencoded");
      
      // Enviar petición
      int codigo_respuesta = cliente_http.POST(datos_a_enviar);
      Serial.print("[HTTP] Codigo respuesta: ");
      Serial.println(codigo_respuesta);
      
      if(codigo_respuesta == 200){
        String cuerpo_respuesta = cliente_http.getString();
        Serial.print("[HTTP] Respuesta: ");
        Serial.println(cuerpo_respuesta);  // Mensaje clave añadido
        
        // Procesar respuesta
        int separadores[3];
        separadores[0] = cuerpo_respuesta.indexOf(',');
        separadores[1] = cuerpo_respuesta.indexOf(',', separadores[0]+1);
        separadores[2] = cuerpo_respuesta.indexOf(',', separadores[1]+1);
        
        if(separadores[2] != -1){
          digitalWrite(led1, cuerpo_respuesta.substring(0, separadores[0]) == "led1_encendido" ? HIGH : LOW);
          digitalWrite(led2, cuerpo_respuesta.substring(separadores[0]+1, separadores[1]) == "led2_encendido" ? HIGH : LOW);
          digitalWrite(led3, cuerpo_respuesta.substring(separadores[1]+1, separadores[2]) == "led3_encendido" ? HIGH : LOW);
          digitalWrite(led4, cuerpo_respuesta.substring(separadores[2]+1) == "led4_encendido" ? HIGH : LOW);
        }
      }
      else{
        Serial.print("[ERROR] HTTP: ");
        Serial.println(cliente_http.errorToString(codigo_respuesta));
      }
      
      cliente_http.end();
      Serial.println("------------------------------------");
    }
    else{
      Serial.println("[ERROR] WiFi desconectado!");
    }
  }
}