#include <SPI.h>
#include <MFRC522.h>
//NodeMCU--------------------------
#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>

#define SS_PIN D8
#define RST_PIN D0
#define BUZZER_PIN D1

MFRC522 rfid(SS_PIN, RST_PIN); // Create MFRC522 instance
WiFiClient client;
HTTPClient http;

//************************************************************************
const char* ssid = "EdNet";  // Replace with your WiFi SSID
const char* password = "Huawei@123";  // Replace with your WiFi password
//************************************************************************

String URL = "http://192.168.1.102/petrol/spHundler.php?brilliant=cardTapped"; //computer IP or the server domain
String CardID = "";

void setup() {
  Serial.begin(115200);
  SPI.begin(); // Init SPI bus
  rfid.PCD_Init(); // Init MFRC522
  //---------------------------------------------

  WiFi.begin(ssid, password);

  while (WiFi.status() != WL_CONNECTED) {
    connectToWiFi();
  }

  pinMode(BUZZER_PIN, OUTPUT); // Set buzzer pin as output
  Serial.println("Tap an RFID/NFC tag on the reader");
}

void loop() {
  //check if there's a connection to Wi-Fi or not
  if(WiFi.status() != WL_CONNECTED){
    connectToWiFi();    //Retry to connect to Wi-Fi
  }
  // Look for new cards
  if (!rfid.PICC_IsNewCardPresent()) {
    return;
  }

  // Select one of the cards
  if (!rfid.PICC_ReadCardSerial()) {
    return;
  }

  // Print UID in Serial Monitor
  Serial.print("UID:");
  CardID = "";
  for (byte i = 0; i < rfid.uid.size; i++) {
    CardID += rfid.uid.uidByte[i] < 0x10 ? " 0" : "";
    CardID += rfid.uid.uidByte[i], HEX;
    Serial.print(rfid.uid.uidByte[i] < 0x10 ? " 0" : "");
    Serial.print(rfid.uid.uidByte[i], HEX);
  }
  Serial.println();

  // Sound the buzzer
  digitalWrite(BUZZER_PIN, HIGH);
  delay(300); // Buzzer on for 500ms
  digitalWrite(BUZZER_PIN, LOW);
  delay(50); // Buzzer on for 500ms
  digitalWrite(BUZZER_PIN, HIGH);
  delay(300); // Buzzer on for 500ms
  digitalWrite(BUZZER_PIN, LOW);

  http.begin(client, URL+"&cardId=" + String(CardID)); 
  int httpCode = http.GET();

  if (httpCode > 0) {
    String payload = http.getString();
    Serial.println(payload);
  } else {
    Serial.println("Error on HTTP request");
  }

  http.end();

  // Halt PICC
  rfid.PICC_HaltA();
  // Stop encryption on PCD
  rfid.PCD_StopCrypto1();
}

//********************connect to the WiFi******************
void connectToWiFi(){
    WiFi.mode(WIFI_OFF);        //Prevents reconnection issue (taking too long to connect)
    delay(1000);
    WiFi.mode(WIFI_STA);
    Serial.print("Connecting to ");
    Serial.println(ssid);
    WiFi.begin(ssid, password);
    
    while (WiFi.status() != WL_CONNECTED) {
      delay(500);
      Serial.print(".");
    }
    Serial.println("");
    Serial.println("Connected");
  
    Serial.print("IP address: ");
    Serial.println(WiFi.localIP());  //IP address assigned to your ESP
    
    delay(1000);
}
