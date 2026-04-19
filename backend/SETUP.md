# ZCRM API — Setup Guide

## Prerequisites
- PHP 8.3+
- Composer
- MySQL 8+
- Node.js 18+ (for frontend)

---

## Step 1 — Install PHP & Composer on Windows

Open **PowerShell as Administrator** and run one of these options:

### Option A — Via Scoop (Recommended)
```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser -Force
Invoke-RestMethod -Uri https://get.scoop.sh | Invoke-Expression
scoop install php composer
```

### Option B — Via Chocolatey
```powershell
choco install php composer -y
```

### Option C — Manual
- PHP 8.3: https://windows.php.net/download/ (Thread Safe, x64)
- Composer: https://getcomposer.org/download/

After installing, enable these PHP extensions in `php.ini`:
```
extension=pdo_mysql
extension=mbstring
extension=openssl
extension=fileinfo
extension=curl
extension=zip
extension=bcmath
```

---

## Step 2 — Install Laravel Dependencies

```powershell
cd C:\Users\pc\Documents\zcrm-api
composer install
copy .env.example .env
php artisan key:generate
```

---

## Step 3 — Configure Database

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zcrm
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database in MySQL:
```sql
CREATE DATABASE zcrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## Step 4 — Run Migrations & Seed

```powershell
php artisan migrate
php artisan db:seed
php artisan storage:link
```

---

## Step 5 — Start the Server

```powershell
php artisan serve
```

API will be available at: **http://localhost:8000/api/v1**

---

## Default Credentials (after seeding)
| Role  | Email                | Password     |
|-------|----------------------|--------------|
| Admin | admin@zcrm.local     | Admin@12345  |
| Trader| trader@zcrm.local    | Trader@12345 |

---

## API Overview

### Authentication
| Method | Endpoint           | Description       |
|--------|--------------------|-------------------|
| POST   | /api/v1/login      | Login             |
| POST   | /api/v1/logout     | Logout            |
| GET    | /api/v1/me         | Get current user  |
| PATCH  | /api/v1/me/language| Update language   |

### Admin Endpoints
| Method | Endpoint                                      | Description                  |
|--------|-----------------------------------------------|------------------------------|
| GET    | /api/v1/admin/dashboard                       | Stats dashboard              |
| GET    | /api/v1/admin/traders                         | List traders                 |
| POST   | /api/v1/admin/traders                         | Create trader                |
| PATCH  | /api/v1/admin/traders/{id}/toggle-active      | Suspend/activate trader      |
| GET    | /api/v1/admin/segments                        | List trader segments         |
| POST   | /api/v1/admin/segments                        | Create segment               |
| PUT    | /api/v1/admin/segments/{id}/traders/sync      | Sync segment members         |
| GET    | /api/v1/admin/products                        | Pending products             |
| PATCH  | /api/v1/admin/products/{id}/approve           | Approve + set margin         |
| PATCH  | /api/v1/admin/products/{id}/reject            | Reject product               |
| GET    | /api/v1/admin/products/{id}/visibility        | Get visibility rules         |
| PUT    | /api/v1/admin/products/{id}/visibility        | Set visibility rules         |
| DELETE | /api/v1/admin/products/{id}/visibility        | Remove all restrictions      |
| GET    | /api/v1/admin/orders                          | All orders                   |
| PATCH  | /api/v1/admin/orders/{id}                     | Update order status          |
| PATCH  | /api/v1/admin/receipts/{id}/verify            | Verify payment receipt       |
| GET    | /api/v1/admin/services/requests               | All service requests         |
| PATCH  | /api/v1/admin/services/requests/{id}/approve  | Approve request              |

### Trader Endpoints
| Method | Endpoint                                      | Description                  |
|--------|-----------------------------------------------|------------------------------|
| GET    | /api/v1/trader/catalog                        | Browse products (filtered)   |
| GET    | /api/v1/trader/products                       | My submitted products        |
| POST   | /api/v1/trader/products                       | Submit new product           |
| POST   | /api/v1/trader/orders                         | Place purchase order         |
| POST   | /api/v1/trader/orders/{id}/receipts           | Upload payment receipt       |
| GET    | /api/v1/trader/conversations                  | Chat list                    |
| POST   | /api/v1/trader/conversations/{id}/messages    | Send message                 |
| POST   | /api/v1/trader/services/requests              | Create service request       |

---

## Product Visibility System

By default, every approved product is visible to **all** traders.

Admin can restrict visibility per product:
- **By specific trader:** Only that trader can see the product
- **By segment:** All traders in a segment see the product

```
# Set visibility for product ID 1:
PUT /api/v1/admin/products/1/visibility
{
  "trader_ids": [5, 12],
  "segment_ids": [2]
}

# Remove all restrictions:
DELETE /api/v1/admin/products/1/visibility
```

---

## Multilingual Fields

All content fields (title, description, etc.) support 3 languages:
```json
{
  "title": {
    "en": "Steel Pipe",
    "fa": "لوله فولادی",
    "ar": "أنبوب فولاذي"
  }
}
```

Set the language in the request header:
```
Accept-Language: fa
```
