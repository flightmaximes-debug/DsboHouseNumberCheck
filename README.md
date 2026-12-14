# Lieferadresse bei Auftragserstellung prüfen

Die Plugin-Aktion prüft die Lieferadresse neuer Standardaufträge aller Herkünfte beim Erstellen des Auftrags.

| Lieferadresse | Ergebnis |
| --- | --- |
| Packstation, Paketstation, Postfiliale oder Paketshop | **5.3 Packstation/Postfiliale**, auch bei korrekter Adresse |
| Abholstelle mit zusätzlichem Adressfehler | **5.3** mit Abholort und allen erkannten Fehlern in einer gemeinsamen internen Notiz |
| Andere Lieferadresse mit Adressfehler | **5.6** mit interner Fehlernotiz |
| Korrekte Hausadresse | Der Auftrag behält seinen Status. |

Die Erkennung nutzt die PlentyONE-Kennzeichen für Packstation und Postfiliale sowie die Felder Name 1 bis 4 und Adresse 1 bis 4 der Lieferadresse. Sie erfasst beispielsweise `DHL Packstation 123`, `Postfiliale`, `GLS Paketstation #456`, `DHL Paketshop` und `GLS ParcelShop`. Auch eindeutige Bezeichnungen wie `Paketshop` ohne Anbieterangabe zählen als Abholstelle. Ein Versandprofil allein reicht für die Erkennung nicht aus. Übermittelt ein Marktplatz nur die Hausanschrift eines Geschäfts, braucht das Plugin ein zusätzliches Merkmal zur Zuordnung.

Beispiel für die interne Notiz bei einer Packstation mit fehlender Postnummer

> Automatische Lieferadressprüfung
> - Lieferziel „Packstation“ erkannt. Bitte den Versand an die Abholstelle prüfen.
> - Für die Packstation fehlt eine gültige DHL-Postnummer. Bitte die Postnummer oder Adresse 3 prüfen.

## Adressprüfung

| Feld | Prüfung |
| --- | --- |
| Adresse 1 | Straße in einem eigenen Feld. Zusammengeführte Angaben wie `Musterstraße 12a` fallen in die Prüfung. |
| Adresse 2 | Hausnummer. `12`, `12a` und `12–14` sind gültig. `12 Hinterhaus` wird beanstandet. |
| Adresse 3 | Hier sind Zusätze wie `Hinterhaus` oder `Wohnung 3` möglich. |
| Name 1 | Maximal 40 Zeichen. Bei Privatadressen kann das Firmenfeld leer sein. Mindestens ein Empfänger- oder Firmenname muss vorhanden sein. |
| Ort, Postleitzahl und Land | Ort und Land müssen vorhanden sein. Für Deutschland sind fünf und für Österreich sowie die Schweiz vier PLZ-Ziffern erforderlich. Bei anderen Ländern prüft das Plugin das allgemeine Format einer eingetragenen Postleitzahl. |
| Packstation und Postfiliale | Für deutsche DHL-Abholadressen gehört die dreistellige Stations- oder Filialnummer in Adresse 2. Bei Packstationen ist die Postnummer als Adressoption oder in Adresse 3 erforderlich. |

Die Prüfung arbeitet mit den gespeicherten Adressfeldern. Ob die Anschrift tatsächlich existiert und zustellbar ist, lässt sich nur mit Referenzdaten prüfen. Aufträge ohne zugewiesene Lieferadresse werden übersprungen.

## Bestehenden Flow aktualisieren

Das Git-Plugin auf Branch `main` aktualisieren und das Plugin-Set erneut bereitstellen. Der bestehende Flow mit dem Auslöser **Auftrag erstellt** verwendet dieselbe Plugin-Aktion. Sie wird als **DSBO: Lieferadresse prüfen – Abholstelle 5.3, Adressfehler 5.6** angezeigt.

Für eine Erstinstallation das Repository unter **Plugins → Git** hinzufügen. Das Plugin im passenden Set installieren und bereitstellen. Im Flow Studio **Ereignisgesteuert → Auftrag erstellt → Auftragstyp Auftrag** auswählen und die Aktion unter **Plugins (Legacy)** hinzufügen. Für alle Herkünfte den Herkunftsfilter frei lassen.

[PlentyONE-Handbuch zu ereignisgesteuerten Flows](https://knowledge.plentyone.com/de-de/manual/main/automatisierung/plentyflow-studio-ereignisgesteuerten-flow-erstellen.html) · [Plugin-Aktionen im Flow Studio](https://knowledge.plentyone.com/de-de/manual/main/automatisierung/plentyflow-aktionen-verwenden.html)
