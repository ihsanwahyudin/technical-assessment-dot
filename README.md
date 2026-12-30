# E-Commerce App

**English** | [Bahasa Indonesia](README.id.md)

An admin panel with login and full CRUD for **products** and **categories**. It demonstrates one-to-one, one-to-many, and many-to-many [relations](#database-relations).

Built with Laravel 13, MySQL, Blade, and plain HTML/CSS. There is no frontend build step, so Node.js is not needed.

## Features

- Session login and logout, with "remember me" and a limit of 10 attempts per minute
- Product CRUD: list, detail, create, edit, and delete with a confirmation dialog, including categories and a specification
- Category CRUD: list with product counts, create, edit, and delete; a category that still has products cannot be deleted
- Product search by name or SKU, filter by category, and pagination
- Dashboard with totals, products per category, products per creator, and low-stock products
- Server-side validation with a clear message next to each field
- Responsive layout for desktop and mobile

## Setup

First, get the code:

```bash
git clone https://github.com/ihsanwahyudin/technical-assessment-dot.git
cd technical-assessment-dot
```

Then choose one of the two options. Both start with the same demo data.

<table>
<tr>
<th width="50%">Option 1: Docker</th>
<th width="50%">Option 2: Manual</th>
</tr>
<tr valign="top">
<td>

**You need**

- Docker with Compose v2
- About 3 GB of free disk space

</td>
<td>

**You need**

- PHP 8.3 or newer with `pdo_mysql`, `mbstring`, and `openssl`
- Composer 2
- MySQL 8 or newer

</td>
</tr>
<tr valign="top">
<td>

**Step 1.** Build and start everything

```bash
docker compose up -d --build --wait
```

This also starts MySQL, creates the application key and the tables, and loads the demo data. No `.env` file is needed.

**Step 2.** Open <http://localhost:8080> and log in with a [demo account](#demo-accounts)

</td>
<td>

**Step 1.** Install the dependencies

```bash
composer install
```

**Step 2.** Create the database in MySQL

```sql
CREATE DATABASE dot_ecommerce_db;
```

**Step 3.** Create the environment file and the key

```bash
cp .env.example .env
php artisan key:generate
```

The defaults are user `root` with an empty password at `127.0.0.1:3306`. If yours differ, change the `DB_*` values in `.env`.

**Step 4.** Create the tables and load the demo data

```bash
php artisan migrate --seed
```

**Step 5.** Start the app

```bash
php artisan serve
```

**Step 6.** Open <http://localhost:8000> and log in with a [demo account](#demo-accounts)

</td>
</tr>
</table>

### Useful Docker commands

| Task | Command |
|---|---|
| Use another port when 8080 is taken | `DOCKER_APP_PORT=8090 docker compose up -d --build --wait` |
| Show the logs | `docker compose logs -f app` |
| Run the tests | `docker compose exec app php artisan test` |
| Stop, keep the data | `docker compose down` |
| Stop and delete the data | `docker compose down -v` |

## Demo accounts

| Email | Password |
|---|---|
| `admin@example.com` | `password` |
| `staff@example.com` | `password` |

These accounts are for local use only and have the same access. Use both to see the creator of a product change.

## Dummy data

The seeder creates 2 users, 6 categories, and 25 products. Several products have more than one category. Stock, status, and specification values are generated with Faker. Running `php artisan db:seed` again does not create duplicates.

## Database relations

The product form uses all three relation types.

```text
users (1) ───< (many) products (1) ─── (1) product_specifications
                       (many)
                         │
               product_has_categories
                         │
                       (many)
                     categories
```

| Type | Relation | How it is stored | Eloquent |
|---|---|---|---|
| One to one | A product has one specification | `product_specifications.product_id`, unique | `Product::specification()` with `hasOne`, `ProductSpecification::product()` with `belongsTo` |
| One to many | A user creates many products; a product has one creator | `products.created_by` | `User::products()` with `hasMany`, `Product::creator()` with `belongsTo` |
| Many to many | A product has many categories; a category has many products | Pivot table `product_has_categories`, model `ProductHasCategory` | `Product::categories()` and `Category::products()` with `belongsToMany` |

| Table | Main columns |
|---|---|
| `products` | `id`, `created_by`, `sku` (unique), `name`, `description`, `price`, `stock`, `is_active` |
| `product_specifications` | `id`, `product_id` (unique), `brand`, `weight_grams`, `warranty_months` |
| `categories` | `id`, `name` (unique) |
| `product_has_categories` | `product_id`, `category_id` (together the primary key) |

- `created_by` always comes from the logged-in user, never from the form, and editing a product does not change it.
- A product, its categories, and its specification are saved in one transaction in `ProductController`.
- Deleting a product also deletes its specification and its category links, but not the categories.
- A category that is still used by a product cannot be deleted. The controller checks this and shows a message, and the foreign key (`ON DELETE RESTRICT`) enforces it in the database.
- Prices are stored as whole rupiah, which avoids rounding errors.

## Code structure

| Path | Purpose |
|---|---|
| `routes/web.php` | All routes; everything except login requires authentication |
| `app/Http/Controllers` | `AuthController`, `DashboardController`, `ProductController`, `CategoryController` |
| `app/Http/Requests` | Validation rules for each form |
| `app/Models` | `User`, `Product`, `ProductSpecification`, `Category`, and the pivot model `ProductHasCategory`, with their relations |
| `database/migrations`, `database/factories`, `database/seeders` | Schema and dummy data |
| `lang/en` | Success and validation messages |
| `resources/views` | Blade layout, components, and pages |
| `Dockerfile`, `compose.yaml`, `docker/` | Docker setup |
| `public/css/app.css`, `public/js/app.js` | Styling and the delete confirmation |

## Tests

```bash
php artisan test
```

The tests use an in-memory SQLite database (PHP extension `pdo_sqlite`), so they never touch your MySQL data. They cover access control, login, the CRUD flow, validation, filters, and the three relations.

## Third-party services

None. The application needs no external credentials.
