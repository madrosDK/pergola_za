# Konfiguration
1. Bibliothek in IP-Symcon installieren, Instanz Pergola anlegen. Modus zunächst Aus lassen.
2. Versorgung: boolesche Aktionsvariable und möglichst echte Rückmeldung wählen. Versorgung wird nie ausgeschaltet. Vor jeder Fahrt wird EIN geprüft. Vorlauf standardmäßig 2 Sekunden.
3. Temperaturvariablen in °C, Regen als Boolean (true = Regen, optional invertierbar).
4. Innen-/Außenmarkisen in Listen hinzufügen. Jede Aktionsvariable nur einmal verwenden. Rückmeldung möglichst tatsächliche Position; ohne separate Rückmeldung wird Aktionsvariable gelesen. Positionen 0–100; bei boolescher Auf/Zu-Steuerung 0/1 verwenden, Richtung entsprechend konfigurieren. Innen Süd: Wärmeschutz ja, Lüftung nein. Übrige Innenmarkisen Lüftung ja; Außenmarkisen Wärmeschutz ja. Sommerzeit bei Innenmarkisen aktivieren. Lamellendach separat zuordnen.
5. Regenfreigabe in 15-Minuten-Schritten je Modus. Einstellungen übernehmen.
6. Sollwerte und Zeiten in der Visualisierung einstellen. Simulation vor Aktivierung durchführen. Im Modus Aus werden keine neuen Befehle gesendet.

Keine Windschutzfunktion; vorhandene hardwareseitige Schutzfunktionen und Herstellergrenzen müssen unabhängig erhalten bleiben. Aktionsvariable muss RequestAction unterstützen. Bei reinen Impuls-/Tasteraktoren ist ein vorgeschalteter Adapter für Zielzustände notwendig.

## Ab v1.0.1
Aktorinstanzen auswählen. Eindeutige schaltbare Boolean-Statusvariablen oder numerische Positionsvariablen werden erkannt. Mehrdeutige Instanzen werden nicht angesteuert. Für reine Fahrbefehlsaktoren ohne Positionsrückmeldung ist eine Shutter-Control-Instanz mit Position erforderlich. Regenfreigabe im WebFront je Saison in 15-Minuten-Schritten. Alte Variablenzuordnungen bleiben bis zur Auswahl einer Instanz erhalten.

## XComfort Shutter
Für positionsgenaue XComfort-Antriebe die Bibliothek https://github.com/madrosDK/ShutterActuator_xcomfort installieren und die kalibrierte xcomfort shutter-Instanz wählen. Nur Auf/Zu deaktivieren. Die tatsächliche ReceiverVariable wird als Rückmeldung verwendet, nicht die symbolische Position. Offen, geschlossen und Sommerposition pro Markise einstellen. Regen verwendet die konfigurierte geschlossene Position. Shelly bleibt unabhängig nutzbar.

## Quellcode, Lizenz und Unterstützung
Am Ende des Formulars befindet sich der standardmäßig eingeklappte Bereich „Quellcode und Lizenz ...“, gefolgt von „Entwicklung unterstützen ...“ (standardmäßig ausgeklappt) mit Ko-fi- und PayPal-Badges.


### Antriebsliste ab v1.0.6
Alle Antriebe werden in einer Liste gepflegt. Funktion 1 (Kälteschutz), Funktion 2 (Belüftung), Sommer und Regenschutz je Saison sind unabhängig aktivierbar. Je Funktion sind eigene Zielpositionen einstellbar. Bei Doppelzuordnung hat aktiver Kälteschutz Vorrang, ansonsten Funktion 2. Alte Gruppen werden bis zum Speichern der neuen Liste übernommen.

Die Temperaturhysterese ist im Konfigurationsformular unter „Winterfunktion – Hysterese“ einstellbar (±0,1 bis ±10,0 °C, Standard ±0,5 °C). Sie gilt für alle drei Temperatursollwerte im Winter sowie für die Simulation.


### Antriebsbedienung
Je Antrieb wird eine direkt untergeordnete Dummy-Instanz mit nativen Bedienelementen erstellt. XComfort verwendet TSA_Up, TSA_Down, TSA_Stop, TSA_MoveShutter und TSA_Level. Die Rückmeldung wird zusätzlich als Link angezeigt. Die Schrift folgt der Visualisierung. Vor Fahrbefehlen wird die Versorgung geprüft.

### Regen und manuelle Fahrt ab v1.0.12
Ohne zugeordneten Regensensor ist der Regenschutz deaktiviert; die vorherige Regensperre wird verworfen. Bei einer zugeordneten, aber ungültigen Regenvariable bleibt der Schutz aktiv und der Fehler wird angezeigt. Bei XComfort wird die kalibrierte Fahrzeit durch TSA_MoveShutter berechnet. Die angezeigte Istposition ist die ReceiverVariable. Eine hardwareseitige Windsperre wird nicht aufgehoben.

### Fahrtrichtungsanzeige ab v1.0.13
XComfort: Öffnen und Schließen werden während einer Fahrt grün markiert. Stop wird bei Stillstand, nach Stop-Rückmeldung oder nach Ablauf der eingestellten maximalen Fahrdauer angezeigt. Die maximale Fahrdauer begrenzt hier die Anzeige, nicht die Motorlaufzeit. Ausgangsstatus und Sperrgrund werden nicht mehr verlinkt; die Aktorsicherheit bleibt unverändert.

### Sommerzeitsteuerung ab v1.0.14
Beim Aktivieren der Sommerautomatik oder Ändern der Sommerzeiten bleiben die Antriebe zunächst unverändert. Erst die nächste Schaltzeit löst die zugehörige Fahrt aus. Regenschutz bleibt sofort wirksam. Der Zeitplan wird über Mitternacht hinweg berücksichtigt. Gleiche Öffnungs- und Schließzeiten deaktivieren die Sommerzeitfahrt.
