# Sensorbox

## Kurzbeschreibung des Projekts

Die **Sensorbox** erfasst mit über einem Dutzend Sensoren laufend Daten aus ihrer Umgebung und stellt die jeweils aktuellsten Messwerte über eine zentrale [Daten-API](https://sensorbox.fiessling.ch/api/get.php?boxid=1&sensor=temperatur) im JSON-Format bereit.

![Sensorbox](gitimg/sensorbox.jpg)

Die Sensorbox entstand im Rahmen von Interaktive Medien (Studiengang Multimedia Production) an der Fachhochschule Graubünden (FHGR).

### Vorhandene Sensoren

Die Sensorbox misst folgende Umgebungs- und Bewegungsdaten:

* **CO₂-Sensor** – Kohlendioxidgehalt der Raumluft (Luftqualität)
* **Temperatursensor** – Umgebungstemperatur
* **Luftfeuchtigkeitssensor** – relative Luftfeuchtigkeit
* **Luftdrucksensor** – barometrischer Luftdruck
* **Helligkeitssensor** – Umgebungslicht / Beleuchtungsstärke
* **Lautstärkesensor** – Schallpegel über ein Mikrofon
* **Bewegungssensor** – erkennt Bewegungen im Umfeld
* **Distanzsensor** – misst Abstände zu Objekten
* **Magnetsensor** – erkennt Magnetfelder (z. B. Tür offen/geschlossen)
* **Alkoholsensor** – misst die Alkoholkonzentration in der Luft
* **Lagesensor** – misst Neigungswinkel in X- und Y-Richtung
* **Gewichtssensor** – integrierte Waage zum Messen von Gewichten
* **GPS-Empfänger** – Standort (Breitengrad, Längengrad, Höhe), Satellitenanzahl und GPS-Zeit


#### In action

![Erstiparty](gitimg/Erstiparty.jpg)
*Integration der Sensorbox in eine datenjournalistische Applikation durch Studierende im 3. Semester während der Erstiparty in Bern im Herbst 2026.*

---

## Inhaltsverzeichnis

> [!TIP]
> **Du möchtest die Sensorbox einfach nur nutzen und Daten abfragen?**  
> Dann reicht dir **Teil 1** – der technische Entwickler-Teil weiter unten ist standardmässig eingeklappt und für die reine Nutzung nicht nötig.

| Teil 1 – Für Anwender:innen *(Nutzung & API)* | Teil 2 – Für Entwickler:innen *(Nachbau & Technik)* |
|---|---|
| 1. [Bedienung & WLAN-Einrichtung](#bedienung--wlan-einrichtung)<br>2. [Sensorwerte per API abfragen](#sensorwerte-per-api-abfragen)<br>3. [Code-Beispiele (JavaScript & PHP)](#code-beispiele-javascript)<br>4. [Beispiel-Dateien & Sensor-Simulator](#beispiel-dateien--sensor-simulator)<br>5. [Funktionsweise im Überblick](#funktionsweise-im-überblick) | 👉 [**Zum Entwickler-Teil springen**](#-teil-2-für-entwicklerinnen-nachbau--technik)<br>*(Hardware, Pinbelegung, Arduino-Code, LittleFS, Kalibration, Systemarchitektur, PCB & 3D-Gehäuse)* |

---

# Teil 1: Für Anwender:innen (Nutzung & API)

## Bedienung & WLAN-Einrichtung

> **Stromversorgung:** Die Sensorbox wird über **USB-C (5 V, mind. 1 A)** betrieben – z. B. an einem Netzteil oder einer Powerbank. Durch die integrierte Heizung des Alkoholsensors (MQ-3) zieht die Box etwas mehr Strom als ein nackter Mikrocontroller.

### 1. Sensorbox mit dem WLAN verbinden

1. **Hotspot aktivieren:** Drücke den Taster **„Hotspot“** am Gehäuse (oder starte die Box an einem Ort ohne bekanntes WLAN). Die Sensorbox eröffnet nun ein eigenes, offenes WLAN-Netzwerk namens **`sensorbox<ID>`** (z. B. `sensorbox1` für die Box mit ID 1).
2. **Verbinden & Konfigurationsseite öffnen:** Verbinde dich mit Smartphone oder Laptop mit diesem WLAN. Beim Öffnen des Browsers (oder manuell über `http://192.168.4.1`) öffnet sich automatisch die Konfigurationsseite (**Captive Portal**).
3. **WLAN-Daten eingeben:** Wähle den passenden Reiter:
   * **Heimnetzwerk:** SSID und Passwort eingeben.
   * **Schulnetzwerk (WPA2-Enterprise / eduroam):** Netzwerkname, Benutzername (z. B. `fiessja@fhgr.ch`) und Passwort eingeben.
   * **Erweitert:** Hier lassen sich bei Bedarf Messintervall, Temperatur-Offset, Kalibrierwerte und Box-ID anpassen (leere Felder bleiben unverändert).
4. **Speichern & Neustart:** Nach dem Speichern startet die Sensorbox automatisch neu und verbindet sich mit dem hinterlegten WLAN.
5. **Status prüfen:** Wechselt die Status-LED von **Rot** auf **Grün**, steht die Internetverbindung und die Box sendet ihre Messwerte an die API. Bleibt sie rot, drücke den **Reset-Button** am Gehäuse für ca. 1 Sekunde oder prüfe die Zugangsdaten erneut über den Hotspot-Modus.

### 2. Display bedienen

Mit dem **Display-Button** am Gehäuse kannst du zwischen **7 Anzeigeseiten** auf dem OLED-Display wechseln:

* **Seite 1:** Box-ID und vollständige API-Basis-URL
* **Seiten 2–5:** Alle aktuellen Messwerte inkl. der zugehörigen `sensor`-Parameter
* **Seite 6:** Verbundenes WLAN und lokale IP-Adresse
* **Seite 7:** Gespeicherte Einstellungen (Box-ID, Messintervall, Temperatur-Offset, Kalibrierfaktoren)

---

## Sensorwerte per API abfragen

Da mehrere Sensorboxen gleichzeitig im Einsatz sind, setzt sich die Anfrage-URL immer aus der **Box-ID** und dem gewünschten **Sensor-Parameter** zusammen. Die Box-ID lässt sich direkt auf Seite 1 des Displays ablesen.

**Aufbau der URL:**
```text
https://sensorbox.fiessling.ch/api/get.php?boxid=<ID>&sensor=<SENSOR>
```

**Beispiel:**
```text
https://sensorbox.fiessling.ch/api/get.php?boxid=1&sensor=temperatur
```

Die beiden GET-Parameter müssen angepasst werden:
* `boxid` – Nummer der Sensorbox (ganze Zahl, z. B. `1`)
* `sensor` – gewünschter Messwert (siehe Tabelle unten)

### API-Antwortformat (JSON)

Jede gültige Anfrage liefert ein JSON-Objekt mit dem **aktuellsten gespeicherten Messwert** sowie Metadaten und Zeitstempel zurück:

```json
{
  "wert": 22.7,
  "einheit": "°C",
  "datentyp": "float",
  "sensor": "SCD41",
  "zeit": "2026-11-25 14:32:10"
}
```

### Alle gültigen Werte für `sensor`

| Parameter (`sensor`) | Beschreibung | Bauteil | `datentyp` | `einheit` | Beispiel `wert` |
|---|---|---|---|---|---|
| `co2` | CO₂-Konzentration | SCD41 | `int` | `ppm` | `500` |
| `temperatur` | Temperatur | SCD41 | `float` | `°C` | `22.7` |
| `luftfeuchtigkeit` | Relative Luftfeuchtigkeit | SCD41 | `float` | `%` | `48.3` |
| `luftdruck` | Barometrischer Luftdruck | BMP280 | `float` | `hPa` | `1013.25` |
| `distanz` | Abstand zum nächsten Objekt | VL53L0X | `int` | `mm` | `342` |
| `bewegung` | Bewegung erkannt (`0` / `1`) | SR602 | `int (0/1 ~ bool)` | – | `1` |
| `lautstaerke` | Schallpegel | INMP441 | `float` | `dB` | `58.4` |
| `magnet` | Magnetfeld erkannt (`0` / `1`) | GPS14-B (Reed) | `int (0/1 ~ bool)` | – | `0` |
| `helligkeit` | Beleuchtungsstärke | BH1750 | `float` | `lux` | `423.7` |
| `alkohol` | Alkoholkonzentration | MQ-3 | `float` | `mg/L` | `0.12` |
| `lage_x` | Neigungswinkel X (Pitch) | ICM-20948 | `float` | `°` | `1.2` |
| `lage_y` | Neigungswinkel Y (Roll) | ICM-20948 | `float` | `°` | `-0.5` |
| `gewicht` | Gewicht auf der Waage | HX711 + Wägezelle | `float` | `g` | `150.0` |
| `latitude` | GPS-Breitengrad | NEO-M8N | `float` | `°` | `46.8503` |
| `longitude` | GPS-Längengrad | NEO-M8N | `float` | `°` | `9.5310` |
| `altitude` | GPS-Höhe über Meer | NEO-M8N | `float` | `m` | `593.0` |
| `gps_time` | GPS-Zeitstempel (UTC) | NEO-M8N | `string` | `datum-uhrzeit` | `2026-08-22 15:53:34` |
| `gps_num_satellites` | Anzahl empfangener Satelliten | NEO-M8N | `int` | – | `8` |

### Sensorbox simulieren
---

## Code-Beispiele (JavaScript)

### Client-seitig im Browser mit JavaScript `fetch()`

Mit `fetch()` fragt der Browser die Daten-API direkt ab. Da `api/get.php` den Header `Access-Control-Allow-Origin: *` setzt, funktioniert der Zugriff auch von externen Websites (z. B. von eigenen Hostpoint-Projekten).

```javascript
const url = "https://sensorbox.fiessling.ch/api/get.php?boxid=1&sensor=temperatur";

async function loadSensorValue() {
  const response = await fetch(url);
  const data = await response.json(); // JSON-String in ein JS-Objekt umwandeln

  console.log(`${data.wert} ${data.einheit} (gemessen um ${data.zeit})`);
}

loadSensorValue();
```

### Server-seitig mit PHP `cURL`

Wenn du Werte automatisiert (z. B. per Cronjob) einsammeln und in deiner **eigenen Datenbank** über einen längeren Zeitraum speichern möchtest, empfiehlt sich der serverseitige Abruf mit PHP `cURL`:

```php
<?php
$url = "https://sensorbox.fiessling.ch/api/get.php?boxid=1&sensor=temperatur";

// 1. cURL-Session initialisieren und Optionen setzen
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Antwort als String zurückgeben
curl_setopt($ch, CURLOPT_TIMEOUT, 5);           // Timeout nach 5 Sekunden

// 2. Anfrage ausführen und Verbindung schliessen
$response = curl_exec($ch);
curl_close($ch);

// 3. JSON-String in ein assoziatives PHP-Array umwandeln
$data = json_decode($response, true);

if (isset($data['wert'])) {
    echo "Temperatur: " . $data['wert'] . " " . $data['einheit'];
    // Hier kann der Wert z. B. per PDO in eine eigene Datenbank geschrieben werden
}
```

---

## Beispiel-Dateien & Sensor-Simulator

### Live-Abfrage-Beispiel (`fetch()`)

Im Verzeichnis [test_sensorbox/fetch_sensordata](test_sensorbox/fetch_sensordata) findest du ein minimales Web-Beispiel, das den Abruf der [Daten-API](https://sensorbox.fiessling.ch/api/get.php?boxid=1&sensor=co2) demonstriert. Ausgangspunkt ist [index.html](test_sensorbox/fetch_sensordata/index.html) (mit [js/script.js](test_sensorbox/fetch_sensordata/js/script.js)).

In diesem Beispiel wird der zuletzt gemessene CO₂-Wert abgefragt: Liegt er unter dem Grenzwert, färbt sich der Hintergrund grün, ansonsten rot.

> **Hinweis:** Öffne `index.html` am besten über einen lokalen Webserver (z. B. VS-Code-Extension **Live Server**), da `<script type="module">` beim direkten Doppelklick (`file://`) aus Sicherheitsgründen vom Browser blockiert wird.

![Fetch-Demo](gitimg/fetch-demo.jpg)

### Sensorbox simulieren (ohne Hardware)

Wenn du gerade keine physische Sensorbox zur Hand hast, kannst du Messwerte über ein Web-Formular simulieren und direkt an `api/set.php` senden. Das Formular befindet sich unter [test_sensorbox/simulate_sensors/simulate_sensors.html](test_sensorbox/simulate_sensors/simulate_sensors.html).

![Sensor-Simulator](gitimg/simulate_sensors.jpg)

---

## Funktionsweise im Überblick

* Die Sensorbox liest alle angeschlossenen Sensoren in einem konfigurierbaren Intervall aus (Standard: **alle 15 Sekunden**) und sendet die Messwerte gesammelt als JSON per **HTTP POST** an den zentralen Server (`api/set.php`), der sie in einer MariaDB-Datenbank ablegt.
* Clients fragen über `api/get.php` jeweils **punktuell den aktuellsten Wert** eines bestimmten Sensors ab. Wer eigene Zeitreihen aufzeichnen möchte, kann die API periodisch abfragen und die Werte in einer eigenen Datenbank speichern.
* Findet die Sensorbox beim Start kein bekanntes WLAN (oder wird der Hotspot-Taster gedrückt), startet sie automatisch das **Captive Portal** (`sensorbox<ID>`) zur WLAN-Konfiguration. Das OLED-Display zeigt jederzeit Status, Messwerte und Einstellungen an.

---

<br>

> [!IMPORTANT]
> **🛑 Ende des Anwender-Teils – ab hier nur für Entwickler:innen & Nachbau**
>
> Wenn du die Sensorbox lediglich bedienst und Messwerte über die API abfragst, bist du hier fertig!  
> Der folgende Bereich ist für Personen gedacht, die die Box selbst nachbauen, flashen oder weiterentwickeln möchten.

<br>

---

# Teil 2: Für Entwickler:innen (Nachbau & Technik)

<details>
<summary><strong>📂 Technische Dokumentation & Nachbau-Anleitung aufklappen (Setup, Pinbelegung, ESP32-Code, Systemarchitektur, PCB & Gehäuse)</strong></summary>

<br>

**Inhalt von Teil 2:**
1. [Setup & Infrastruktur](#setup-nur-zum-nachbauen-der-sensorbox)
2. [Komponentenplan, Schaltplan & Pinbelegung](#komponentenplan-schaltplan--pinbelegung)
3. [Microcontroller-Software (`mc/`)](#microcontroller-software-mc)
4. [Captive Portal & LittleFS](#captive-portal--umgang-mit-littlefs-website-hochladen)
5. [Kalibration & Grundeinstellungen (Preferences)](#kalibration--grundeinstellungen-preferences)
6. [Erstinbetriebnahme](#schritt-für-schritt-erstinbetriebnahme)
7. [Datenkommunikation – Vom Sensor zur API](#datenkommunikation--vom-sensor-zur-api)
8. [Projektstruktur](#projektstruktur)
9. [PCB & Gehäuse](#pcb)
10. [Known Bugs & Hinweise](#known-bugs--hinweise)

---

## Setup (nur zum Nachbauen der Sensorbox)

### Was benötige ich an Infrastruktur?

* **Microcontroller:** Waveshare **ESP32-C6-N8** + USB-C-Datenkabel
* **Arduino IDE** (2.x) mit installiertem **ESP32 Arduino Core 3.3.x** (über den Boardverwalter)
  * *Hinweis bei Speicherwarnung beim Kompilieren:* **Tools → Partition Scheme → Huge APP (3MB No OTA/1MB SPIFFS)** auswählen.
* **LittleFS-Plugin:** [arduino-littlefs-upload](https://github.com/earlephilhower/arduino-littlefs-upload) zum Hochladen der Captive-Portal-Dateien
* **Elektronik:** Custom PCB (oder Breadboard + Jumperkabel), 2× 2.2-kΩ-Pull-Up-Widerstände für I2C, Spannungsteiler für MQ-3 (5.6 kΩ / 12 kΩ), zwei Taster, OLED-Display und die unten aufgeführten Sensoren
* **WLAN-Netzwerk** (Heimnetzwerk oder Hochschulnetzwerk / eduroam)
* **Webserver mit PHP & MariaDB** für das Hosting von [api/](api)

### Benötigte Arduino-Libraries

Über den **Library Manager** in der Arduino IDE installieren:

| Library | Zweck |
|---|---|
| `Arduino_JSON` (Arduino) | JSON-Payload erzeugen |
| `Adafruit SSD1306` (+ `Adafruit GFX`, + `Adafruit BusIO`) | OLED-Display (128×64) |
| `Sensirion I2C SCD4x` (+ `Sensirion Core`) | SCD41: CO₂, Temperatur, Luftfeuchtigkeit |
| `BH1750` (Christopher Laws) | Helligkeitssensor |
| `ICM20948_WE` (Wolfgang Ewald) | 9DOF-Lagesensor |
| `Adafruit HX711` (Adafruit) | Gewichtssensor / Wägezelle |
| `Adafruit BMP280 Library` (+ `Adafruit Unified Sensor`) | Luftdrucksensor |
| `VL53L0X` (Pololu) | Time-of-Flight-Distanzsensor |
| `TinyGPSPlus` (Mikal Hart) | NEO-M8N GPS-Modul |

`WiFi`, `WebServer`, `DNSServer`, `HTTPClient`, `Preferences`, `Wire`, `FS`, `LittleFS`, `HardwareSerial`, `driver/i2s.h` und `esp_eap_client.h` sind bereits im ESP32-Core enthalten.

---

## Komponentenplan, Schaltplan & Pinbelegung

### Sensoren, deren Werte abgefragt werden



|---|---|---|---|---|
| `/temperatur` | SCD41 | float | °C | 22.7 |
| `/luftfeuchtigkeit` | SCD41 | float | % | 48.3 |
| `/co2` | SCD41 | int | ppm | 500 |
| `/bewegung` | SR602 | boolean | bewegung | true |
| `/lautstaerke` | INMP441 | float | dB | 58.4 |
| `/magnet` | GPS14-B | boolean | magnet_erkannt | false |
| `/helligkeit` | BH1750 | float | lx | 423.7 |
| `/alkohol` | MQ-3 | float | mg/L | 0.12 |
| `/lage` | ICM-20948 | object<float,float,float> | ° | {x,y,z} |
| `/gewicht` | HX711 | float | kg | 2.37 |
| `/rauch` | MQ-2 | int | analog_value | 350 |
| `/luftdruck` | BMP280 | float | hPa | 1013.25 |
| `/hoehe` | BMP280 | float | m | 450.2 |
| `/distanz` | VL53L0X | int | mm | 342 |
| `/api` | – | – | – | Liste aller Endpunkte |

### Steckplan & Schaltplan

![Steckplan](mc/steckplan/Steckplan.png)

Die bearbeitbare Fritzing-Datei liegt unter [mc/steckplan/Steckplan.fzz](mc/steckplan/Steckplan.fzz).

![Schaltplan](gitimg/Schaltplan.png)

### Pinbelegung am ESP32-C6

| ESP32-C6 Pin | Bauteil / Funktion | Protokoll / Modus | Hinweise |
|---|---|---|---|
| **GPIO 2** | INMP441 Mikrofon (`SCK`) | I2S | Taktleitung (Bit Clock) |
| **GPIO 4** | SR602 PIR Bewegungssensor (`Data`) | Digital `INPUT` | 3.3 V Versorgung |
| **GPIO 5** | MQ-3 Alkoholsensor (`A0`) | Analog (ADC, 12-Bit) | **Zwingend Spannungsteiler** (5.6 kΩ / 12 kΩ), da Sensor mit 5 V arbeitet |
| **GPIO 6** | **I2C SDA** (gemeinsamer Bus) | I2C | Mit **2.2-kΩ-Pull-Up** an 3.3 V; siehe I2C-Geräte unten |
| **GPIO 7** | **I2C SCL** (gemeinsamer Bus) | I2C | Mit **2.2-kΩ-Pull-Up** an 3.3 V; siehe I2C-Geräte unten |
| **GPIO 10** | Display-Taster (`PIN_BUTTON_DISPLAY`) | Digital `INPUT_PULLDOWN` | Schaltet die 7 OLED-Seiten durch |
| **GPIO 11** | GPS14-B Magnetsensor (Reed) | Digital `INPUT_PULLDOWN` | `HIGH` = Magnet erkannt |
| **GPIO 13** | INMP441 Mikrofon (`SD`) | I2S | Datenleitung (`L/R` an GND) |
| **GPIO 18** | NEO-M8N GPS-Modul (`RX` am Modul) | UART1 (`TX` ESP) | 9600 Baud, 3.3 V |
| **GPIO 19** | NEO-M8N GPS-Modul (`TX` am Modul) | UART1 (`RX` ESP) | 9600 Baud, 3.3 V |
| **GPIO 20** | Hotspot-Taster (`PIN_BUTTON_PORTAL`) | Digital `INPUT_PULLDOWN` | Startet manuell das Captive Portal |
| **GPIO 21** | HX711 Wägesensor (`DT`) | Digital (2-Wire) | **Kein I2C!** |
| **GPIO 22** | HX711 Wägesensor (`SCK`) | Digital (2-Wire) | **Kein I2C!** |
| **GPIO 23** | INMP441 Mikrofon (`WS`) | I2S | Word Select |
| **`BUILTIN_LED`** | Onboard-RGB-LED | RGB-Status | Grün = WLAN verbunden, Rot = kein WLAN / AP-Modus |

**Geräte am gemeinsamen I2C-Bus (GPIO 6 = SDA, GPIO 7 = SCL):**

| Gerät | Funktion | I2C-Adresse |
|---|---|---|
| SSD1306 | OLED-Display (128×64) | `0x3C` |
| SCD41 | CO₂, Temperatur, Luftfeuchtigkeit | `0x62` |
| BH1750 | Helligkeit | `0x23` |
| ICM-20948 | Lage (9DOF) | `0x68` |
| BMP280 | Luftdruck | `0x76` |
| VL53L0X | Distanz (ToF) | `0x29` |

---

## Microcontroller-Software (`mc/`)

### Dateistruktur & Aufgaben

Die Hauptdatei ist [mc/mc.ino](mc/mc.ino). Um den Code übersichtlich und wartbar zu halten, ist die Logik für WLAN, Display und jeden einzelnen Sensor in eigene **`.h`-Header-Dateien** ausgelagert und wird in `mc.ino` per `#include` eingebunden. In der Arduino IDE erscheinen diese Header automatisch als eigene Tabs.

```text
mc/
├── mc.ino                             # Zentrale: Setup, Messintervall-Loop, JSON-Bau, HTTP POST an set.php
├── wlan.h                             # WLAN-Verbindung (Home & eduroam), Reconnect, Captive Portal & Hotspot-Taster
├── display.h                          # SSD1306 OLED-Ansteuerung, 7 Info-Seiten & Display-Taster
├── alkohol.h                          # MQ-3 Alkoholsensor (ADC + Spannungsteiler-Umrechnung)
├── bewegung.h                         # SR602 PIR Bewegungssensor
├── co2_temperatur_luftfeuchtigkeit.h  # SCD41 (CO₂, Temperatur inkl. Offset, Luftfeuchtigkeit)
├── distanz.h                          # VL53L0X Time-of-Flight Distanzsensor
├── gewicht.h                          # HX711 Waage (lädt Kalibrierfaktor aus Preferences, Auto-Tare)
├── gps.h                              # NEO-M8N GPS (UART1 + Fallback auf letzte Position in Preferences)
├── helligkeit.h                       # BH1750 Lichtsensor
├── lage.h                             # ICM-20948 9DOF Lagesensor (Pitch/Roll + autoOffsets)
├── lautstaerke.h                      # INMP441 I2S Mikrofon (RMS → dB + Offset aus Preferences)
├── luftdruck.h                        # BMP280 Luftdrucksensor
├── magnet.h                           # GPS14-B Reed-Magnetsensor
└── data/                              # Statische Dateien für das Captive Portal (Upload via LittleFS)
    ├── index.html                     # Konfigurationsformular (Heimnetzwerk, Schulnetzwerk, Erweitert)
    ├── css/style.css                  # Styling des Captive Portals
    └── js/script.js                   # Tab-Steuerung im Formular
```

### Zusammenspiel der Dateien in `mc/`

* **`mc.ino` (Zentrale):** Bindet alle `.h`-Dateien per `#include` ein, startet beim Booten Display, WLAN und sämtliche Sensoren (`setup()`) und steuert im `loop()` das Messintervall sowie den Versand des fertigen JSON-Pakets per HTTP POST an `api/set.php`.
* **Sensor-Header (`alkohol.h`, `bewegung.h`, …):** Jede Datei kapselt die Logik eines Sensors mit einer `setupXxx()`- und einer `getXxx()`-Funktion. `mc.ino` ruft diese nacheinander auf und trägt die Rückgabewerte in das gemeinsame JSON-Objekt ein.
* **`wlan.h` & `data/` (LittleFS):** `wlan.h` kümmert sich um WLAN-Verbindung, Reconnect und das Captive Portal. Im Hotspot-Modus liefert es über `handleFileRead()` (in `mc.ino`) die Web-Dateien aus `mc/data/` aus und speichert neue WLAN-Daten oder Einstellungen persistent.
* **`display.h`:** Zeigt Statusmeldungen an und greift auf die aktuellsten Messwerte (`latestData`) sowie Einstellungen aus `mc.ino` zu, um über den Display-Taster die 7 Seiten durchzuschalten.
* **Persistenter Speicher (`Preferences`):** `mc.ino`, `wlan.h`, `gewicht.h`, `lautstaerke.h` und `gps.h` teilen sich den Flash-Speicher des ESP32-C6 für dauerhafte Werte (WLAN-Credentials, Box-ID, Messintervall, Kalibrierfaktoren und letzte bekannte GPS-Position).

### Beispiel einer `.h`-Datei

Jedes Sensormodul folgt demselben Muster: eine `setupXxx()`-Funktion für die Initialisierung und eine `getXxx()`-Funktion zum Auslesen. Beispiel anhand von [mc/bewegung.h](mc/bewegung.h):

```cpp
#ifndef BEWEGUNG_H
#define BEWEGUNG_H

const int pirPin = 4;
int pir_state = 0;

// aufgerufen in mc.ino -> setup()
void setupBewegung() {
  pinMode(pirPin, INPUT);
  Serial.println("PIR SR602 initialisiert.");
}

// aufgerufen in mc.ino -> loop()
int getBewegung() {
  pir_state = digitalRead(pirPin);
  return pir_state;
}

#endif
```

In [mc/mc.ino](mc/mc.ino) wird die Datei einfach eingebunden und aufgerufen:

```cpp
#include "bewegung.h"                  // Header einbinden

// in setup():
setupBewegung();                       // in bewegung.h

// in loop():
int bewegung = getBewegung();          // in bewegung.h
dataObject["bewegung"] = bewegung;
```

### Weg der Daten auf dem Microcontroller

```mermaid
flowchart TD
    A["loop() in mc.ino"] --> B["WLAN-Status prüfen &<br/>Hotspot-/Display-Button abfragen"]
    B --> C{"Messintervall abgelaufen?<br/>(Standard: 15 s)"}
    C -- Nein --> A
    C -- Ja --> D["Alle Sensor-Module auslesen<br/>getAlkohol(), getBewegung(), getCo2...() usw."]
    D --> E["Messwerte + boxid in<br/>JSONVar dataObject sammeln"]
    E --> F["OLED-Display aktualisieren<br/>renderCurrentPage() in display.h"]
    F --> G["JSON.stringify(dataObject)"]
    G --> H{"WLAN verbunden?"}
    H -- Ja --> I["HTTP POST (application/json)<br/>an https://sensorbox.fiessling.ch/api/set.php"]
    H -- Nein --> J["Ausgabe auf Serial Monitor:<br/>WiFi Disconnected"]
    I --> A
    J --> A
```

---

## Captive Portal – Umgang mit LittleFS (Website hochladen)

Wird der Taster **„Hotspot“** (GPIO 20) gedrückt oder beim Start kein bekanntes WLAN gefunden, wechselt der ESP32-C6 in den Access-Point-Modus (`sensorbox<ID>`) und betreibt einen lokalen Webserver inkl. DNS-Umleitung (Captive Portal).

Da es unübersichtlich wäre, HTML, CSS und JavaScript direkt als lange Strings in den C++-Code zu schreiben, nutzt die Sensorbox **LittleFS** (ein leichtgewichtiges Dateisystem im Flash-Speicher des ESP32). Die Website-Dateien werden dadurch sauber getrennt vom Programmcode verwaltet und als eigenes Dateisystem-Image hochgeladen:

1. Plugin **[arduino-littlefs-upload](https://github.com/earlephilhower/arduino-littlefs-upload)** in der Arduino IDE installieren ([Video-Tutorial](https://youtu.be/Qw5mQus-WwA)).
2. Die Web-Dateien liegen im Ordner [mc/data/](mc/data) (`index.html`, `css/style.css`, `js/script.js`).
3. In der Arduino IDE [mc/mc.ino](mc/mc.ino) öffnen, dann **CMD + SHIFT + P** (Windows: `Ctrl + Shift + P`) drücken und **„Upload LittleFS to Pico/ESP8266/ESP32“** ausführen.
4. Der komplette Inhalt von `mc/data/` wird auf den Flash-Speicher des ESP32 gespiegelt. Alte Dateien werden dabei automatisch ersetzt.

---

## Kalibration & Grundeinstellungen (Preferences)

Einige Einstellungen und Kalibrierwerte müssen **einmalig** ermittelt und dauerhaft auf dem ESP32-C6 abgelegt werden. Dafür nutzt die Sensorbox die ESP32-Bibliothek **`Preferences`** (NVS-Flash-Speicher, Namespace **`sensorbox`**), sodass alle Werte auch ohne Strom erhalten bleiben.

> **Tipp:** Alle gespeicherten Werte (`boxid`, `intervall_s`, `temp_offset`, `waage_cal`, `dboffset`) lassen sich später jederzeit auch ohne Neuflashen über das Captive Portal im Reiter **„Erweitert“** anpassen.

### 1. Box-ID, Messintervall & Temperatur-Offset setzen
Sketch: [mc/calibration/box_id_speichern/box_id_speichern.ino](mc/calibration/box_id_speichern/box_id_speichern.ino)
1. Im Sketch `boxid` (1–15), `intervall_s` (z. B. `15`) und `temp_offset` (Kompensation für Eigenerwärmung im Gehäuse, z. B. `-5.0`) anpassen.
2. Sketch einmal flashen → Werte werden unter `sensorbox` (`boxid`, `intervall_s`, `temp_offset`) gespeichert.

### 2. Gewichtssensor kalibrieren (HX711)
Sketches in [mc/calibration/gewicht/](mc/calibration/gewicht)
1. [01_calib.ino](mc/calibration/gewicht/01_calib/01_calib.ino) öffnen und `refWeight` auf das Gewicht deines bekannten Referenzobjekts in Gramm setzen (Standard: `81.0`).
2. Flashen und Serial Monitor (`115200` Baud) öffnen.
3. Waage zunächst **leer** lassen → automatischer Nullpunkt (Tare).
4. Sobald die Aufforderung erscheint, das Referenzgewicht innerhalb von 10 Sekunden auflegen.
5. Der berechnete Faktor wird dauerhaft unter `sensorbox / waage_cal` gespeichert.
6. *(Optional)* Mit [02_wiegen.ino](mc/calibration/gewicht/02_wiegen/02_wiegen.ino) das Ergebnis prüfen.

### 3. Lautstärkesensor kalibrieren (INMP441)
Sketches in [mc/calibration/lautstaerke/](mc/calibration/lautstaerke)
1. [01_lautstaerke_testen_calib.ino](mc/calibration/lautstaerke/01_lautstaerke_testen_calib/01_lautstaerke_testen_calib.ino) flashen und die dB-Ausgabe im Serial Monitor mit einer Smartphone-Schallpegel-App (z. B. *Dezibel X*) vergleichen, bis `mic_db_offset` stimmt.
2. Den ermittelten Offset in [02_calibfaktor_speichern.ino](mc/calibration/lautstaerke/02_calibfaktor_speichern/02_calibfaktor_speichern.ino) (`cal_mic_db_offset`) eintragen und einmal flashen → wird unter `sensorbox / dboffset` gespeichert.
3. *(Optional)* Mit [03_lautstaerke_messen.ino](mc/calibration/lautstaerke/03_lautstaerke_messen/03_lautstaerke_messen.ino) die gespeicherte Kalibrierung prüfen.

---

## Schritt-für-Schritt: Erstinbetriebnahme

1. Repository klonen, ESP32-Core & benötigte Libraries installieren (siehe Tabelle oben), Partition Scheme bei Bedarf auf **Huge APP** stellen.
2. Grundeinstellungen & Kalibrierungen aus [mc/calibration/](mc/calibration) einmalig flashen (`box_id_speichern`, `gewicht/01_calib`, `lautstaerke/01` + `02`).
3. [mc/data/](mc/data) über **„Upload LittleFS to Pico/ESP8266/ESP32“** auf den ESP32-C6 hochladen.
4. Hauptprogramm [mc/mc.ino](mc/mc.ino) kompilieren und flashen.
5. **Erststart ohne WLAN-Daten:** Der ESP startet den offenen Access Point **`sensorbox<ID>`**. Verbinden → Captive Portal öffnet sich → Heim- oder Schulnetzwerk eintragen und speichern.
6. Nach dem Neustart verbindet sich die Sensorbox automatisch, die LED leuchtet **grün** und das Display zeigt Status und Sensorwerte an.
7. API im Browser testen: `https://sensorbox.fiessling.ch/api/get.php?boxid=<ID>&sensor=temperatur`.
8. Um später das WLAN zu wechseln: **Hotspot-Taster (GPIO 20)** drücken.

---

## Datenkommunikation – Vom Sensor zur API

### Systemarchitektur

![Systemarchitektur](gitimg/systemarchitektur.svg)

### Ablauf Schritt für Schritt

1. **Messen & Senden (`mc/mc.ino`):** Der ESP32-C6 fragt im eingestellten Intervall alle Sensor-Header ab, verpackt sämtliche Messwerte zusammen mit seiner `boxid` in einen JSON-String und sendet ihn per **HTTP POST** an `https://sensorbox.fiessling.ch/api/set.php`.
2. **Validieren & Speichern (`api/set.php`):** Das PHP-Skript nimmt das JSON entgegen, prüft die `boxid` (1–15), bereinigt alle Datentypen und schreibt eine neue Zeile mit aktuellem Zeitstempel (`zeit`) per Prepared Statement in die Datenbanktabelle `sensordata`.
3. **Datenbank (`MariaDB` / `api/db.sql`):** Speichert alle eingehenden Messpakete aller Sensorboxen zentral in der Tabelle `sensordata`.
4. **Abfragen (`api/get.php`):** Sobald eine Web-App oder ein Server-Skript einen bestimmten Wert anfordert (`?boxid=1&sensor=co2`), prüft `api/get.php` die Parameter gegen eine Allowlist, holt mit `ORDER BY id DESC LIMIT 1` den **neuesten Eintrag** aus MariaDB, reichert ihn mit Einheit, Datentyp und Sensorname an und sendet ein sauberes JSON mit CORS-Header zurück.
5. **Darstellen (`script.js` & `index.html`):** Dein eigener JavaScript-Code ruft `api/get.php` per `fetch()` auf, liest `data.wert`, `data.einheit` und `data.zeit` aus und aktualisiert die Darstellung in `index.html`.

### Beteiligte Dateien im Überblick

| Datei | Seite | Aufgabe |
|---|---|---|
| [mc/mc.ino](mc/mc.ino) | Client (ESP32-C6) | Liest Sensoren aus, erstellt das JSON-Paket und sendet es zyklisch per HTTP POST an den Server. |
| [api/set.php](api/set.php) | Server | Nimmt POST-Requests der Sensorbox (oder des Simulators) entgegen und speichert die Messwerte in MariaDB. |
| [api/config.example.php](api/config.example.php) | Server | Vorlage für `api/config.php` (PDO-Datenbankverbindung zur MariaDB; `config.php` selbst liegt in `.gitignore`). |
| [api/db.sql](api/db.sql) | Server (Schema) | SQL-Definition (`CREATE TABLE sensordata`) für die Datenbanktabelle. |
| [api/get.php](api/get.php) | Server | Öffentliche REST-API: liefert den jeweils neuesten Wert eines Sensors für eine `boxid` als JSON inkl. CORS-Header. |
| [test_sensorbox/fetch_sensordata/js/script.js](test_sensorbox/fetch_sensordata/js/script.js) | Client (Browser) | Beispiel-JavaScript, das die API via `fetch()` abfragt und die Seite dynamisch anpasst. |
| [test_sensorbox/fetch_sensordata/index.html](test_sensorbox/fetch_sensordata/index.html) | Client (Browser) | Beispiel-HTML-Seite zur Anzeige der geladenen Sensordaten. |

### Besondere technische Entscheidungen

* **Push-Architektur statt lokalem ESP-Webserver:** Die Sensorbox sendet ihre Daten aktiv an einen zentralen Server (`api/set.php`). Dadurch funktioniert sie auch in geschützten Netzen wie **eduroam**, und Studierende können die Daten weltweit von ihren eigenen Websites abrufen – unabhängig davon, in welchem WLAN die Box steht.
* **Gebündelter CO₂-/Klima-Sensor (SCD41):** [co2_temperatur_luftfeuchtigkeit.h](mc/co2_temperatur_luftfeuchtigkeit.h) liest alle drei Werte gemeinsam aus und berücksichtigt ein konfigurierbares `temp_offset` gegen die Eigenerwärmung im Gehäuse.
* **GPS-Fallback über Preferences:** Hat das NEO-M8N-Modul in Innenräumen keinen Satellitenempfang, liefert [gps.h](mc/gps.h) automatisch die zuletzt gespeicherte gültige Position aus dem Flash (Namespace `gps`).
* **Persistente Konfiguration:** WLAN-Daten (`wifi`), Box-Einstellungen & Kalibrierwerte (`sensorbox`) sowie die letzte GPS-Position (`gps`) bleiben auch nach Stromausfällen erhalten.
* **Externe I2C-Pull-Ups (2.2 kΩ):** Da 6 Geräte parallel am I2C-Bus hängen, stabilisieren externe Pull-Up-Widerstände an SDA/SCL die Signalflanken zuverlässig.

---

## Projektstruktur

```text
apibox/
├── README.md                                  # Projektdokumentation (diese Datei)
├── api/                                       # Server-seitige REST-API (PHP + SQL)
│   ├── config.example.php                     # Vorlage für Datenbankverbindung (als `config.php` kopieren)
│   ├── db.sql                                 # SQL-Schema für Tabelle `sensordata`
│   ├── set.php                                # Empfängt Sensordaten per HTTP POST
│   └── get.php                                # Liefert aktuellen Sensorwert per HTTP GET (JSON)
├── gitimg/                                    # Bilder und Schaltplan für die Dokumentation
├── mc/                                        # Microcontroller-Projekt (Arduino IDE)
│   ├── mc.ino                                 # Hauptprogramm (Setup, Loop, HTTP POST)
│   ├── wlan.h                                 # WLAN (Home & eduroam) + Captive Portal
│   ├── display.h                              # OLED-Display (7 Seiten + Button)
│   ├── alkohol.h                              # MQ-3 Alkoholsensor
│   ├── bewegung.h                             # SR602 PIR Bewegungssensor
│   ├── co2_temperatur_luftfeuchtigkeit.h      # SCD41 CO₂ / Temperatur / Luftfeuchtigkeit
│   ├── distanz.h                              # VL53L0X Distanzsensor
│   ├── gewicht.h                              # HX711 Waage
│   ├── gps.h                                  # NEO-M8N GPS-Modul
│   ├── helligkeit.h                           # BH1750 Lichtsensor
│   ├── lage.h                                 # ICM-20948 9DOF Lagesensor
│   ├── lautstaerke.h                          # INMP441 I2S Mikrofon
│   ├── luftdruck.h                            # BMP280 Luftdrucksensor
│   ├── magnet.h                               # GPS14-B Magnetsensor
│   ├── data/                                  # Captive-Portal-Website (Upload via LittleFS)
│   │   ├── index.html
│   │   ├── css/style.css
│   │   └── js/script.js
│   ├── calibration/                           # Einmalige Kalibrations- & Setup-Sketches
│   │   ├── box_id_speichern/                  # Box-ID, Messintervall & Temperatur-Offset
│   │   ├── gewicht/                           # HX711 Kalibrierung & Test
│   │   └── lautstaerke/                       # INMP441 dB-Offset-Kalibrierung & Test
│   ├── sensor_test_files/                     # Isolierte Test-Sketches & Einzel-Steckpläne je Sensor
│   ├── steckplan/                             # Fritzing-Steckplan (Steckplan.fzz & .png)
│   ├── PCB/                                   # Platinen-Dateien (EasyEDA, Gerber, STEP, DXF)
│   └── gehaeuse/                              # 3D-Gehäuse (Fusion360 .f3d & 3D-Druck .stl)
└── test_sensorbox/                            # Web-Beispiele für Studierende
    ├── fetch_sensordata/                      # Beispiel: Daten per fetch() abrufen
    └── simulate_sensors/                      # Web-Formular zum Simulieren einer Sensorbox
```

---

## PCB

Für die Elektronik wurde ein eigenes Printed Circuit Board (PCB) angefertigt. Alle Fertigungs- und Projektdateien (EasyEDA, Gerber, STEP, DXF) befinden sich in [mc/PCB](mc/PCB). Das Platinenlayout ist in **EasyEDA** entstanden; die Platinen wurden bei **JLCPCB** gefertigt.

![PCB](gitimg/pcb.jpg)

## Gehäuse

Das Gehäuse schützt und verbirgt nicht nur die Elektronik, sondern ermöglicht für bestimmte Sensoren (z. B. die Wägezelle des Gewichtssensors) überhaupt erst die korrekte mechanische Funktion. Das Gehäuse wurde in **Fusion 360** konstruiert; die CAD- und 3D-Druckdateien (`.f3d` und `.stl`) liegen in [mc/gehaeuse](mc/gehaeuse).

![Gehäuse in Fusion 360](gitimg/fusion360.jpg)
![PCB und Gehäuse](gitimg/pcb+fusion360.jpg)

---

## Known Bugs & Hinweise

* **MQ-3-Aufwärmzeit & Spannungsteiler:** Der MQ-3 benötigt 1–5 Minuten Vorheizzeit (fabrikneu 24 h Burn-in) für stabile Werte; direkt nach dem Einschalten sind die Messwerte erhöht. Da der Sensor mit 5 V betrieben wird, muss am analogen Ausgang zwingend ein Spannungsteiler vor GPIO 5 sitzen.
* **Alkohol in mg/L (MQ-3):** Die Umrechnung in `mg/L` ist eine grobe Näherung aus dem Rohwiderstand und ohne Referenzgas-Kalibrierung nicht messtechnisch eichfähig.
* **SCD41-Eigenerwärmung & Messintervall:** Der Sensor misst intern ca. alle 5 Sekunden. Durch Abwärme der Elektronik (u. a. MQ-3-Heizung) im geschlossenen Gehäuse kann die Temperatur leicht zu hoch sein – dies lässt sich über `temp_offset` im Captive Portal kompensieren.
* **ICM-20948 beim Start:** `autoOffsets()` läuft während des Bootens. Die Sensorbox beim Einschalten **flach und ruhig** stehen lassen, sonst sind die Neigungswinkel verschoben.
* **HX711-Waage beim Start:** Die Waage tariert sich beim Einschalten automatisch auf Null – während des Startvorgangs **nichts auf die Waage legen**.
* **GPS in Innenräumen:** Die quadratische Keramikantenne muss mit dem Punkt nach oben zeigen. In Gebäuden ist oft kein Satellitenempfang möglich; die Box sendet dann die zuletzt gespeicherte Position aus dem Flash.
* **Box-ID-Limit:** [api/set.php](api/set.php) erlaubt aktuell Box-IDs von `1` bis `15`. Bei mehr Geräten muss die Prüfung dort angepasst werden.

</details>
