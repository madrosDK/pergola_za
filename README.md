# Belüftungssteuerung Pergola
IP-Symcon PHP-Modul, Repository `pergola_za`. Sommer-/Winterautomatik, Regenschutz, Versorgungsüberwachung und Simulation. Installationsordner enthält library.json direkt. Siehe docs/Konfiguration.md und docs/Wiki.md.

## Unterstützung
[![Ko-fi](https://img.shields.io/badge/Ko--fi-Unterstützen-FF5E5B?style=for-the-badge&logo=ko-fi&logoColor=white)](https://ko-fi.com/madrosdk) [![PayPal](https://img.shields.io/badge/PayPal-Unterstützen-003087?style=for-the-badge&logo=paypal&logoColor=white)](https://paypal.me/madrosdk)

## Lizenz
Autor: madrosDK. [CC BY-NC-SA 4.0](https://creativecommons.org/licenses/by-nc-sa/4.0/). Nicht kommerzielle Nutzung kostenlos.


### Antriebsliste ab v1.0.6
Alle Antriebe werden in einer Liste gepflegt. Funktion 1 (Kälteschutz), Funktion 2 (Belüftung), Sommer und Regenschutz je Saison sind unabhängig aktivierbar. Je Funktion sind eigene Zielpositionen einstellbar. Bei Doppelzuordnung hat aktiver Kälteschutz Vorrang, ansonsten Funktion 2. Alte Gruppen werden bis zum Speichern der neuen Liste übernommen.

Die Temperaturhysterese ist im Konfigurationsformular unter „Winterfunktion – Hysterese“ einstellbar (±0,1 bis ±10,0 °C, Standard ±0,5 °C). Sie gilt für alle drei Temperatursollwerte im Winter sowie für die Simulation.

### Visualisierung
Native WebFront-Bedienelemente verwenden das WebFront-Design. Funktionsnamen sind im Formular einstellbar.


### Antriebsbedienung
Je Antrieb wird eine direkt untergeordnete Dummy-Instanz mit nativen Bedienelementen erstellt. XComfort verwendet TSA_Up, TSA_Down, TSA_Stop, TSA_MoveShutter und TSA_Level. Die Rückmeldung wird zusätzlich als Link angezeigt. Die Schrift folgt der Visualisierung. Vor Fahrbefehlen wird die Versorgung geprüft.

### Fahrtrichtungsanzeige ab v1.0.13
XComfort: Öffnen und Schließen werden während einer Fahrt grün markiert. Stop wird bei Stillstand, nach Stop-Rückmeldung oder nach Ablauf der eingestellten maximalen Fahrdauer angezeigt. Die maximale Fahrdauer begrenzt hier die Anzeige, nicht die Motorlaufzeit. Ausgangsstatus und Sperrgrund werden nicht mehr verlinkt; die Aktorsicherheit bleibt unverändert.

### Sommerzeitsteuerung ab v1.0.14
Beim Aktivieren der Sommerautomatik oder Ändern der Sommerzeiten bleiben die Antriebe zunächst unverändert. Erst die nächste Schaltzeit löst die zugehörige Fahrt aus. Regenschutz bleibt sofort wirksam. Der Zeitplan wird über Mitternacht hinweg berücksichtigt. Gleiche Öffnungs- und Schließzeiten deaktivieren die Sommerzeitfahrt.
