#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
#include <SPI.h>
#include <MFRC522.h>
#include <Servo.h>
#include <LiquidCrystal_I2C.h>
#include <DHT.h>
#include <ArduinoJson.h>

// ================= PIN CONFIG =================

// RFID RC522
#define SS_PIN   D8
#define RST_PIN  -1
MFRC522 mfrc522(SS_PIN, RST_PIN);

// LCD
LiquidCrystal_I2C lcd(0x27, 16, 2);

// DHT22
#define DHTPIN   D4
#define DHTTYPE  DHT22
DHT dht(DHTPIN, DHTTYPE);

// Ultrasonic
#define TRIG_PIN 3
#define ECHO_PIN D3

// Servo
#define SERVO_PIN D0
Servo gateServo;

// ================= NETWORK =================
const char* ssid     = "SIB BLOK E3 NO 14";
const char* password = "3783140504Okay";

const char* apiRFID = "http://192.168.1.12/smart-parking/public/api/rfid/scan";
const char* apiSlot = "http://192.168.1.12/smart-parking/public/api/slot/status";
const char* apiDHT = "http://192.168.1.12/smart-parking/public/api/dht/update";

// ================= VARIABLE =================
bool slotOccupied = false;
unsigned long lastUltrasonicCheck = 0;

// ================= DHT VARIABLE =================
unsigned long lastDHTRead = 0;
float temperature = 0;
float humidity = 0;

// ================= SETUP =================
void setup() {
  Serial.begin(115200);
  Serial.println("\n=== SMART PARKING ESP8266 BOOT ===");

  SPI.begin();
  mfrc522.PCD_Init();
  Serial.println("[INIT] RFID Ready");

  dht.begin();
  Serial.println("[INIT] DHT22 Ready");

  lcd.init();
  lcd.backlight();
  Serial.println("[INIT] LCD Ready");

  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);

  gateServo.attach(SERVO_PIN);
  gateServo.write(0);
  Serial.println("[INIT] Servo Closed");

  connectWiFi();

  lcd.setCursor(0,0);
  lcd.print("Smart Parking");
  lcd.setCursor(0,1);
  lcd.print("Ready...");
}

// ================= LOOP =================
void loop() {
  readRFID();
  checkUltrasonic();
  readDHT22();
}

void readDHT22() {
  if (millis() - lastDHTRead < 5000) return;
  lastDHTRead = millis();

  float h = dht.readHumidity();
  float t = dht.readTemperature(); // Celsius

  if (isnan(h) || isnan(t)) {
    Serial.println("[DHT22] Failed to read sensor!");
    return;
  }

  humidity = h;
  temperature = t;

  Serial.print("[DHT22] Temperature: ");
  Serial.print(temperature);
  Serial.print(" °C | Humidity: ");
  Serial.print(humidity);
  Serial.println(" %");

  // === LCD DISPLAY ===
  lcd.clear();
  lcd.setCursor(0,0);
  lcd.print("Temp: ");
  lcd.print(temperature, 1);
  lcd.print((char)223);
  lcd.print("C");

  lcd.setCursor(0,1);
  lcd.print("Hum : ");
  lcd.print(humidity, 1);
  lcd.print(" %");

  // 🔄 KIRIM KE BACKEND
  sendDHT(temperature, humidity);
}

void sendDHT(float t, float h) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("[HTTP DHT] WiFi NOT connected");
    return;
  }

  HTTPClient http;
  WiFiClient client;

  http.begin(client, apiDHT);
  http.addHeader("Content-Type", "application/json");

  String payload = "{";
  payload += "\"temperature\":" + String(t, 1) + ",";
  payload += "\"humidity\":" + String(h, 1) + ",";
  payload += "\"apikey\":\"ESP8266_SECRET_KEY\"";
  payload += "}";

  Serial.print("[HTTP DHT] POST ");
  Serial.println(apiDHT);

  int code = http.POST(payload);
  Serial.print("[HTTP DHT] Response code: ");
  Serial.println(code);

  if (code == 200) {
    String response = http.getString();
    Serial.print("[HTTP DHT] Response: ");
    Serial.println(response);
  } else {
    Serial.println("[HTTP DHT] Server Error");
  }

  http.end();
}

// ================= RFID =================
void readRFID() {
  if (!mfrc522.PICC_IsNewCardPresent()) return;
  if (!mfrc522.PICC_ReadCardSerial()) return;

  String uid = "";
  for (byte i = 0; i < mfrc522.uid.size; i++) {
    if (mfrc522.uid.uidByte[i] < 0x10) uid += "0";
    uid += String(mfrc522.uid.uidByte[i], HEX);
  }
  uid.toUpperCase();

  Serial.println("\n[RFID] Card detected");
  Serial.print("[RFID] UID: ");
  Serial.println(uid);

  lcd.clear();
  lcd.setCursor(0,0);
  lcd.print("RFID Detected");
  lcd.setCursor(0,1);
  lcd.print(uid);

  sendRFID(uid);

  delay(2000);
  lcd.clear();
}

// ================= ULTRASONIC =================
void checkUltrasonic() {
  if (millis() - lastUltrasonicCheck < 2000) return;
  lastUltrasonicCheck = millis();

  long distance = readDistance();
  bool occupied = distance < 10;

  Serial.print("[ULTRASONIC] Distance: ");
  Serial.print(distance);
  Serial.println(" cm");

  if (occupied != slotOccupied) {
    slotOccupied = occupied;

    Serial.print("[SLOT] Status changed: ");
    Serial.println(slotOccupied ? "OCCUPIED" : "EMPTY");

    sendSlotStatus(slotOccupied);
  }
}

long readDistance() {
  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);
  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);

  long duration = pulseIn(ECHO_PIN, HIGH, 30000);
  long distance = duration * 0.034 / 2;

  return distance;
}

// ================= HTTP RFID =================
void sendRFID(String uid) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("[HTTP RFID] WiFi NOT connected");
    return;
  }

  HTTPClient http;
  WiFiClient client;

  http.begin(client, apiRFID);
  http.addHeader("Content-Type", "application/json");

  String payload = "{";
  payload += "\"uid\":\"" + uid + "\",";
  payload += "\"apikey\":\"ESP8266_SECRET_KEY\"";
  payload += "}";

  Serial.print("[HTTP RFID] POST ");
  Serial.println(apiRFID);
  Serial.print("[HTTP RFID] Payload: ");
  Serial.println(payload);

  int code = http.POST(payload);

  Serial.print("[HTTP RFID] Response code: ");
  Serial.println(code);

  if (code == 200) {
    String response = http.getString();

    Serial.print("[HTTP RFID] Raw Response: ");
    Serial.println(response);

    // ================= JSON PARSING =================
    StaticJsonDocument<256> doc;
    DeserializationError error = deserializeJson(doc, response);

    if (error) {
      Serial.print("[JSON] Parse failed: ");
      Serial.println(error.c_str());
      lcd.clear();
      lcd.print("JSON Error");
      http.end();
      return;
    }

    String status = doc["status"] | "";
    status.toUpperCase(); // <<< PENTING (ANTI INVALID)

    Serial.print("[JSON] Normalized Status: ");
    Serial.println(status);

    // ================= RESPONSE HANDLING =================
    if (status == "ALLOW_ENTRY") {
      Serial.println("[ACCESS] ENTRY GRANTED");
      lcd.clear();
      lcd.print("Access Granted");
      openGate();
    }
    else if (status == "ALLOW_EXIT") {
      Serial.println("[ACCESS] EXIT GRANTED");
      lcd.clear();
      lcd.print("Good Bye");
      openGate();
    }
    else if (status == "NEW_CARD") {
      Serial.println("[ACCESS] NEW CARD DETECTED");

      if (doc.containsKey("uid")) {
        Serial.print("[NEW CARD UID] ");
        Serial.println((const char*)doc["uid"]);
      }

      lcd.clear();
      lcd.print("New Card");
      lcd.setCursor(0,1);
      lcd.print("Register!");
    }
    else {
      Serial.print("[ACCESS] UNKNOWN STATUS: ");
      Serial.println(status);

      lcd.clear();
      lcd.print("Invalid Card");
    }
  } 
  else {
    Serial.println("[HTTP RFID] SERVER ERROR");
    lcd.clear();
    lcd.print("Server Error");
  }

  http.end();
}

// ================= HTTP SLOT =================
void sendSlotStatus(bool occupied) {
  if (WiFi.status() != WL_CONNECTED) return;

  HTTPClient http;
  WiFiClient client;

  http.begin(client, apiSlot);
  http.addHeader("Content-Type", "application/json");

  String payload = "{";
  payload += "\"slot_id\":1,";
  payload += "\"occupied\":" + String(occupied ? "true" : "false") + ",";
  payload += "\"apikey\":\"ESP8266_SECRET_KEY\"";
  payload += "}";

  Serial.print("[HTTP SLOT] Payload: ");
  Serial.println(payload);

  http.POST(payload);
  http.end();
}

// ================= SERVO =================
void openGate() {
  Serial.println("[SERVO] Gate OPEN");

  lcd.clear();
  lcd.print("Gate Open");

  gateServo.write(180);
  delay(3000);

  gateServo.write(0);
  Serial.println("[SERVO] Gate CLOSED");

  lcd.clear();
  lcd.print("Gate Closed");
}

// ================= WIFI =================
void connectWiFi() {
  Serial.print("[WIFI] Connecting to ");
  Serial.println(ssid);

  lcd.setCursor(0,1);
  lcd.print("Connecting...");

  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println("\n[WIFI] Connected");
  Serial.print("[WIFI] IP Address: ");
  Serial.println(WiFi.localIP());

  lcd.clear();
  lcd.print("WiFi Connected");
}
