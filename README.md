[![IPS-Version](https://img.shields.io/badge/Symcon_Version-8.2+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)
7. [Versions-Historie](#7-versions-historie)

## 1. Funktionsumfang

Auslesen der Daten eines Solarwatt Energiemanager - diese werden auch im _Solarwatt Managerportal_ angezeigt.

## 2. Voraussetzungen

- Symcon ab Version 8.2

Hinweis: Die Statusvariablen werden ausschließlich vom Modul beschrieben; ein `SetValue()` aus eigenen Skripten auf diese Variablen ist nicht möglich (ab Version 2.0).

## 3. Installation

### a. Installation des Moduls

Im [Module Store](https://www.symcon.de/service/dokumentation/komponenten/verwaltungskonsole/module-store/) ist das Modul unter dem Suchbegriff *Solarwatt Energiemanager* zu finden.<br>
Alternativ kann das Modul über [Module Control](https://www.symcon.de/service/dokumentation/modulreferenz/module-control/) unter Angabe der URL `https://github.com/demel42/IPSymconSolarwatt.git` installiert werden.

### b. Einrichtung in IPS

Instanz *Solarwatt Energiemanager* anlegen und parametrieren.

Die Variablen für *Leistung* sollten sinnvollerweise auf Logging gestellt werden, die für *Energie* sind dann als *Zählervariablen* nutzbar.

Der Umfang der Variablen hängt von der verwendeten Hardware bzw eingebundenen Geräten ab, ich habe eine Konfiguration von PV-Modulen (_PVPlant_) mit Speicher (_BatteryFlex + _BatteryFlex ACS__); dazu gehört auch immer der _S0Counter_ (der die netzseitige Energiemessung durchführt). Der _Energiemanager_ führt die Daten zusammen (auch die wesentlichen Daten des Wechselrichters) und legt die unter dem Begriff _Location_ (aka _Standort_) ab.
Die Menge an Variablen ist teilweise nicht so einfach zuzuordnen und in der Nomenklatur auch nicht immer eindeutig - die wichtigsten Variablen - die auch im Portal verwendet werden - sind eigens im Variablennamen gekennzeichnet.

Der Abruf erfolgt rein lokal.

## 4. Funktionsreferenz

Es gibt keine öffentlichen Funktionen. Der Abruf aller Daten vom Energiemanager kann per `IPS_RequestAction(<InstanzID>, 'UpdateStatus', '')` ausgelöst werden.

## 5. Konfiguration

### Energiemanager

#### Properties

| Eigenschaft               | Typ      | Standardwert | Beschreibung |
| :------------------------ | :------  | :----------- | :----------- |
| Instanz deaktivieren      | boolean  | false        | Instanz temporär deaktivieren |
|                           |          |              | |
| Host                      | string   |              | Hostname / IP-Adresse des Energiemanagers im lokalen Netz |
|                           |          |              | |
| zusätzliche Variablen     | list     |              | Liste von optionalen Variablen |
|                           |          |              | |
| Darstellungen statt Variablenprofilen verwenden | boolean | _[1]_ | ab Symcon 9.0 _[1]_ |

_[1]_: Darstellungen statt Variablenprofilen<br>
Variablen erhalten statt der Variablenprofile eine Darstellung (_Wertanzeige_), ebenso die Variablen mit Standardprofilen (`~UnixTimestamp` als _Datum/Uhrzeit_).
Leistung und Energie werden dabei abgestuft angezeigt (W, kW, MW, GW bzw. Wh, kWh, MWh, GWh; negative Werte in roter Schrift), unabhängig davon, in welcher Einheit der Energiemanager den Wert liefert.
Bei Darstellungen legt das Modul keine Variablenprofile an; vorhandene bleiben erhalten und lassen sich im Experten-Bereich mit „Nicht mehr benutzte Variablenprofile löschen“ entfernen (nur Profile, die keine Variable mehr verwendet; Verwendung z. B. in Skripten wird nicht geprüft).
Voreinstellung: bei einer neu angelegten Instanz Darstellungen, bei bestehenden Instanzen weiterhin Variablenprofile. Eine eigene Darstellung bzw. ein eigenes Profil an einer Variable hat Vorrang.

#### Aktionen

| Bezeichnung                | Beschreibung |
| :------------------------- | :----------- |
| Status aktualisieren       |              |
| Experten-Bereich           | Variablenprofile erneut einrichten bzw. nicht mehr benutzte löschen |
| Modul-Informationen, Ressourcenverbrauch | Panel _Protokollierung und Debug_ |

### Variablenprofile

Es werden folgende Variablenprofile angelegt (nur ohne Darstellungen, s. _[1]_):
* Integer<br>
Solarwatt.Duration

* Float<br>
Solarwatt.GB,
Solarwatt.kW,
Solarwatt.kWh,
Solarwatt.Load,
Solarwatt.MB,
Solarwatt.Percent,
Solarwatt.Temperature,
Solarwatt.W,
Solarwatt.Wh

* String<br>
Solarwatt.BatteryConverterMode,
Solarwatt.PowermeterDirection

## 6. Anhang

### GUIDs
- Modul: `{CB7A9B0B-CCF1-9021-F31C-560F8F222F42}`
- Instanzen:
  - SolarwattEnergymanager: `{1F4D83D3-2A88-1CA5-B39C-CF7D616062FF}`
- Nachrichten:

### Quellen

## 7. Versions-Historie

Siehe [CHANGELOG.md](CHANGELOG.md).
