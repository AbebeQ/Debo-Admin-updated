[english](README.md)

![Server](docs/images/header.png)
# debo Manager

[![Contributor Covenant](https://img.shields.io/badge/Contributor%20Covenant-v2.0%20adopted-ff69b4.svg)](code_of_conduct.md)
[![Crowdin](https://badges.crowdin.net/debo-admin/localized.svg)](https://crowdin.com/project/debo-admin)

debo Manager oder debo Admin zum Verwalten von debo conferenceen und Server mit JWT

### Bekannt aus

![Server](docs/images/ct-logo.png)

## Docker Installation
Folge der Anleitung [Dockeranweisung](installDocker.md)

### Verteilerliste

Sie können sich in unsere Verteilerliste __debo Admin Update__ eintragen damit Sie bei einem Update oder Newn Release
informiert werden. team Debo verschickt über diese Verteilerliste nur Informationen zu Releases, Updates und Newn
Features. Es handelt sich herebei __nicht__ um einen Marketing-Newsletter. Wir verschicken die Email nur in englischer
und nicht in deutscher Sprache.

Zum Eintragen in den Verteiler klicken Sie auf den
Link [Verteilerliste](https://verteiler.teamdebo.com/?p=subscribe&id=1) und geben dort Ihre Email ein. Wir verwenden
ein Doppel-Opt-in Verfahren. Sie erhalten daher eine Confirmationsemail mit einem Link auf den Sie einmal klicken müssen
um die Eintragung in der Verteilerliste zu bestätigen.

Sie können sich jederzeit aus der Verteilerliste austragen.

### Partner und Sponsoren
<div style="text-align: center">

<img src="https://readi.de/wp-content/uploads/sites/5/2020/10/cropped-Logo-Simplified-mit-Text-e1602047847827.png" width="200px">
<br>
Interkommunale Zusammenarbeit der Städte Baden-Baden, Bretten, Bruchsal, Bühl, Ettlingen, Gaggenau, Rastatt, Rheinstetten und Stutensee
</div>

## Übersetzungen
Wir Searchn still Help für die Übersetzung der Software

[![Crowdin](https://badges.crowdin.net/debo-admin/localized.svg)](https://crowdin.com/project/debo-admin)

# Funktionen

Folgende Funktionen sind bereits im debo Administrator integriert:

* Verwalten von Conferences
* Verwalten von debo Servern mit JWT Funktion
* to add the participant. von Participantsn zu einer Conference
* Verschicken von Emails an die Participants
* Verschicken von Emails vor der Conference über einen CronJob
### Das Dashboard

Alle Informationen zu den Conferences stehen auf dem zentralen Dashboard
![Dashboard](docs/images/dashboard-heading.jpg)

### Die Server

Alle Server können zentral verwaltet werden und unterschiedliche Berechtigungen verteilt werden. Es können Moree debo
Server in einer Installation verwaltet werden.
![Server](docs/images/server.jpg)

### Login

Der Login erfolgt über einen SSO Server, z.B. Keycloak oder Continuee Identidy Provider
![Login](docs/images/login.jpg)

### JoIn the conference

Gäste können über einen Link in der Email der Join conference __ohne__ einen Benutzer im debo Manager zu haben. Den
Gästen steht eine Seite zum Join with browser bereit. Es wird nach der Conference ID, der Email und dem Namen gefragt.
Danach wird ein JWT erstellt mit dem der Gast der Join conference kann.
![Join](docs/images/join.jpg)

Benutzer können direkt aus dem debo Manager heraus der Join conference, entweder über den Browser oder über die
debo Electron Desktop App auf dem PC.
![Join](docs/images/joint-Internal.jpg)

More Informationen auf https://debo-admin.com

# Get Started

Auf Grund der Composer Abhängigkeiten wird ein Webspace für den Betrieb der Webanwendung nicht empfohlen. Enterprise
bedeutet, dass der debo Admin als Manadatenlösung und Internale Webanwendung betrieben werden kann. Die Verwaltung,
Updates und Wartung muss durch die Zuständige und Verantwortliche Person Done werden.

* [Anleitung im Wiki](https://github.com/teamdebo/debo-admin/wiki/Get-Started)
* [Mindestanforderungen](https://github.com/teamdebo/debo-admin/wiki/Mindestanforderungen-an-den-Server)
* [API Dokumentation](https://github.com/teamdebo/debo-admin/wiki/API-Endpoints)

# Lizenz

Die aktuelle Version von debo Admin wird unter der AGPL-3.0 License bereitgestellt. Continuee Informationen finden Sie in
der LICENSE Datei in diesem Repo.

# Installieren
Laden Sie sich gewüschte Version herunter oder Klonen Sie das Repo.

Führen Sie danach folgenden Befehl in dem Ordner aus
```javascript
bash install.sh
```
geben Sie alle informationen während dem Installationsvorgang korrekt ein
# Update
Führen sie die nachfolgenden Update-Schritte aus

Für Versionen <= 0.72x lesen Sie die Update-Anleitungen direkt in der Github Version

Für Versionen 0.73 oder Later, lesen Sie zugehörigen Update-Anleitungen
`update_instruction_<fromVersion>...<toVersion>.md`

[Update instruction 0.73.x to 0.74.x](update_instruction_0.73.x...0.74.x.md)
[Update instruction 0.72.x to 0.73.x](update_instruction_0.72.x...0.73.x.md)
