# Products API

![Laravel](https://img.shields.io/badge/Laravel-13.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)

A modern Laravel API for product management with advanced filtering, sorting, and pagination capabilities.

## Table of Contents

- [About](#about)
- [Features](#features)
- [Installation](#installation)
- [Environment Configuration](#environment-configuration)
- [API Documentation](#api-documentation)


## About

Products API is a backend service built with Laravel 13 that provides a robust RESTful API for managing products. The API supports advanced filtering, sorting, and pagination to efficiently handle product catalogs of any size.

## Features

- **RESTful API Architecture**: Clean, predictable API endpoints
- **Advanced Product Filtering**: Filter by name, price range, category, stock status, and rating
- **Flexible Sorting**: Sort by price (asc/desc), rating, or newest products
- **Pagination**: Built-in pagination with customizable page size
- **Eloquent ORM**: Leverages Laravel's powerful database abstraction
- **API Resource Management**: Proper JSON responses with consistent structure
- **Environment Configuration**: Easy setup with .env file
- **Comprehensive Testing**: Unit and feature tests included

## Installation

### Prerequisites

- PHP 8.3+
- Composer
- Database (MySQL, PostgreSQL, SQLite, or SQL Server)

### Steps

1. Clone the repository:

```bash
git clone https://github.com/your-username/products-api.git
cd products-api
```

2. Install PHP dependencies:

```bash
composer install
```

3. Create environment file:

```bash
cp .env.example .env
```

4. Generate application key:

```bash
php artisan key:generate
```

5. Run database migrations:

```bash
php artisan migrate --seed
```

## Environment Configuration

The application uses Laravel's standard environment configuration. Copy the `.env.example` file to `.env` and modify the following settings:

```env
APP_NAME=Products API
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=products
DB_USERNAME=root
DB_PASSWORD=
```

## API Documentation

The API provides endpoints for product management. All API routes are prefixed with `/api/v1/`.

### Get Filtered Products

Retrieve a list of products with optional filtering and sorting parameters.

**Endpoint**: `GET /api/v1/products`

**Query Parameters**:

| Parameter | Type | Required | Description | Example |
|-----------|------|----------|-------------|---------|
| `q` | string | No | Filter by product name | `Laptop` |
| `category_id` | integer | No | Filter by category ID | `1` |
| `price_from` | number | No | Minimum price | `100` |
| `price_to` | number | No | Maximum price | `1000` |
| `in_stock` | boolean | No | Filter by stock availability | `true` |
| `rating_from` | float | No | Minimum rating (0-5) | `4` |
| `sort` | string | No | Sort order: `price_asc`, `price_desc`, `rating_desc`, `newest` | `price_desc` |
| `per_page` | integer | No | Number of items per page (default: 20) | `10` |

**Response**:

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "name": "Laptop",
      "price": 999.99,
      "category_id": 2,
      "in_stock": 1,
      "rating": 4,
      "created_at": "2026-04-24T00:00:00.000000Z",
      "updated_at": "2026-04-24T00:00:00.000000Z",
      "category": {
        "id": 2,
        "name": "Electronics",
        "created_at": "2026-04-24T00:00:00.000000Z",
        "updated_at": "2026-04-24T00:00:00.000000Z"
      }
    }
  ],
  "first_page_url": "http://localhost/api/v1/products?page=1",
  "from": 1,
  "last_page": 1,
  "last_page_url": "http://localhost/api/v1/products?page=1",
  "links": [
    {
      "url": null,
      "label": "&laquo; Previous",
      "page": null,
      "active": false
    },
    {
      "url": "http://localhost/api/v1/products?page=1",
      "label": "1",
      "page": 1,
      "active": true
    },
    {
      "url": null,
      "label": "Next &raquo;",
      "page": null,
      "active": false
    }
  ],
  "next_page_url": null,
  "path": "http://localhost/api/v1/products",
  "per_page": 20,
  "prev_page_url": null,
  "to": 1,
  "total": 1
}
```
