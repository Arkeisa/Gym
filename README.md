# Tatilat Supermarket API

A RESTful backend API for the Tatilat Supermarket e-commerce platform. This is an API-only backend built with Laravel 9, designed to serve any frontend client (web, mobile, or desktop).

## Tech Stack

- **Framework:** Laravel 9
- **Language:** PHP 8.0+
- **Authentication:** Laravel Sanctum (token-based)
- **Database:** MySQL
- **CORS:** fruitcake/laravel-cors
- **Calendar:** morilog/jalali (Jalali/Persian date support)

## Requirements

- PHP 8.0 or higher
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Node.js & npm (only if building frontend assets, not required for API)

## Installation

```bash
# Clone the repository
git clone <repository-url>
cd Gym

# Install PHP dependencies
composer install

# Set up environment
cp .env.example .env
php artisan key:generate
```

## Environment Setup

Edit `.env` and configure the following:

```env
APP_NAME="Tatilat Supermarket"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tatilat
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="no-reply@tatilat.ir"
MAIL_FROM_NAME="${APP_NAME}"
```

## Database Setup

```bash
# Create the database (MySQL)
mysql -u root -e "CREATE DATABASE tatilat"

# Run all migrations
php artisan migrate

# (Optional) Seed the database
php artisan db:seed
```

## Running the Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`.

### Production Deployment

For production, use a web server like Nginx or Apache with the document root pointed at the `public/` directory. Ensure:

- `APP_ENV=production` and `APP_DEBUG=false` in `.env`
- Run `php artisan config:cache` and `php artisan route:cache`
- Set up proper file permissions for `storage/` and `bootstrap/cache/`
- Run `php artisan storage:link` for file access

## API Documentation

Full API documentation is available in [API.md](API.md).

### Quick Start

```bash
# Health check
curl http://localhost:8000/api/health

# Register
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","lastname":"User","email":"test@example.com","phone":"09121234567","password":"secret123","password_confirmation":"secret123"}'

# Login (use the token from register response)
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"secret123"}'

# Browse products (authenticated)
curl http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer {token}"
```

## Frontend Connection Examples

### React / Next.js

```javascript
const API_BASE = "http://localhost:8000/api";

// Login
const login = async (email, password) => {
  const res = await fetch(`${API_BASE}/v1/auth/login`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ email, password }),
  });
  const { data } = await res.json();
  // Store data.token in state or localStorage
  return data.token;
};

// Authenticated request
const fetchProducts = async (token) => {
  const res = await fetch(`${API_BASE}/v1/products`, {
    headers: { Authorization: `Bearer ${token}` },
  });
  return res.json();
};
```

### Vue.js

```javascript
import axios from "axios";

const api = axios.create({
  baseURL: "http://localhost:8000/api",
});

// Set token after login
const setToken = (token) => {
  api.defaults.headers.common["Authorization"] = `Bearer ${token}`;
};

// Login
const login = async (email, password) => {
  const { data } = await api.post("/v1/auth/login", { email, password });
  setToken(data.data.token);
  return data.data;
};

// Fetch products
const getProducts = () => api.get("/v1/products");
```

### Flutter (Dart)

```dart
import 'dart:convert';
import 'package:http/http.dart' as http;

const String baseUrl = 'http://localhost:8000/api';

// Login
Future<String?> login(String email, String password) async {
  final response = await http.post(
    Uri.parse('$baseUrl/v1/auth/login'),
    headers: {'Content-Type': 'application/json'},
    body: jsonEncode({'email': email, 'password': password}),
  );
  final body = jsonDecode(response.body);
  if (body['success']) return body['data']['token'];
  return null;
}

// Authenticated request
Future<List> getProducts(String token) async {
  final response = await http.get(
    Uri.parse('$baseUrl/v1/products'),
    headers: {'Authorization': 'Bearer $token'},
  );
  return jsonDecode(response.body)['data']['data'];
}
```

### Axios (Generic HTTP Client)

```javascript
import axios from "axios";

const api = axios.create({
  baseURL: "http://localhost:8000/api",
  headers: { "Content-Type": "application/json" },
});

// Request interceptor to attach token
api.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Response interceptor for error handling
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem("token");
      window.location.href = "/login";
    }
    return Promise.reject(error);
  }
);

export default api;
```

## Architecture

See [BACKEND_ARCHITECTURE.md](BACKEND_ARCHITECTURE.md) for detailed architecture documentation.

## Additional Documentation

- [API.md](API.md) - Complete API reference with all endpoints
- [BACKEND_ARCHITECTURE.md](BACKEND_ARCHITECTURE.md) - System architecture and design decisions
- [VALIDATION.md](VALIDATION.md) - Refactoring validation results and known limitations
- [REMOVED_FRONTEND_FILES.md](REMOVED_FRONTEND_FILES.md) - Record of removed frontend files

## License

MIT License.
