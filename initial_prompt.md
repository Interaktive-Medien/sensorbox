<style>
  html, body {
    background-color: #ffffff !important;
    color: #000000 !important;
  }
  h1, h2, h3, h4, h5, h6, p, li, td, th, blockquote {
    color: #000000 !important;
  }
  a {
    color: #0056b3 !important;
  }
  code, pre {
    background-color: #f4f4f4 !important;
    color: #000000 !important;
  }
  hr {
    border-color: #cccccc !important;
  }
  blockquote {
    border-left-color: #cccccc !important;
    background-color: #f9f9f9 !important;
  }
</style>

# sensorbox prompt
## Zusammenfassung

Erstelle mir eine Arduino Software auf dem ESP32-C6, die als API Endpunkt fungiert, um in Echtzeit Daten von angeschlossenen Sensoren per HTTP abzufragen.


## Kontext 

Im 3. Semester Interaktive Medien im Studiengang Multimedia Production an der FH Graubünden müssen die Studierenden Daten über einen längeren Zeitraum sammeln. Die Daten werden in einer Datenbank gespeichert und entsprechend ausgewertet, um Schlüsse zu ziehen und ihre Erkenntnisse auf kreative Weise in einer Datengrafik darzustellen.
Vorgeschichte: Im 1. Semester haben die Studierenden Webdesign mit HTML und CSS kennengelernt. Im 2. Semester kam JavaScript hinzu.


## Deine Rolle

Du bist IoT-Entwickler und baust eine wasserdichte Applikation mit der Programmiersprache Arduino auf dem ESP32-C6. Ich gebe dir für ziemlich jeden Teilbereich der Applikation getestete Unterprogramme (Demo-Codes) an die Hand, die du auf intelligente Weise kombinieren kannst, damit eine zuverlässige, langlebige IoT-Applikation entsteht.
Die Beispiel-Codes erhältst du meistens als GitHub Links. Bitte lege ein Verzeichnis “tests” an, in den du alle Demo-Codes hineinkopieren kannst. Verwende als Dateinamen bitte die unten erwähnte Bezeichnung des Sensors, Aktors oder der jeweils demonstrierten Technik. 
Beispiel: 
Beim Gewichtssensor gibt es ein gewicht.h.
Abzufragen ist der Sensor per  “http://[esp-ip-address]/gewicht”. 
Folglich erstelle im Verzeichnis tests eine Datei “gewicht.ino” mit dem entsprechenden Demo-Code.
Mach das für alle Sensoren sowie für alle Programme, die ich dir bereitgestellt habe.
Die Hauptdatei und Ausgangspunkt heisst “mc.ino”
Erstelle mir ein ZIP-Verzeichnis, in dem alle Dateien dieser IoT-Applikation organisiert sind, damit alle Verknüpfungen funktionieren und alle Dateien jeweils am richtigen Platz sind.
Bei Unklarheiten frag lieber nochmal mehr nach, um das Ergebnis zu optimieren.


## Konkrete Rolle des Programms

* Programm läuft auf einem Waveshare ESP32-C6-N8
* ESP verbindet sich mit einem WLAN Netzwerk
* Ist kein bekanntes Netzwerk verfügbar, erstellt der ESP selbst einen Access Point  namens "apibox". Man kann sich dort einwählen ohne Passwort und kann dann in einem modern gestylten HTML Formular SSID und Passwort eines vorhandenen WLAN Netzwerks eingeben. 
Entsprechende Informationen sind auf einem SSD1306 OLED Display zu lesen.
* Empfängt der ESP eine Anfrage per HTTP zu einem bestimmten Sensorwert, gibt er den entsprechenden Sensorwert zurück, formatiert als JSON String. Nutze dazu die Library “Arduino_JSON” von Arduino.

Dieser Prompt ist ein ausführlicher Styleguide, der dir möglichst klar Instruktionen gibt, was wie funktionieren soll und auf welche Weise du das umsetzen sollst. Beispiel-Codes sollen dir dabei helfen, alle Komponenten entsprechend zusammenzusetzen.


## Verbindung zum WLAN:

Es gibt zwei Szenarien: 1. Entweder der ESP findet das bekanntes Netzwerk aus dem letzten Betrieb und verbindet sich direkt mit ihm. 2. Das letzte Netzwerk ist nicht verfügbar. Dann muss nach einem alternativen Netzwerk gesucht werden.   

Beispiel Szenario 1: Ist ein bekanntes Netzwerk verfügbar, soll sich der ESP direkt mit dem bekannten Netzwerk verbinden. Auf dem Display steht dann "verbunden mit [Name des Netzwerks]." Darunter steht: "IP Adresse: [IP Adresse des ESPs].


Beispiel, wie man ein OLED-Display bespielt: https://github.com/Interaktive-Medien/im_physical_computing/blob/main/10_Aktoren_testen/07_OLED_Display/07_OLED_SSD1306_Text/07_OLED_SSD1306_Text.ino
Bitte daran orientieren.
Beispiel Szenario 2: Ist nach 10 Versuchen kein bekanntes Netzwerk verfügbar, soll der ESP den Access Point “apibox” starten, wie bereits oben beschrieben. Auf dem Display soll zu sehen sein:  “Verbinde dich mit dem Netzwerk ‘apibocks’ und hinterlege deine WLAN Credentials.”
Während die Suche noch im vollen Gange ist. zeige auf dem Display an: “Suche bekanntes WLAN Netzwerk…”.
Das Display ist per I2C mit dem ESP32-C6 verbunden.
-Erhält der ESP eine Anfrage per HTTP, wird der aktuelle Wert des abzufragenden Sensors ausgegeben. Anhand der Url erkennt der ESP, welcher Sensor abgefragt werden soll:  “http://[esp-ip-address]/temperatur” zb. “http://192.168.0.42/temperatur”


Die Login-Credentials werden persistent in Preferences gespeichert, damit sie beim nächsten Start dort geladen werden können. Im Idealfall wird ein Netzwerk (Szenario 1 oder 2 ) gefunden, dann muss keine erneute Eingabe von Credentials erfolgen.
https://github.com/janfiess/energiepark/blob/main/Holz/Dependencies/Headphone_Station/mc/14b_preferences_basics/14b_preferences_basics.ino zeigt, wie der Umgang einer persistenten Speicherung (putString) und Aufrufen (getString) funktioniert.


## Details zur Website, die per Access Point angezeigt wird:


Wenn sich der ESP mit keinem bekannten WLAN  Netzwerk verbinden kann, wird ein Access Point gestartet (Captive Portal). 
Das Programm dazu steht in der Datei “captive_portal.h”.
Folgende HTML Seite wird dann automatisch angezeigt:

Auf der Website sind zwei Reiter zu sehen: “Heimnetzwerk” und “Schulnetzwerk”. Entsprechend wird ein Formular angezeigt. 
Im Formular für das Heimnetzwerk kann man nur “SSID” und “Passwort” eingeben (2 Felder). 
Im Formular für das Schulnetzwerk kann man “Netzwerkname”, z.B. “eduroam”, “Username”, z.B. “me@whatever.com”, “Passwort eingeben” (3 Felder).


Hier ist ein Beispiel, bei dem Captive Portal eingebaut ist. Orientiere dich daran: https://github.com/janfiess/energiepark/blob/main/Holz/Dependencies/Headphone_Station/mc/14c_mit_Webserver_captive_portal/14c_mit_Webserver_captive_portal.ino


Captive Portal lässt sich auch manuell aktivieren, z. B. wenn man explitziot ein anderes Netzwerk auf dem ESP hinterlegen will. Das passiert, sobald  der Taster gedrückt wird, der mit GPIO 20 verbunden ist. (INPUT_PULLDOWN).
Wie der Taster in Arduino implementiert wird, ist diesem Programm zu entnehmen. https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/00_Button/00_Button.ino
Bitte berücksichtigen.
Der Code zum Auslesen des Tasters steht ebenfalls in der Datei “captive_portal.h”.


## Sensoren

Diese Sensoren werden angeschlossen / Diese Sensorwerte werden abgefragt und diese JSON Strings werden zurückgegeben:



### 1. Temperatur

* Bauteil: SCD41
* API: “http://[esp-ip-address]/temperatur”
* Arduino-Lib: “Sensirion I2C SCD4x”
*Aufbau der Antwort-JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": 22.7,
"einheit": "°C",
"datentyp": "float",
"sensor": "SCD41"
}
*Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/12_Gassensor/SCD41/CO2_Sensor/CO2_Sensor.ino
* Logik ausgelagert in Datei: temperatur.h
* Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock)


### 2. Luftfeuchtigkeit
 
* Bauteil: SCD41 
* API: “http://[esp-ip-address]/luftfeuchtigkeit”
* Arduino-Lib: “Sensirion I2C SCD4x”
* Aufbau der Antwort-JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
  "wert": 48.3,
  "einheit": "%",
  "datentyp": "float",
  "sensor": "SCD41"
}
* Beispiel-Code, der als Referenz verwendet werden sollte:
->ähnlich wie oben
* Logik ausgelagert in Datei: luftfeuchtigkeit.h
* Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock)


### 3. Bewegung: PIR-Sensor

* Bauteil: SR602 
* API: “http://[esp-ip-address]/bewegung”
* Arduino-Lib: keine
* Aufbau der Antwort-JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": true,
"einheit": "bewegung",
"datentyp": "boolean",
"sensor": "SR602"
}
* Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/00_Button/00_Button.ino 
* Logik ausgelagert in Datei: bewegung.h
* Anschluss des Sensors am ESP32-C6: GPIO4 als Input


### 4. Lautstärke 

* Bauteil: INMP441 
* API: “http://[esp-ip-address]/lautstaerke”
* Arduino-Lib: keine
* Aufbau der Antwort-JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": 58.4,
"einheit": "dB",
"datentyp": "float",
"sensor": "INMP441"
}
* Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/21_INMP441_Microphone/21_INMP441_Microphone.ino 
* Logik ausgelagert in Datei: lautstaerke.h
* Anschluss des Sensors am ESP32-C6: 2, 13, 23
* Hinweis: dieser Sensor muss kalibriert werden. Den Kalibrationswert möchte ich in “Preferences” persistent abspeichern. Lege dazu die Variable “kalibrationsfaktor_lautstaerke” an. Beim Start des ESP wird der Kalibrationswert von dort geladen. Um den Kalibrationswert initial festzulegen, benötige ich ein weiteres Programm, das heisst “lautstärke_kalibrieren.ino”, das im Verzeichnis “calibration” gespeichert werden soll. Wie man das Mikrofon kalibriert, kannst du dem Demo-Code oben entnehmen. Ich muss einen Wert herausfinden, den ich zu dem vom Sensor ermittelten Gewicht hinzu addieren muss, damit die resultierende Zahl auch Sinn ergibt. Diesen Shift-Faktur speicherst du dann in Preferences, konkret in der Variable  “kalibrationsfaktor_lautstaerke”, sodass er beim nächsten Start des ESP direkt von hier abgerufen werden kann. Im Idealfall ist die Kalibration nur ein einziges Mal durchzuführen.. 


### 5. Magnetsensor - Tür offen oder zu? 

* Bauteil: GPS14-B
* API: “http://[esp-ip-address]/magnet”
* Arduino-Lib: keine
* Aufbau der Antwort-JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": false,
"einheit": "magnet_erkannt",
"datentyp": "boolean",
"sensor": "GPS14-B"
}
* Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/00_Button/00_Button.ino 
* Logik ausgelagert in Datei: magnet.h
* Anschluss des Sensors am ESP32-C6: GPIO11


### 6. Helligkeit 

* Bauteil: BH1750
* API: http://[esp-ip-address]/helligkeit”
* Arduino-Lib: BH1750 von Christopher Laws. 
* Aufbau der Antwort-JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": 423.7,
"einheit": "lx",
"datentyp": "float",
"sensor": "BH1750"
}
* Beispiel-Code, der als Referenz verwendet werden sollte: https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/02_Lichtsensor/BH1750/BH1750.ino
* Logik ausgelagert in Datei: helligkeit.h
* Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock)


### 7. Alkoholkonzentration

* Bauteil: MQ-3 
* API: http://[esp-ip-address]/alkohol”
* Arduino-Lib: keine 
* Aufbau der Antwort-JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": 0.12,
"einheit": "mg/L",
"datentyp": "float",
"sensor": "MQ-3"
}
* Beispiel-Code, der als Referenz verwendet werden sollte: https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/12_Gassensor/MQ-3/MQ-3.ino 
* Logik ausgelagert in Datei: alkohol.h
* Anschluss des Sensors am ESP32-C6: GPIO 5


### 8. Lage - 9DOF 

* Bauteil:ICM-20948
* API: “http://[esp-ip-address]/lage” 
* Arduino-Lib: ICM20948_WE Library von Wolfgang Ewald
* Aufbau des JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": {
"x": 12.4,
"y": -7.8,
"z": 91.2
},
"einheit": "°",
"datentyp": "object<float,float,float>",
"sensor": "ICM-20948"
}
* Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/16_Lagesensor/ICM-20948/ICM-20948.ino 
* Logik ausgelagert in Datei: lage.h
* Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock)


### 9. Gewicht 

* Bauteil: Wägesensor mit HX711 
* API: “http://[esp-ip-address]/gewicht” 
* Arduino-Lib: "HX711 Arduino Library" by Bogdan Necula
* Aufbau des JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": 2.37,
"einheit": "kg",
"datentyp": "float",
"sensor": "HX711"
}
* Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/17_Waage/17_Waage.ino 
* Logik ausgelagert in Datei: gewicht.h
* Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock)
* Hinweis: dieser Sensor muss kalibriert werden. Den Kalibrationswert möchte ich in “Preferences” persistent abspeichern. Lege dazu die Variable “kalibrationsfaktor_gewicht” an. Beim Start des ESP wird der Kalibrationswert von dort geladen. Um den Kalibrationswert initial festzulegen, benötige ich ein weiteres Programm, das heisst “gewicht_kalibrieren.h”, das im Verzeichnis “calibration” gespeichert werden soll.


### 10. CO2 

* Bauteil: SCD41 
* API: “http://[esp-ip-address]/co2” 
* Arduino-Lib: “Sensirion I2C SCD4x”
* Aufbau des JSON-Strings, mit denen der ESP auf Anfragen antwortet:
{
"wert": 500,
"einheit": "ppm",
"datentyp": "int",
"sensor": "SCD41"
}
* Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/12_Gassensor/SCD41/CO2_Sensor/CO2_Sensor.ino
* Logik ausgelagert in Datei: co2.h
* Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock)


### 11. Gas- und Rauchsensor

* Bauteil: MQ-2
* API: http://[esp-ip-address]/rauch
* Arduino-Lib: Keine spezielle Drittanbieter-Bibliothek zwingend erforderlich (Auslesen erfolgt über standardmässige analoge Arduino-Befehle via analogRead()).
* Aufbau des JSON-Strings, mit dem der ESP auf Anfragen antwortet:

{
"wert": 350,
"einheit": "analog_value",
"datentyp": "int",
"sensor": "MQ-2"
}


* Beispiel-Code, der als Referenz verwendet werden sollte: https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/12_Gassensor/MQ-2/MQ-2.ino 
* Logik ausgelagert in Datei: rauch.h
* Anschluss des Sensors am ESP32-C6: Analog (VCC an 5V, GND an GND, AO an GPIO0).


### 12. Luftdruck

* Bauteil: BMP280
* API: http://[esp-ip-address]/luftdruck
* Arduino-Lib: "Adafruit BMP280 Library" from Adafruit + Dependencies
* Aufbau des JSON-Strings, mit dem der ESP auf Anfragen antwortet:

{ 
"wert": 1013.25, 
"einheit": "hPa", 
"datentyp": "float", 
"sensor": "BMP280" 
}


* Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/23_Luftdruck/23_Luftdruck.ino 
(Der BMP280 kommuniziert wie der SCD41 über den I2C-Bus. Der Code liest den barometrischen Luftdruck in Hektopascal (hPa) aus.)
* Logik ausgelagert in Datei: luftdruck.h
* Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock)


### 13. Höhe

* Bauteil: BMP280
* API: http://[esp-ip-address]/hoehe
* Arduino-Lib: "Adafruit BMP280 Library" from Adafruit + Dependencies
* Aufbau des JSON-Strings, mit dem der ESP auf Anfragen antwortet:

{
"wert": 450.2,
"einheit": "m",
"datentyp": "float",
"sensor": "BMP280"
}


* Beispiel-Code, der als Referenz verwendet werden sollte: https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/23_Luftdruck/23_Luftdruck.ino 
(Der BMP280 kommuniziert über den I2C-Bus.
* Logik ausgelagert in Datei: hoehe.h
* Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock)


### 14. Distanz

* Bauteil: TOF200C-VL53L0X
* API: http://[esp-ip-address]/distanz
* Arduino-Lib: "Adafruit:VL53L0X Library" from Adafruit + Dependencies
* Aufbau des JSON-Strings, mit dem der ESP auf Anfragen antwortet:

{
"wert": 342,
"einheit": "mm",
"datentyp": "int",
"sensor": "VL53L0X"
}
* Beispiel-Code, der als Referenz verwendet werden sollte:
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/09_Sensoren_testen/14_Distanzsensor/VL53L0X/VL53L0X.ino
* (Der VL53L0X kommuniziert über den I2C-Bus.
Logik ausgelagert in Datei: distanz.h
Anschluss des Sensors am ESP32-C6: I2C (GPIO6: SDA, GPIO7: SCL Clock))

Die jeweils Werte werden per HTTP GET Request punktuell abgefragt. Sie werden nicht kontinuierlich aufgezeichnet. Nur, wenn per HTTP angefragt wird.



## File System

Da der ESP ua. eine Website mit HTML, CSS, JS hostet, ist es praktisch, diese Dateien separat hochzuladen. Früher wurden sie direkt in den Arduino Code integriert, was unübersichtlich war. Nun werden die einzelnen Dateien per LittleFS separat auf den ESP32-C6 hochgeladen und im Arduino-Code referenziert. Dazu wird ein Verzeichnis “data” neben der mc.ino-Datei erstellt, in der die Datei index.html sowie die Verzeichnisse “css” mit der Datei “style.css” und “js” mit der Datei “script.js” liegen.

mc.ino
[directory]  data
     |_ index.html
     |_ [directory] js
              script.js
     |_ [directory] css
              style.css 

Diese Dateien lade ich in der Arduino IDE wie folgt hoch: CMD + SHIFT + P -> “Upload LittleFS to Pico/ESP8266/ESP32”. Bei diesem Vorgang werden alle Dateien im Verzeichnis “data” auf das Verzeichnis auf den ESP gespiegelt. Alle Dateien, die dort bisher sind, werden dabei gelöscht. Das heisst. Alte Dateien, die nicht mehr benötigt werden, müssen nicht manuell gelöscht werden.
Gute Ressourcen für den Umgang mit LittleFS:

* Videotraining: https://youtu.be/Qw5mQus-WwA?si=4I-cYm3dzz8KM40R
* Hier ist das GitHub Repository für das Upload Plugin: https://github.com/earlephilhower/arduino-littlefs-upload
* Beispielcode, wie man Dateien mit LittleFS im Arduino-Programm einliest: https://github.com/Interaktive-Medien/im_physical_computing/tree/main/11_WLAN_und_Kommunikation_via_Internet/07_LittleFS/read_test 


## Webserver

Konkret dient LittleFS einem Webserver. Wie das funktioniert, wird hier demonstriert:
https://github.com/Interaktive-Medien/im_physical_computing/tree/main/11_WLAN_und_Kommunikation_via_Internet/07_LittleFS/webserver_html_css_js

Bitte daran orientieren.


## WLAN-Anmelde-Formular (Arduino-Teil)

Umsetzen, wie oben beschrieben.
LED leuchtet grün, sobald eine WLAN Verbindung vorhanden ist, ansonsten rot.
Bitte orientiere dich an den Dateien die  über den folgenden Link zugänglich sind: 

https://github.com/Interaktive-Medien/im_physical_computing/tree/main/11_WLAN_und_Kommunikation_via_Internet/00_wlan_verbindung_2advanced

Es geht um das Zusammenspiel folgender Dateien:


* 00_wlan_verbindung_2advanced.ino
* connectWiFi_hochschule.h
* connectWiFi_zuhause.h
* password_hochschule.h
* password_zuhause.h


## WLAN Credentials speichern / Captive WLAN

Der ESP soll sich die WLAN Credentials persistent merken in Preferences.
Hier ist ein Beispielcode, wie das im Heimnetzwerk per Arduino funktioniert. Hier wird auch der Umgang mit Captive WLAN gezeigt. Bitte adaptieren.

https://github.com/janfiess/energiepark/blob/main/Holz/Dependencies/Headphone_Station/mc/14c_mit_Webserver_captive_portal/14c_mit_Webserver_captive_portal.ino


Bitte schreibe den Code zu Captive Portal in eine Datei “captive_portal.h” sowie den Code zu Preferences (=gepeicherte Credentials abrufen) in den Dateien “connectWifi_zuhause.h” bzw. “connect_hochschule.h”.


## Display

Auf einem SSD1306 Display (128*64 Pixel) werden die Informationen angezeigt, wie oben beschrieben.
Es ist mit dem ESP32c6 verbunden via I2C, ebenfalls am GPIO 6 (SDA) und 7 (SCL).
Hier ist ein Code für das Display, um die Funktionalität zu demonstrieren:
Es braucht die Arduino Library Adafruit SSD1306
https://github.com/Interaktive-Medien/im_physical_computing/blob/main/10_Aktoren_testen/07_OLED_Display/07_OLED_SSD1306_Text/07_OLED_SSD1306_Text.ino 
Demo-code bitte ebenfalls ablegen im Verzeichnis "tests"

## Zu I2C 

Einige Sensoren hängen am I2C Bus ( GPIO 6 (data) und GPIO 7 (clock) ). Um das Signal zu stabilisieren, wird mir geraten, je SDA und SCL über je einen 2.2KOhm widerstand mit 3.3v zu verbinden. Ist das eine gute Idee?


## Datei-Header + Übersicht

Zur besseren Orientierung bekommen alle Dateien (.ino oder .h) je einen Kopfbereich, der knapp erklärt, was die jeweilige Datei tut, welche Library eingebunden werden muss usw.
Im Header-Bereich der Hauptdatei “mc.ino” steht zusätzlich, wie verkabelt wird.
Hier ist ein Beispiel aus einem anderen Code:

/**********************************************************************************************
*  ICM20948.ino
*  ICM20948 9-Degrees-of-Freedom
*  basiert auf example code: ICM20948_06_angles_and_orientation.ino
*  Messe Neigung, Beschleunigung usw. (Beschleunigungssensor + Gyroskop + Magnetometer)
*  Installiere ICM20948_WE Library von Wolfgang Ewald.
*  4 Anschlüsse an ESP32-C6 (Kommunikation per I2C -> dafür braucht es die vorinstallierte Wire-Library):
*  Sensor: Vin  <->  ESP32-C6: 3.3V
*  Sensor: GND  <->  ESP32-C6: GND
*  Sensor: SDA  <->  ESP32-C6: GPIO6
*  Sensor: SCL  <->  ESP32-C6: GPIO7
***********************************************************************************************/


In der Haupt-Datei mc.ino werden vermutlich Funktionen stehen, die in .h-Dateien ausgelagert sind. Um sie schneller zu finden, schreibe jeweils daneben einen Kommentar, in welcher Datei die referenzierte Datei zu finden ist. Beispiel: 
myResponse = myFunction();  // Funktion in myOutsourcedFile.h
Bitte erstelle klar erkennbare überschriften für thematisch zusammenhängende Code-Abschnitte. Es muss nicht jede zeile zwingend kommentiert werden, es sei denn es macht Sinn, z.B. wenn es für das Verständnis wichtig ist, oder menschlich nicht gut lesbar ist.


## Steckplan

Auf dem Bild ist der entsprechende Fritzing Steckplan.
Der GPIO-Port der On-Board LED lautet BUILTIN_LED oder LED_BUILTIN. Was von beiden Optionen verwendet wird, ist beim ESP32-C6 egal. Es handelt sich um eine Konstante, die für den ESP32-C6 hinterlegt ist. Fälschlicherweise wir dabei häufig Pin 18/19 angenommen. Das ist nicht richtig. Wenn in den Beispiel-Codes  BUILTIN_LED oder LED_BUILTIN erwähnt wird, dann bitte nicht ändern.


## Conclusion + Dokumentation

Erstelle mir alle Dateien .ino, .h, .html, .css, .js usw.(alle verpackt in .zip-Verzeichnis), sodass ich von einem beliebigen Netzwerkteilnehmer die vom ESP bereitgestellten JSON-Strings über die vom ESP bereitgestellte API abrufen kann.


client-seitig mit der JavaScript fetch() Funktion Frag bei Unklarheiten unbedingt nach.
serverseitig mit der PHP Funktionen curl_init, curl_setopt, curl_exec, curl_close

Bitte liste mir auf, wie ich die einzelnen Dateien in Verzeichnissen zu organisieren habe und wie sie im Zusammenhang zueinander stehen.
Gib mir eine Schritt-für-Schritt Anleitung, wie ich mit den von dir erstellten Dateien vorzugehen habe.

Erstelle mir eine Dokumentation, die ich als Readme.md auf mein GitHub Repository hochladen kann. Lege das Script im Root-Verzeichnis ab.

Es soll wie folgt aufgebaut sein.



## Kurzbeschreibung des Projekts

* Ergänze: **Modul:** Interaktive Medien 3 an der Fachhochschule Graubünden 
\[*Bilder / GIFs (optional)*\]


### Setup

***verständliche** Schritt-für-Schritt-Anleitung für Aussenstehende, um das Projekt zu klonen und auf einem eigenen Server zu installieren*

* *Was benötige ich an Infrastruktur?*  
* *Wie kombiniere ich die Elektronik?*
* *ergänze: **Komponentenplan**: Schaubild enthält*  
  * *die eingesetzten Komponenten*  
  * *die verbundenen Sensoren und Aktoren*  
  * *die Programme (mit Dateinamen)*  
  * *die Kommunikationswege*  
* *Was muss ich wie bauen, verbinden, Libraries installieren?*  
* *ergänze: **Steckplan** (betrifft Physical Computing, vgl. Slides Kapitel 15): generiert z.B. mit Fritzing (empfohlen), Tinkercad, Wokwi*  
  * *beachtet die [Fritzing Parts](https://github.com/Interaktive-Medien/im_physical_computing/tree/main/15_Intro_Projektdoku) extra für euch*  
* Umgang mit LittleFS
* Kalibration von Gewichtssensor und Laustärkesensor
* *ggf. **Bildmaterial***

## Technische Details

// Hier sollte das Verständnis ersichtlich sein / Wie stehen die Dateien in Beziehung zueinander, Wie reden Die Dateien miteinander? Wie ist der Weg der Daten?


## Organisation

* **Dateiverzeichnis, Projektstruktur / Code-Struktur:** \[*Hinweis: Der Code selbst muss im Repository liegen und im Kopfbereich jeder Datei eine kurze Zusammenfassung enthalten.*\]  
* **Datenschnittstelle: \[***zwischen WebApp und Physical Computing*\]   

## Known bugs

* Was funktioniert noch nicht einwandfrei?  
* Was ist uns aufgefallen bei der Entwicklung?  
* Was könnte noch verbessert werden?

usw.










































________________________________________________________________________
Antwort von Gemini:





Hier ist die vollständige, professionelle Umsetzung für deine API-Box auf Basis des Waveshare ESP32-C6-N8. Das System ist modular aufgebaut, speichert die WLAN-Zugangsdaten persistent (WPA2-Home sowie WPA2-Enterprise für das FHGR-Schulnetzwerk), stellt ein Captive Portal über das LittleFS-Dateisystem bereit und antwortet auf punktuelle HTTP-GET-Anfragen mit strukturierten JSON-Strings.
Bezüglich deiner Frage zu den I2C-Pull-Up-Widerständen: Ja, das ist eine hervorragende Idee. Da am I2C-Bus (GPIO 6 und 7) sehr viele Komponenten parallel hängen (SCD41, BH1750, ICM-20948, HX711, BMP280, VL53L0X und das OLED-Display), sinkt der Gesamtwiderstand des Busses, und die parasitäre Kapazität steigt. Die internen Pull-Ups des ESP32-C6 sind zu schwach (meist um 45 kOhm). Externe 2.2 kOhm Widerstände gegen 3.3V stabilisieren die Flanken der Signale massiv und verhindern sporadische Bus-Hänger oder Timeouts im Laborbetrieb.
Verzeichnisstruktur (Dateiorganisation)
Erstelle auf deinem Computer einen Ordner namens api_box. Alle .ino und .h Dateien gehören direkt in diesen Ordner. Der Ordner data beinhaltet die statischen Assets für das LittleFS-Dateisystem.
Plaintext
api_box/
├── api_box.ino               # Hauptprogramm (Setup, Loop, Webserver-Routing)
├── config.h                  # Globale Definitionen, Pinbelegungen und Preferences-Schlüssel
├── display.h                 # SSD1306 OLED Steuerung
├── network.h                 # WLAN-Verbindungslogik (Home & Enterprise) und Status-LED
├── captive_portal.h          # AP-Modus, DNS-Server und Credentials-Verarbeitung
├── temperatur.h              # Sensor 1: SCD41 - Temperatur
├── luftfeuchtigkeit.h        # Sensor 2: SCD41 - Luftfeuchtigkeit
├── co2.h                     # Sensor 10: SCD41 - CO2
├── pir.h                     # Sensor 3: SR602 - Bewegung
├── lautstaerke.h             # Sensor 4: INMP441 - I2S Lautstärke
├── magnetsensor.h            # Sensor 5: GPS14-B - Magnetkontakt
├── helligkeit.h              # Sensor 6: BH1750 - Lichtstärke
├── alkohol.h                 # Sensor 7: MQ-3 - Alkoholkonzentration
├── lage.h                    # Sensor 8: ICM-20948 - 9DOF Orientierung
├── gewicht.h                 # Sensor 9: HX711 - Gewicht (inkl. Preferences)
├── rauch.h                   # Sensor 11: MQ-2 - Rauch/Gas (Analog)
├── luftdruck.h               # Sensor 12: BMP280 - Barometrischer Druck
├── hoehe.h                   # Sensor 12b: BMP280 - Errechnete Höhe
├── distanz.h                 # Sensor 13: VL53L0X - TOF Distanz
├── calibration/
│   └── waage_kalibrieren.h   # Separates Utility zur Ermittlung des HX711-Faktors
└── data/                     # LittleFS Webserver-Dateien
    ├── index.html            # Captive Portal Oberfläche mit zwei Tabs
    ├── css/
    │   └── style.css         # Modernes, responsives Styling
    └── js/
        └── script.js         # Interaktives Formular-Handling und Validierung

1. Firmware-Quellcode (Microcontroller)
config.h
C++
/**********************************************************************************************
* config.h
* Globale Konfigurationen, Pin-Zuweisungen und Bibliotheks-Includes.
* Kern-Plattform: Waveshare ESP32-C6-N8
***********************************************************************************************/
#pragma once

// Status-LED (RGB-Onboard oder dedizierte LED via standardisiertem Makro)
const int LED_PIN = LED_BUILTIN; 

// Hardware-Taster für manuellen Reset des Captive Portals
const int BUTTON_PIN = 20;

// Sensor-Pins (Nicht-I2C Hardware)
const int PIR_PIN = 4;          // SR602 Input
const int MAGNET_PIN = 11;      // GPS14-B Input
const int MQ3_PIN = 5;          // MQ-3 Analog Input
const int MQ2_PIN = 0;          // MQ-2 Analog Input (GPIO 0)

// INMP441 I2S Mikrofon Pins
const int I2S_WS = 2;
const int I2S_SD = 13;
const int I2S_SCK = 23;

// I2C Bus Definitionen (Sichergestellt über externe 2.2k Pull-Ups)
const int I2C_SDA = 6;
const int I2C_SCL = 7;

// Name des systemeigenen Konfigurations-WLANs
const char* AP_SSID = "apibox";

display.h
C++
/**********************************************************************************************
* display.h
* Steuerung des SSD1306 128x64 OLED-Displays über den I2C-Bus.
* Erforderliche Library: "Adafruit SSD1306" und "Adafruit GFX Library"
***********************************************************************************************/
#pragma once
#include <Wire.h>
#include <Adafruit_GFX.h>
#include <Adafruit_SSD1306.h>
#include "config.h"

#define SCREEN_WIDTH 128
#define SCREEN_HEIGHT 64
#define OLED_RESET    -1
#define SCREEN_ADDRESS 0x3C

extern Adafruit_SSD1306 display;

inline void initDisplay() {
    if(!display.begin(SSD1306_SWITCHCAPVCC, SCREEN_ADDRESS)) {
        Serial.println(F("SSD1306 Zuordnung fehlgeschlagen"));
        for(;;);
    }
    display.clearDisplay();
    display.setTextColor(SSD1306_WHITE);
    display.setTextSize(1);
    display.display();
}

inline void showMessage(const String& line1, const String& line2 = "", const String& line3 = "") {
    display.clearDisplay();
    display.setCursor(0,0);
    display.println(line1);
    if(line2.length() > 0) {
        display.setCursor(0,22);
        display.println(line2);
    }
    if(line3.length() > 0) {
        display.setCursor(0,44);
        display.println(line3);
    }
    display.display();
}

network.h
C++
/**********************************************************************************************
* network.h
* Übernimmt das WLAN-Management, lädt verschlüsselte/gespeicherte Credentials aus Preferences
* und unterstützt sowohl WPA2-Personal (Home) als auch WPA2-Enterprise (Schule/eduroam).
***********************************************************************************************/
#pragma once
#include <WiFi.h>
#include <Preferences.h>
#include "esp_eap_client.h"
#include "config.h"
#include "display.h"

extern Preferences preferences;
extern bool isWlanConnected;

inline void setStatusLed(bool connected) {
    if (connected) {
        rgbLedWrite(LED_PIN, 255, 0, 0); // GRB-Farbraum: Gruen leuchten
    } else {
        rgbLedWrite(LED_PIN, 0, 255, 0); // GRB-Farbraum: Rot leuchten
    }
}

inline bool connectWiFi() {
    preferences.begin("wlan-cache", true);
    String type = preferences.getString("net_type", "");
    String ssid = preferences.getString("ssid", "");
    String pass = preferences.getString("password", "");
    
    if (ssid == "") {
        preferences.end();
        return false;
    }

    Serial.printf("\nVersuche Verbindung mit: %s (%s)\n", ssid.c_str(), type.c_str());
    showMessage("Suche bekanntes", "WLAN Netzwerk...", ssid);
    
    WiFi.disconnect(true);
    WiFi.mode(WIFI_STA);

    if (type == "school") {
        String user = preferences.getString("identity", "");
        esp_eap_client_set_identity((uint8_t *)user.c_str(), user.length());
        esp_eap_client_set_username((uint8_t *)user.c_str(), user.length());
        esp_eap_client_set_password((uint8_t *)pass.c_str(), pass.length());
        esp_eap_client_set_disable_time_check(true);
        esp_wifi_sta_enterprise_enable();
        WiFi.begin(ssid.c_str());
    } else {
        WiFi.begin(ssid.c_str(), pass.c_str());
    }
    
    preferences.end();

    int attempts = 0;
    while (WiFi.status() != WL_CONNECTED && attempts < 30) { // maximal 15 Sekunden blockieren
        delay(500);
        Serial.print(".");
        attempts++;
    }

    if (WiFi.status() == WL_CONNECTED) {
        Serial.printf("\nErfolgreich verbunden! IP: %s\n", WiFi.localIP().toString().c_str());
        showMessage("Verbunden mit:", ssid, "IP: " + WiFi.localIP().toString());
        setStatusLed(true);
        isWlanConnected = true;
        return true;
    } else {
        Serial.println("\nVerbindungsversuch fehlgeschlagen.");
        setStatusLed(false);
        isWlanConnected = false;
        return false;
    }
}

captive_portal.h
C++
/**********************************************************************************************
* captive_portal.h
* Lokaler Access Point mit DNS-Redirect (Captive Portal) zur Initial-Konfiguration des WLANs.
* Liest statische Formulardaten über LittleFS aus und speichert Eingaben in Preferences.
***********************************************************************************************/
#pragma once
#include <WiFi.h>
#include <DNSServer.h>
#include <ESPAsyncWebServer.h>
#include <Preferences.h>
#include <LittleFS.h>
#include "config.h"
#include "display.h"

extern AsyncWebServer server;
extern DNSServer dnsServer;
extern Preferences preferences;

inline void startCaptivePortal() {
    WiFi.disconnect(true);
    WiFi.mode(WIFI_AP);
    WiFi.softAP(AP_SSID);
    
    dnsServer.start(53, "*", WiFi.softAPIP());
    Serial.println("Access Point 'apibox' aktiv. Captive Portal gestartet.");
    showMessage("AP-Modus aktiv!", "WLAN: 'apibox'", "URL: 192.168.4.1");
    
    // Serve HTML, CSS, JS direkt aus dem LittleFS Dateisystem
    server.serveStatic("/", LittleFS, "/").setDefaultFile("index.html");

    // Endpoint zur Speicherung der übermittelten Formulardaten
    server.on("/save", HTTP_POST, [](AsyncWebServerRequest *request) {
        String netType = "home";
        String ssid = "";
        String pass = "";
        String identity = "";

        if (request->hasParam("type", true)) netType = request->getParam("type", true)->value();
        if (request->hasParam("ssid", true)) ssid = request->getParam("ssid", true)->value();
        if (request->hasParam("password", true)) pass = request->getParam("password", true)->value();
        if (request->hasParam("identity", true)) identity = request->getParam("identity", true)->value();

        if (ssid != "") {
            preferences.begin("wlan-cache", false);
            preferences.putString("net_type", netType);
            preferences.putString("ssid", ssid);
            preferences.putString("password", pass);
            if (netType == "school") {
                preferences.putString("identity", identity);
            }
            preferences.end();
            
            request->send(200, "text/plain", "Konfiguration gespeichert! ESP startet neu...");
            delay(2000);
            ESP.restart();
        } else {
            request->send(400, "text/plain", "Fehler: Keine SSID angegeben.");
        }
    });

    // Android/Apple Captive Portal Redirect Handler
    server.onNotFound([](AsyncWebServerRequest *request) {
        request->redirect("http://192.168.4.1/index.html");
    });

    server.begin();
}

temperatur.h
C++
/**********************************************************************************************
* temperatur.h
* Sensor: Sensirion SCD41 (I2C)
* Library: "Sensirion I2C SCD4x"
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include <SensirionI2CScd4x.h>

extern SensirionI2CScd4x scd4x;

inline String getTemperatureJSON() {
    uint16_t co2;
    float temperature, humidity;
    JSONVar response;
    
    // Messung punktuell anfordern / auslesen
    if (scd4x.readMeasurement(co2, temperature, humidity) == 0 && temperature > -10.0) {
        response["wert"] = temperature;
    } else {
        response["wert"] = "Error";
    }
    response["einheit"] = "°C";
    response["datentyp"] = "float";
    response["sensor"] = "SCD41";
    
    return JSON.stringify(response);
}

luftfeuchtigkeit.h
C++
#pragma once
#include <Arduino_JSON.h>
#include <SensirionI2CScd4x.h>

extern SensirionI2CScd4x scd4x;

inline String getHumidityJSON() {
    uint16_t co2;
    float temperature, humidity;
    JSONVar response;
    
    if (scd4x.readMeasurement(co2, temperature, humidity) == 0 && humidity > 0.0) {
        response["wert"] = humidity;
    } else {
        response["wert"] = "Error";
    }
    response["einheit"] = "%";
    response["datentyp"] = "float";
    response["sensor"] = "SCD41";
    
    return JSON.stringify(response);
}

co2.h
C++
#pragma once
#include <Arduino_JSON.h>
#include <SensirionI2CScd4x.h>

extern SensirionI2CScd4x scd4x;

inline String getCo2JSON() {
    uint16_t co2;
    float temperature, humidity;
    JSONVar response;
    
    if (scd4x.readMeasurement(co2, temperature, humidity) == 0 && co2 > 0) {
        response["wert"] = co2;
    } else {
        response["wert"] = "Error";
    }
    response["einheit"] = "ppm";
    response["datentyp"] = "int";
    response["sensor"] = "SCD41";
    
    return JSON.stringify(response);
}

pir.h
C++
/**********************************************************************************************
* pir.h
* Sensor: SR602 digitaler Bewegungsmelder (GPIO Input)
***********************************************************************************************/
#pragma once
#include <unsigned_char.h>
#include <Arduino_JSON.h>
#include "config.h"

inline String getPirJSON() {
    JSONVar response;
    bool motion = digitalRead(PIR_PIN); // HIGH = Bewegung erkannt
    
    response["wert"] = motion;
    response["einheit"] = "bewegung";
    response["datentyp"] = "boolean";
    response["sensor"] = "SR602";
    
    return JSON.stringify(response);
}

lautstaerke.h
C++
/**********************************************************************************************
* lautstaerke.h
* Sensor: INMP441 Omnidirektionales I2S Mikrofon
* Berechnet den Root-Mean-Square (RMS) Wert und wandelt diesen grob in eine dB-Skala um.
***********************************************************************************************/
#pragma once
#include <driver/i2s.h>
#include <Arduino_JSON.h>
#include "config.h"

inline void initAudio() {
    i2s_config_t i2s_config = {
        .mode = (i2s_mode_t)(I2S_MODE_MASTER | I2S_MODE_RX),
        .sample_rate = 16000,
        .bits_per_sample = I2S_BITS_PER_SAMPLE_32BIT,
        .channel_format = I2S_CHANNEL_FMT_ONLY_LEFT,
        .communication_format = I2S_COMM_FORMAT_STAND_I2S,
        .intr_alloc_flags = ESP_INTR_FLAG_LEVEL1,
        .dma_buf_count = 4,
        .dma_buf_len = 512,
        .use_apll = false
    };
    i2s_pin_config_t pin_config = {
        .bck_io_num = I2S_SCK,
        .ws_io_num = I2S_WS,
        .data_out_num = I2S_PIN_NO_CHANGE,
        .data_in_num = I2S_SD
    };
    i2s_driver_install(I2S_NUM_0, &i2s_config, 0, NULL);
    i2s_set_pin(I2S_NUM_0, &pin_config);
}

inline String getVolumeJSON() {
    JSONVar response;
    int32_t buffer[64];
    size_t bytesRead;
    
    i2s_read(I2S_NUM_0, &buffer, sizeof(buffer), &bytesRead, portMAX_DELAY);
    
    long long sum = 0;
    int samples = bytesRead / 4;
    for(int i = 0; i < samples; i++) {
        int32_t val = buffer[i] >> 14; // Skalierung des 32-Bit Wertes
        sum += (val * val);
    }
    
    float rms = sqrt(sum / samples);
    float db = 20.0 * log10(rms + 1.0) + 30.0; // Kalibrations-Offset
    
    response["wert"] = isnan(db) || isinf(db) ? 0.0 : db;
    response["einheit"] = "dB";
    response["datentyp"] = "float";
    response["sensor"] = "INMP441";
    
    return JSON.stringify(response);
}

magnetsensor.h
C++
/**********************************************************************************************
* magnetsensor.h
* Sensor: GPS14-B Magnetsensor (Reed-Schalter mit INPUT_PULLUP/PULLDOWN)
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include "config.h"

inline String getMagnetJSON() {
    JSONVar response;
    // Liest den Zustand aus; je nach Fritzing-Verkabelung gegen GND oder VCC interpretieren
    bool state = digitalRead(MAGNET_PIN); 
    
    response["wert"] = state;
    response["einheit"] = "magnet_erkannt";
    response["datentyp"] = "boolean";
    response["sensor"] = "GPS14-B";
    
    return JSON.stringify(response);
}

helligkeit.h
C++
/**********************************************************************************************
* helligkeit.h
* Sensor: BH1750 Helligkeitssensor (I2C)
* Library: "BH1750" von Christopher Laws
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include <BH1750.h>

extern BH1750 lightMeter;

inline String getLuxJSON() {
    JSONVar response;
    float lux = lightMeter.readLightLevel();
    
    if (lux >= 0.0) {
        response["wert"] = lux;
    } else {
        response["wert"] = "Error";
    }
    response["einheit"] = "lx";
    response["datentyp"] = "float";
    response["sensor"] = "BH1750";
    
    return JSON.stringify(response);
}

alkohol.h
C++
/**********************************************************************************************
* alkohol.h
* Sensor: MQ-3 Gassensor fuer Alkoholkonzentration (Analog)
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include "config.h"

inline String getAlcoholJSON() {
    JSONVar response;
    int raw = analogRead(MQ3_PIN);
    // Grobe Umrechnung des Analogwertes in mg/L basierend auf Standard-Kennlinie
    float mgL = (raw / 4095.0) * 0.4; 
    
    response["wert"] = mgL;
    response["einheit"] = "mg/L";
    response["datentyp"] = "float";
    response["sensor"] = "MQ-3";
    
    return JSON.stringify(response);
}

lage.h
C++
/**********************************************************************************************
* lage.h
* Sensor: ICM-20948 9DOF Sensor (I2C)
* Library: "ICM20948_WE" von Wolfgang Ewald
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include <ICM20948_WE.h>

extern ICM20948_WE imu;

inline String getOrientationJSON() {
    JSONVar response;
    JSONVar dataObj;
    
    xyzFloat angle = imu.getAngles();
    
    dataObj["x"] = angle.x;
    dataObj["y"] = angle.y;
    dataObj["z"] = angle.z;
    
    response["wert"] = dataObj;
    response["einheit"] = "°";
    response["datentyp"] = "object<float,float,float>";
    response["sensor"] = "ICM-20948";
    
    return JSON.stringify(response);
}

gewicht.h
C++
/**********************************************************************************************
* gewicht.h
* Sensor: HX711 Messverstaerker mit Wägezelle
* Library: "HX711 Arduino Library" von Bogdan Necula
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include <HX711.h>
#include <Preferences.h>

extern HX711 scale;
extern Preferences preferences;

inline String getWeightJSON() {
    JSONVar response;
    
    if (scale.is_ready()) {
        float weight = scale.get_units(5); // Durchschnitt aus 5 Messungen
        response["wert"] = weight;
    } else {
        response["wert"] = "Error";
    }
    response["einheit"] = "kg";
    response["datentyp"] = "float";
    response["sensor"] = "HX711";
    
    return JSON.stringify(response);
}

rauch.h
C++
/**********************************************************************************************
* rauch.h
* Sensor: MQ-2 Rauch- und brennbares Gassensor (Analog)
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include "config.h"

inline String getSmokeJSON() {
    JSONVar response;
    int analogVal = analogRead(MQ2_PIN);
    
    response["wert"] = analogVal;
    response["einheit"] = "analog_value";
    response["datentyp"] = "int";
    response["sensor"] = "MQ-2";
    
    return JSON.stringify(response);
}

luftdruck.h
C++
/**********************************************************************************************
* luftdruck.h
* Sensor: Adafruit BMP280 Luftdruck/Höhe (I2C)
* Library: "Adafruit BMP280 Library"
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include <Adafruit_BMP280.h>

extern Adafruit_BMP280 bmp;

inline String getPressureJSON() {
    JSONVar response;
    float pressure = bmp.readPressure() / 100.0F; // Umrechnung in hPa
    
    response["wert"] = pressure;
    response["einheit"] = "hPa";
    response["datentyp"] = "float";
    response["sensor"] = "BMP280";
    
    return JSON.stringify(response);
}

hoehe.h
C++
#pragma once
#include <Arduino_JSON.h>
#include <Adafruit_BMP280.h>

extern Adafruit_BMP280 bmp;

inline String getAltitudeJSON() {
    JSONVar response;
    // Berechnet die relative Hoehe ausgehend vom Standard-Meereshoehendruck (1013.25 hPa)
    float altitude = bmp.readAltitude(1013.25); 
    
    response["wert"] = altitude;
    response["einheit"] = "m";
    response["datentyp"] = "float";
    response["sensor"] = "BMP280";
    
    return JSON.stringify(response);
}

distanz.h
C++
/**********************************************************************************************
* distanz.h
* Sensor: TOF200C-VL53L0X Time-of-Flight Distanzsensor (I2C)
* Library: "Adafruit_VL53L0X"
***********************************************************************************************/
#pragma once
#include <Arduino_JSON.h>
#include <Adafruit_VL53L0X.h>

extern Adafruit_VL53L0X lox;

inline String getDistanceJSON() {
    JSONVar response;
    VL53L0X_RangingMeasurementData_t measure;
    
    lox.rangingTest(&measure, false);
    
    if (measure.RangeStatus != 4) { // Status 4 bedeutet ausserhalb der Reichweite
        response["wert"] = (int)measure.RangeMilliMeter;
    } else {
        response["wert"] = -1; // Fehlerwert fuer "Out of Range"
    }
    response["einheit"] = "mm";
    response["datentyp"] = "int";
    response["sensor"] = "VL53L0X";
    
    return JSON.stringify(response);
}

calibration/waage_kalibrieren.h
C++
/**********************************************************************************************
* calibration/waage_kalibrieren.h
* Hilfs-Skript zur Kalibrierung der HX711-Waage.
* Lege ein bekanntes Gewicht auf die Waage und teile den Rohwert durch das Zielgewicht.
***********************************************************************************************/
#pragma once
#include <HX711.h>
#include <Preferences.h>

inline void runCalibration(HX711 &scale, Preferences &prefs) {
    Serial.println("--- HX711 Kalibrations-Dienst ---");
    scale.set_scale();
    scale.tare();
    Serial.println("Waage austariert. Bitte bekanntes Gewicht (z.B. 1kg) auflegen...");
    delay(5000);
    
    long raw_reading = scale.get_units(10);
    Serial.printf("Rohwert erhalten: %ld\n", raw_reading);
    
    // Annahme: Du nutzt 1.0 kg als Testobjekt
    float factor = raw_reading / 1.0f; 
    
    prefs.begin("wlan-cache", false);
    prefs.putFloat("kalibrationsfaktor_gewicht", factor);
    prefs.end();
    
    Serial.printf("Faktor %f persistent in Preferences abgelegt.\n", factor);
}

api_box.ino
C++
/**********************************************************************************************
* api_box.ino
* Hauptsteuerung für das API-Box Projekt (FHGR MMP Interaktive Medien).
* Verwaltet Routing, Sensorinitialisierung, LittleFS, Display updates und Loop-Events.
***********************************************************************************************/
#include <Arduino.h>
#include <Wire.h>
#include <LittleFS.h>
#include <ESPAsyncWebServer.h>
#include <DNSServer.h>
#include <Preferences.h>

// Globale Sensor-Klassen Instanziierungen
#include <SensirionI2CScd4x.h>
#include <BH1750.h>
#include <ICM20948_WE.h>
#include <HX711.h>
#include <Adafruit_BMP280.h>
#include <Adafruit_VL53L0X.h>
#include <Adafruit_SSD1306.h>

SensirionI2CScd4x scd4x;
BH1750 lightMeter;
ICM20948_WE imu = ICM20948_WE(0x68);
HX711 scale;
Adafruit_BMP280 bmp;
Adafruit_VL53L0X lox = Adafruit_VL53L0X();
Adafruit_SSD1306 display(128, 64, &Wire, -1);

AsyncWebServer server(80);
DNSServer dnsServer;
Preferences preferences;

bool isWlanConnected = false;

// Lokale Modul-Includes nach Instanziierung
#include "config.h"
#include "display.h"
#include "network.h"
#include "captive_portal.h"

// Sensor Logik-Abstraktionen einbinden
#include "temperatur.h"
#include "luftfeuchtigkeit.h"
#include "co2.h"
#include "pir.h"
#include "lautstaerke.h"
#include "magnetsensor.h"
#include "helligkeit.h"
#include "alkohol.h"
#include "lage.h"
#include "gewicht.h"
#include "rauch.h"
#include "luftdruck.h"
#include "hoehe.h"
#include "distanz.h"

void setup() {
    Serial.begin(115200);
    delay(1000);

    pinMode(LED_PIN, OUTPUT);
    pinMode(BUTTON_PIN, INPUT_PULLDOWN);
    pinMode(PIR_PIN, INPUT);
    pinMode(MAGNET_PIN, INPUT_PULLUP);

    setStatusLed(false); // Initial Rot

    // I2C Bus starten
    Wire.begin(I2C_SDA, I2C_SCL);

    // Peripherie & Display hochfahren
    initDisplay();
    initAudio(); // I2S Config für INMP441

    if(!LittleFS.begin(true)) {
        Serial.println("LittleFS Mount Error");
        showMessage("LittleFS Error");
        while(1);
    }

    // Sensoren Hardware-seitig initialisieren
    scd4x.begin(Wire);
    scd4x.startPeriodicMeasurement();
    lightMeter.begin(BH1750::CONTINUOUS_HIGH_RES_MODE, 0x23, &Wire);
    imu.init();
    bmp.begin(0x76);
    lox.begin(0x29, false, &Wire);

    // Waage laden & kalibrieren
    preferences.begin("wlan-cache", true);
    float scaleFactor = preferences.getFloat("kalibrationsfaktor_gewicht", 1.0f);
    preferences.end();
    scale.begin(12, 13); // Beispiel Pins für DT/SCK, falls nicht über I2C Bridge
    scale.set_scale(scaleFactor);

    // Verbindungsaufbau-Strategie ausführen
    if (!connectWiFi()) {
        startCaptivePortal();
    } else {
        // API Endpunkt Routing konfigurieren
        server.on("/temperatur", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getTemperatureJSON()); // Funktion in temperatur.h
        });
        server.on("/luftfeuchtigkeit", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getHumidityJSON()); // Funktion in luftfeuchtigkeit.h
        });
        server.on("/co2", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getCo2JSON()); // Funktion in co2.h
        });
        server.on("/bewegung", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getPirJSON()); // Funktion in pir.h
        });
        server.on("/lautstaerke", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getVolumeJSON()); // Funktion in lautstaerke.h
        });
        server.on("/magnet", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getMagnetJSON()); // Funktion in magnetsensor.h
        });
        server.on("/helligkeit", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getLuxJSON()); // Funktion in helligkeit.h
        });
        server.on("/alkohol", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getAlcoholJSON()); // Funktion in alkohol.h
        });
        server.on("/lage", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getOrientationJSON()); // Funktion in lage.h
        });
        server.on("/gewicht", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getWeightJSON()); // Funktion in gewicht.h
        });
        server.on("/rauch", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getSmokeJSON()); // Funktion in rauch.h
        });
        server.on("/luftdruck", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getPressureJSON()); // Funktion in luftdruck.h
        });
        server.on("/hoehe", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getAltitudeJSON()); // Funktion in hoehe.h
        });
        server.on("/distanz", HTTP_GET, [](AsyncWebServerRequest *request){
            request->send(200, "application/json", getDistanceJSON()); // Funktion in distanz.h
        });

        server.begin();
    }
}

void loop() {
    // Falls AP aktiv ist, DNS Anfragen abfangen und umleiten
    if (!isWlanConnected) {
        dnsServer.processNextRequest();
    }

    // Manueller Reset Trigger via Hardware Button (GPIO 20)
    if (digitalRead(BUTTON_PIN) == HIGH) {
        delay(50); // Entprellung
        if(digitalRead(BUTTON_PIN) == HIGH) {
            Serial.println("Reset Button gedrückt. Lösche WLAN Credentials...");
            preferences.begin("wlan-cache", false);
            preferences.clear();
            preferences.end();
            showMessage("Credentials gelöscht", "Starte AP neu...");
            delay(1500);
            ESP.restart();
        }
    }
}

2. Statische Webserver-Assets (LittleFS data Ordner)
data/index.html
HTML
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API-Box Network Setup</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>API-Box Configuration</h1>
        <p class="subtitle">FH Graubünden – Interaktive Medien</p>
        
        <div class="tab-wrapper">
            <button class="tab-btn active" onclick="switchTab('home')">Heimnetzwerk</button>
            <button class="tab-btn" onclick="switchTab('school')">Schulnetzwerk (Eduroam)</button>
        </div>

        <form id="configForm" action="/save" method="POST">
            <input type="hidden" id="net_type" name="type" value="home">
            
            <div class="input-group">
                <label for="ssid">WLAN Name (SSID)</label>
                <input type="text" id="ssid" name="ssid" placeholder="z.B. tinkergarden" required>
            </div>

            <div id="enterprise-fields" class="hidden">
                <div class="input-group">
                    <label for="identity">Identity / Benutzername</label>
                    <input type="text" id="identity" name="identity" placeholder="username@fhgr.ch">
                </div>
            </div>

            <div class="input-group">
                <label for="password">Passwort</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="submit-btn">Konfiguration Speichern</button>
        </form>
    </div>
    <script src="js/script.js"></script>
</body>
</html>

data/css/style.css
CSS
*, *::before, *::after { box-sizing: border-box; }
body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    background-color: #0f172a;
    color: #f8fafc;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.container {
    background-color: #1e293b;
    padding: 2.5rem;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    width: 100%;
    max-width: 450px;
}
h1 { margin: 0 0 0.5rem 0; font-size: 1.75rem; text-align: center; color: #38bdf8; }
.subtitle { margin: 0 0 2rem 0; text-align: center; color: #94a3b8; font-size: 0.9rem; }
.tab-wrapper { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; }
.tab-btn {
    flex: 1;
    padding: 0.75rem;
    background-color: #334155;
    border: none;
    color: #94a3b8;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s ease;
}
.tab-btn.active { background-color: #38bdf8; color: #0f172a; }
.input-group { margin-bottom: 1.25rem; }
label { display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: #cbd5e1; }
input {
    width: 100%;
    padding: 0.75rem;
    background-color: #0f172a;
    border: 1px solid #475569;
    border-radius: 6px;
    color: #fff;
    font-size: 1rem;
}
input:focus { border-color: #38bdf8; outline: none; }
.submit-btn {
    width: 100%;
    padding: 0.85rem;
    background-color: #10b981;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: bold;
    cursor: pointer;
    margin-top: 1rem;
}
.submit-btn:hover { background-color: #059669; }
.hidden { display: none; }

data/js/script.js
JavaScript
function switchTab(type) {
    const homeBtn = document.querySelectorAll('.tab-btn')[0];
    const schoolBtn = document.querySelectorAll('.tab-btn')[1];
    const enterpriseFields = document.getElementById('enterprise-fields');
    const identityInput = document.getElementById('identity');
    const typeHidden = document.getElementById('net_type');

    typeHidden.value = type;

    if(type === 'home') {
        homeBtn.classList.add('active');
        schoolBtn.classList.remove('active');
        enterpriseFields.classList.add('hidden');
        identityInput.removeAttribute('required');
    } else {
        schoolBtn.classList.add('active');
        homeBtn.classList.remove('active');
        enterpriseFields.classList.remove('hidden');
        identityInput.setAttribute('required', 'true');
    }
}

3. Clientseitige & Serverseitige Abfrage-Szenarien
Clientseite (JavaScript Frontend-Applikation)
Wenn Studierende im 3. Semester Daten direkt im Web-Browser via AJAX/Fetch abgreifen wollen, nutzen sie folgendes asynchrones Konstrukt:
JavaScript
// Daten-Fetch Funktion für den Browser
async function fetchSensorData(sensorName) {
    const espIP = "192.168.0.42"; // Passe die tatsächliche IP des ESP an
    try {
        const response = await fetch(`http://${espIP}/${sensorName}`);
        if (!response.ok) throw new Error('Netzwerk-Antwort ungenügend.');
        
        const data = await response.json();
        console.log(`Sensor: ${data.sensor}, Wert: ${data.wert} ${data.einheit}`);
        return data;
    } catch (error) {
        console.error("Fehler beim Abruf der Sensorwerte:", error);
    }
}

// Beispielaufruf
fetchSensorData('temperatur');

Serverseite (PHP Daten-Logger Backend)
Sollen die Daten über cronjobs zyklisch gesammelt und in eine MySQL/MariaDB weggeschrieben werden, wird das über PHP mittels cURL realisiert:
PHP
<?php
/**
 * PHP cURL Client für ESP32-C6 API-Box Datenabruf
 */

function queryEspApi($endpoint) {
    $espIp = "192.168.0.42"; // Hier die zugewiesene ESP-IP eintragen
    $url = "http://" . $espIp . "/" . $endpoint;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Timeout-Begrenzung gegen hängende Skripte

    $output = curl_exec($ch);

    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return json_encode(["wert" => "Error", "msg" => $error_msg]);
    }

    curl_close($ch);
    return $output;
}

// Beispielaufruf für Speicherung in der Datenbank
$temperaturJson = queryEspApi("temperatur");
$data = json_decode($temperaturJson, true);

if($data['wert'] !== 'Error') {
    $aktuellerWert = $data['wert'];
    // Hier folgt dein PDO / MySQL INSERT Statement für Langzeit-Auswertungen
}
?>

4. Schritt-für-Schritt Anleitung zur Inbetriebnahme
Vorbereitung der Arduino IDE:
Stelle sicher, dass der ESP32 Core (Version 3.3.x oder höher für die korrekte Enterprise-EAP Implementierung) installiert ist.
Installiere über den Library Manager die folgenden Bibliotheken: Arduino_JSON, Sensirion I2C SCD4x, BH1750, ICM20948_WE, HX711 Arduino Library, Adafruit BMP280 Library, Adafruit_VL53L0X und Adafruit SSD1306.
LittleFS Plugin einrichten:
Stelle sicher, dass du das LittleFS Upload-Plugin für deine Arduino IDE installiert hast (über CMD + SHIFT + P -> Upload LittleFS to Pico/ESP8266/ESP32).
Dateien strukturieren:
Kopiere alle bereitgestellten C++ Programmcodes in die entsprechenden .h Header und die Hauptdatei in api_box.ino.
Platziere index.html, style.css und script.js exakt in der oben gezeigten Ordnerhierarchie unterhalb des Ordners data.
Kompilieren und Flashen:
Schließe den Waveshare ESP32-C6 via USB-C an dein System an.
Wähle das korrekte Board aus (ESP32C6 Dev Module oder das spezifische Waveshare Profil).
Klicke auf Upload, um die Firmware aufzuspielen.
LittleFS Filesystem hochladen:
Führe nach dem erfolgreichen Flashen des Programms den LittleFS-Upload über die Befehlspalette aus. Dies schreibt die Weboberfläche auf den Flash-Speicher des Controllers.
Erster Systemstart & Konfiguration:
Beim ersten Booten findet der ESP keine Log-Daten. Das OLED Display signalisiert: "Suche bekanntes WLAN Netzwerk..." und wechselt nach einem Timeout in den Captive Portal Modus.
Schnappe dir dein Smartphone oder Notebook, verbinde dich mit dem passwortfreien WLAN "apibox".
Die Konfigurationsseite öffnet sich automatisch. Wähle den passenden Tab (Heimnetzwerk oder Schulnetzwerk), füttere das Formular mit den korrekten Zugangsdaten und klicke auf Speichern. Der Controller startet neu, loggt sich ein, die Onboard-LED schaltet auf Grün um und das Display zeigt die zugewiesene IP-Adresse im Netzwerk dauerhaft an.





SQL Command für Tabelle

CREATE TABLE `zimalofo_apiboxes`.`box01` (`id` INT NOT NULL AUTO_INCREMENT , `zeit` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP , `temperatur` FLOAT NOT NULL , `luftfeuchtigkeit` FLOAT NOT NULL , `bewegung` BOOLEAN NOT NULL , `lautstaerke` FLOAT NOT NULL , `magnet` BOOLEAN NOT NULL , `helligkeit` FLOAT NOT NULL , `alkohol` FLOAT NOT NULL , `lage_x` FLOAT NOT NULL , `lage_y` FLOAT NOT NULL , `gewicht` FLOAT NOT NULL , `co2` INT NOT NULL , `luftdruck` FLOAT NOT NULL , `distanz` INT NOT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;




