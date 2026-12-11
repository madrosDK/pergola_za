# Funktionsweise
Winter: Wärmeschutz schließt bei Innen- oder Außentemperatur unter Soll minus 0,5 °C; öffnet wenn beide über Soll plus 0,5 °C liegen. Lüftung öffnet oberhalb des zweiten Innensollwerts plus 0,5 °C; schließt unter Soll minus 0,5 °C. Wärmeschutz hat bei doppelt zugeordneten Geräten Vorrang. Sommer: Innenmarkisen zeitgesteuert auf 95 % (individuell) bzw. ganz auf. Bei binären Aktoren ist nur vollständig zu möglich.
Regen: Winter innen und Dach, Sommer alle Geräte. Nach ununterbrochener Trockenzeit vorherige Positionen wiederherstellen, anschließend Automatik. Dach im Sommer sonst nicht automatisch bewegen. Unbekannte Regenvariable wird als Regen behandelt. Bei Neustart beginnt die Trockenzeit sicherheitshalber neu. Timer 15 Sekunden, zusätzlich Variablenmeldungen. Aktorprüfung bis zu drei Versuche je Ziel, nach eingestellter Fahrzeit. Keine zentrale Routineprotokollierung; Fehler über SendDebug und Status.
Simulation: Einstellungen übernehmen, Werte wählen, Simulation starten, dann Auswerten oder Zeit vorstellen. Positionsrückmeldungen werden simuliert als sofort erreicht, sofern Versorgung EIN gewählt ist. Die Simulation ruft dieselbe Planungsfunktion auf, führt aber keine realen Aktoraktionen aus. CLI-Logiktests: php tests/logic.php. Keine Prüfung auf einer echten Symcon-Installation erfolgt.


### Antriebsliste ab v1.0.6
Alle Antriebe werden in einer Liste gepflegt. Funktion 1 (Kälteschutz), Funktion 2 (Belüftung), Sommer und Regenschutz je Saison sind unabhängig aktivierbar. Je Funktion sind eigene Zielpositionen einstellbar. Bei Doppelzuordnung hat aktiver Kälteschutz Vorrang, ansonsten Funktion 2. Alte Gruppen werden bis zum Speichern der neuen Liste übernommen.

Die Temperaturhysterese ist im Konfigurationsformular unter „Winterfunktion – Hysterese“ einstellbar (±0,1 bis ±10,0 °C, Standard ±0,5 °C). Sie gilt für alle drei Temperatursollwerte im Winter sowie für die Simulation.


### Antriebsbedienung
Je Antrieb wird eine direkt untergeordnete Dummy-Instanz mit nativen Bedienelementen erstellt. XComfort verwendet TSA_Up, TSA_Down, TSA_Stop, TSA_MoveShutter und TSA_Level. Die Rückmeldung wird zusätzlich als Link angezeigt. Die Schrift folgt der Visualisierung. Vor Fahrbefehlen wird die Versorgung geprüft.

### Fahrtrichtungsanzeige ab v1.0.13
XComfort: Öffnen und Schließen werden während einer Fahrt grün markiert. Stop wird bei Stillstand, nach Stop-Rückmeldung oder nach Ablauf der eingestellten maximalen Fahrdauer angezeigt. Die maximale Fahrdauer begrenzt hier die Anzeige, nicht die Motorlaufzeit. Ausgangsstatus und Sperrgrund werden nicht mehr verlinkt; die Aktorsicherheit bleibt unverändert.

### Sommerzeitsteuerung ab v1.0.14
Beim Aktivieren der Sommerautomatik oder Ändern der Sommerzeiten bleiben die Antriebe zunächst unverändert. Erst die nächste Schaltzeit löst die zugehörige Fahrt aus. Regenschutz bleibt sofort wirksam. Der Zeitplan wird über Mitternacht hinweg berücksichtigt. Gleiche Öffnungs- und Schließzeiten deaktivieren die Sommerzeitfahrt.
