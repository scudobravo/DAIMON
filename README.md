# DAIMON SRL - Brewery API

## Indice

* Requisiti
* Installazione
* Configurazione
* Utilizzo
* Architettura
* API Endpoints
* Test
* Docker

## Requisiti

* PHP >= 8.1
* Composer
* MySQL >= 8.0
* Docker e Docker Compose (opzionale, per setup Docker)

## Installazione

### Opzione 1: Setup locale (senza Docker)

1. **Clona il repository e installa le dipendenze**

```bash
composer install
```

2. **Copia il file di configurazione**

```bash
cp .env.example .env
```

3. **Genera la chiave dell’applicazione**

```bash
php artisan key:generate
```

4. **Configura il database nel file `.env`**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=daimon
DB_USERNAME=root
DB_PASSWORD=password
```

5. **Esegui migration e seeder**

```bash
php artisan migrate
php artisan db:seed
```

6. **Avvia il server di sviluppo**

```bash
php artisan serve
```

L’applicazione sarà disponibile su `http://localhost:8002`.

---

### Opzione 2: Setup Docker (consigliato)

1. **Avvia i container**

```bash
docker-compose up -d
```

2. **Installa le dipendenze Composer**

```bash
docker-compose exec app composer install
```

3. **Copia il file di configurazione**

```bash
cp .env.example .env
```

4. **Genera la chiave dell’applicazione**

```bash
docker-compose exec app php artisan key:generate
```

5. **Esegui migration e seeder**

```bash
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
```

6. **Accedi all’applicazione**

L’applicazione sarà disponibile su `http://localhost:8002`.

## Configurazione

### Variabili d’ambiente

Il file `.env` contiene tutte le configurazioni necessarie. Le principali sono:

```env
# Database
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=daimon
DB_USERNAME=root
DB_PASSWORD=password

# OpenBreweryDB API
OPEN_BREWERY_DB_BASE_URL=https://api.openbrewerydb.org/v1
OPEN_BREWERY_DB_TIMEOUT=10
```

### Credenziali di test

L’applicazione viene inizializzata con un utente di test:

* Username: `root`
* Password: `password`

## Utilizzo

### Frontend di test

1. Accedi all’applicazione su `http://localhost:8000` (o `http://localhost:8002` con Docker)
2. Effettua il login con le credenziali di test
3. Dopo il login viene generato un token di autenticazione
4. Clicca su “Carica Breweries” per visualizzare la lista paginata delle breweries

### API REST

#### Login

```bash
POST /api/login
Content-Type: application/json
```

```json
{
  "username": "root",
  "password": "password"
}
```

Risposta:

```json
{
  "success": true,
  "message": "Login successful",
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "username": "root",
    "name": "Root User"
  }
}
```

---

#### Recupero breweries (protetto)

```bash
GET /api/breweries?page=1&per_page=20
Authorization: Bearer {token}
```

Risposta:

```json
{
  "success": true,
  "data": [
    {
      "id": "1",
      "name": "MadTree Brewing",
      "brewery_type": "regional",
      "city": "Cincinnati",
      "state": "Ohio",
      "country": "United States"
    }
  ],
  "pagination": {
    "page": 1,
    "per_page": 20
  }
}
```

---

#### Recupero singola brewery (protetto)

```bash
GET /api/breweries/{id}
Authorization: Bearer {token}
```

---

#### Logout (protetto)

```bash
POST /api/logout
Authorization: Bearer {token}
```

## Architettura

### Pattern MVC

L’applicazione segue il pattern MVC:

* Models: `app/Models/`
* Views: `resources/views/`
* Controllers: `app/Http/Controllers/`

I controller sono volutamente sottili e gestiscono solo la parte HTTP.

### Service Layer

La logica di business è isolata nei Service:

* `AuthService`: gestione autenticazione e token
* `BreweryService`: gestione chiamate HTTP verso OpenBreweryDB

### Dependency Injection

I Service vengono iniettati nei controller tramite costruttore:

```php
public function __construct(AuthService $authService)
{
    $this->authService = $authService;
}
```

### Scelta di Laravel Sanctum

Sanctum è stato scelto al posto di JWT perché:

* È nativo di Laravel
* Richiede meno configurazione
* Gestisce in modo semplice token, revoca e sicurezza
* Riduce dipendenze esterne

### Configurazioni centralizzate

* OpenBreweryDB: `config/openbrewerydb.php`
* Sanctum: `config/sanctum.php`
* Database: `config/database.php`

Tutte le configurazioni sono sovrascrivibili tramite `.env`.

## API Endpoints

### Pubbliche

| Metodo | Endpoint     | Descrizione               |
| ------ | ------------ | ------------------------- |
| POST   | `/api/login` | Login e generazione token |

### Protette

| Metodo | Endpoint              | Descrizione               |
| ------ | --------------------- | ------------------------- |
| POST   | `/api/logout`         | Logout e revoca token     |
| GET    | `/api/breweries`      | Lista paginata breweries  |
| GET    | `/api/breweries/{id}` | Dettaglio singola brewery |

## Test

### Esecuzione test

```bash
# Con Docker
docker-compose exec app php artisan test

# Senza Docker
php artisan test
```

### Test presenti

* AuthTest: login e logout
* BreweryApiTest: test API protette
* BreweryServiceTest: test unitari del service layer

Le chiamate HTTP esterne vengono mockate per garantire test veloci e affidabili.

## Docker

### Struttura

* app: PHP 8.2 con Laravel
* nginx: web server
* mysql: database MySQL 8.0

### Comandi utili

```bash
docker-compose up -d
docker-compose down
docker-compose logs -f app
docker-compose exec app php artisan migrate
docker-compose exec app bash
```

### Volumi

* Codice sorgente montato nel container
* Volume persistente per i dati MySQL

## Note tecniche

### Gestione errori

* Log in `storage/logs/laravel.log`
* Risposte API standardizzate con `success`, `message`, `data` o `errors`

### Sicurezza

* Password hashate con bcrypt
* Token revocati al logout
* Validazione input su tutti gli endpoint
* Protezione CSRF per le route web
