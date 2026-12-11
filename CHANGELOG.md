## v1.0.14

- Sommerautomatik wartet beim Aktivieren auf die nächste Schaltzeit; keine nachträgliche Fahrt für bereits verstrichene Zeiten.
- Änderung der Sommerzeiten aktiviert den nächsten Schaltzeitpunkt ohne sofortige Fahrt. Regenschutz bleibt sofort wirksam.
- Planungszustand und Tests für Moduswechsel, Mitternacht und Schaltzeit ergänzt.

## v1.0.13

- Solltemperatur außen ohne Funktionszusatz.
- Ausgangsstatus und Sicherheits-/Sperrgrund aus der Antriebsanzeige entfernt; vorhandene Links werden bereinigt, Originalvariablen bleiben erhalten.
- XComfort: Bedienung zeigt Stop bzw. die Fahrtrichtung in Grün, auch bei Positionsfahrten. Rückmeldung und maximale Fahrdauer begrenzen die Anzeige.
- Separater Anzeige-Timer (1 s), Rückmeldungen über TransmitterVariable und Ausgangsstatus.

## v1.0.12

- Nicht konfigurierter Regensensor deaktiviert den Regenschutz; alte Regensperre und Regen-Snapshot werden verworfen.
- Ungültige konfigurierte Regenvariable wird als Sensorfehler angezeigt; Schutz bleibt aktiv.
- Manuelle Fahrbefehle melden Ziel und tatsächliche Rückmeldung, ohne eine erfolgreiche Fahrt vorzutäuschen.
- XComfort verwendet weiterhin die kalibrierten Fahrzeiten über TSA_MoveShutter und die ReceiverVariable.
- Leeren Regenschutzbereich aus dem Formular entfernt.

## v1.0.11

- Direkter manueller Modulaufruf aus den WebFront-Aktionsskripten.
- XComfort: externe Positionsrückmeldung sowie Ausgangsstatus und Sperrgrund anzeigen, sofern vorhanden.
- Versorgung: optionale eindeutige Schalt- und Rückmeldevariable als Rückfalllösung; keine Fahrt ohne bestätigte Versorgung.
- Leeren Visualisierungsbereich aus dem Formular entfernt.

## v1.0.10

- Native Bedienung je Antrieb in direkt untergeordneten Dummy-Instanzen statt passiver HTML-Übersicht.
- XComfort: direkte Fahrbefehle und Positionsabfrage über TSA-Schnittstelle; externe Rückmeldung verlinkt.
- Funktionsnamen bestehender Sollwertvariablen explizit aktualisiert.
- Manuelle Versorgungseinschaltung begrenzt; alte Visualisierungsobjekte bereinigt.
- Native Bedienelemente folgen dem Design der Visualisierung.

# Changelog

## v1.0.9
- Individuelle Funktionsnamen, Antriebsübersicht in Tahoma mit einstellbarer Schriftgröße, manuelle Antriebsbedienung.

## v1.0.8
- Antriebsliste: gültige leere Liste statt null, kontrolliertes Laden normalisierter Zeilen und einmalige Übernahme alter Zuordnungen.
- Fehlende oder null-Zellen werden typgerecht ergänzt.

## v1.0.7
- Temperaturhysterese im Konfigurationsformular einstellbar (0,1–10,0 °C, Standard ±0,5 °C). Gilt für beide Winterfunktionen und die Simulation.

## v1.0.6
- Gemeinsame Antriebsliste mit frei kombinierbaren Funktionen, individuellen Positionen und Regenschutz je Saison.
- Übernahme bisheriger Innen-/Außenmarkisen und Lamellendach.
- Kälteschutz hat bei Doppelzuordnung Vorrang.

# Changelog

## v1.0.5
- Unterstützungsbereich ans Ende des Konfigurationsformulars verschoben; standardmäßig ausgeklappt.
- Quellcode- und Lizenzbereich bleibt direkt darüber, standardmäßig eingeklappt.

## v1.0.4
- Weiße Ko-fi- und PayPal-Logos links in den eingebetteten Unterstützungsbadges ergänzt.

## v1.0.3
- XComfort Shutter über TSA_MoveShutter und reale Positionsvariable integriert.
- Unterstützungs- und Lizenzbadges im Formular sowie GitHub Funding ergänzt.

## v1.0.2
- Autorenangabe in den Bibliotheksmetadaten auf madrosDK korrigiert.
## 1.0.0 (Build 1)
- Erstversion mit Winter-/Sommerbetrieb, Regensperre und Positionswiederherstellung.
- Versorgungsprüfung, Aktorüberwachung, Konfigurationssimulation und CLI-Logiktests.

## v1.0.1
- Modusabhängige Sichtbarkeit.
- Aktorinstanzen mit automatischer Variablenerkennung; bisherige IDs bleiben als Fallback erhalten.
- Regenfreigabe im WebFront, separate Werte je Saison.
