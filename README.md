# 💡 Strom- & Kreditvergleichs-Portal

Dieses Projekt ist ein praxisorientiertes Fullstack-System mit **PHP (Slim Framework)** im Backend und **Go (Gin Framework)** als eigenständigen Microservice. Ziel ist es, Benutzern die Möglichkeit zu bieten, sowohl **Stromkosten zu berechnen** als auch **Kreditangebote** zu vergleichen – mit klarer Trennung der Services nach dem Microservice-Prinzip.

---

## 🚀 Projektübersicht

### 📘 Backend (PHP Slim)
- Registrierung & Login mit JWT
- Admin & Rollenverwaltung
- Ratgeberartikel-Management (`guides`)
- Formular für Stromkosten-Rechner
- Formular für Kreditvergleich
- Sendet Anfragen an die Go-API via HTTP (z. B. mit Guzzle)
- Authentifizierung via Session & Token

### 🧮 Microservice (Go Gin)
- API für Stromrechner (POST `/secure/electricity`)
- API für Kreditvergleich (POST `/secure/loan-offers`)
- JWT-Verifizierung via Secret aus MySQL-DB
- Swagger-Dokumentation
- Logging-Middleware
- Mock-Datenbank mit Kreditangeboten

---

## 🔌 Verbindung: PHP ↔ Go
Die PHP-Anwendung sendet HTTP-Anfragen mit JWT an geschützte Endpunkte der Go-API. Die Authentifizierung erfolgt durch Token-Verifikation mit individuellen `jwt_secret`-Werten je Benutzer.

```php
$goApi = new GoApiKreditService('http://localhost:8080');
$response = $goApi->sendElectricityRequest($data, $token);
```

---

## ⚙️ Warum Go als Microservice?
Go wurde bewusst für folgende Gründe gewählt:

✅ **Performance:** Go ist kompiliert, schnell und speicherfreundlich. Ideal für APIs mit hoher Parallelität.

✅ **Einfachheit:** Go bietet klaren Code ohne unnötige Komplexität.

✅ **Leichte Verteilung:** Go-Programme sind portable (1 Binary), ideal für Microservices.

✅ **Separate Zuständigkeit:** Die Go-API ist zuständig für rechenintensive Services wie Strom- oder Kreditkalkulation – entlastet das PHP-Backend.

✅ **Skalierbarkeit:** Dank der Trennung kann jeder Teil unabhängig skaliert und deployt werden.

---

## 📁 Projektstruktur (Auszug)

```text
📦 finanzcms/           → PHP Slim-Projekt
 ┣ 📂 app/
 ┃ ┣ 📂 Controller/
 ┃ ┗ 📂 Service/         → enthält z. B. GoApiStromService.php, GoApiKreditService.php
 ┗ 📂 templates/

📦 stromrechner-go/     → Go Gin Microservice
 ┣ 📂 handlers/          → enthält Handler für /electricity & /loan-offers
 ┣ 📂 middleware/
 ┣ 📂 mockapi/           → enthält Kreditangebote (loans.go)
 ┣ 📂 docs/              → von Swagger generiert
 ┗ main.go
```

---


## 🧪 Testing

- Manuell mit Postman
- Swagger UI für Go-Endpunkte: `http://localhost:8080/swagger/index.html`
- Token wird automatisch per Login generiert und mitgeschickt

---

## 🧠 Idee hinter dem Projekt

Dieses Projekt simuliert einen echten Anwendungsfall, bei dem ein zentrales CMS (PHP) verschiedene Dienste (Go) nutzt. Es ist ein Paradebeispiel für moderne Webarchitektur mit **Microservices**, **JWT-Auth**, **API-Kommunikation** und **getrennter Zuständigkeit**.

---

© Ali Zaher, 2025
