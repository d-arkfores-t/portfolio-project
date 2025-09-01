# Licensing Course Management

A Laravel 8 based web application for managing licensing courses.  
This project uses **DDEV** for local development and **Laravel Mix** for asset compilation.

---

## 🚀 Getting Started

### 1. Prerequisites
Make sure you have the following installed on your host system:
- [DDEV](https://ddev.readthedocs.io/en/stable/) (>= v1.23)
- [Docker](https://docs.docker.com/get-docker/)
- [Composer](https://getcomposer.org/) (v2, though DDEV provides this inside the container)
- [Node.js](https://nodejs.org/) (v18 recommended, handled by DDEV)

---

### 2. Project Setup

Clone the repository:

```bash
git clone <repo-url>
cd Licensing-Course-Management
```

Start DDEV:

```bash
ddev start
```

Install PHP dependencies:

```bash
ddev composer install
```

Install Node dependencies:

```bash
ddev npm install
```

Copy the environment file and generate the app key:

```bash
ddev exec cp .env.example .env
ddev artisan key:generate
```

Run database migrations:

```bash
ddev artisan migrate
```

---

### 3. Asset Compilation (Laravel Mix)

Laravel Mix handles compiling your JavaScript, Vue, and SCSS/SASS.

Available npm scripts:

```bash
ddev npm run dev         # Compile assets for development
ddev npm run watch       # Recompile on file changes
ddev npm run watch-poll  # Use polling instead of filesystem events
ddev npm run hot         # Hot reloading (requires browser sync setup)
ddev npm run prod        # Compile and minify for production
```

---

### 4. Database

This project uses **MariaDB 10.4** (configured in `.ddev/config.yaml`).

Connection details inside DDEV:
- **Host:** `db`
- **User:** `db`
- **Password:** `db`
- **Database:** `db`

From the host machine, you can connect via port `32777` (as configured).

---

### 5. Useful DDEV Commands

```bash
ddev start                # Start containers
ddev stop                 # Stop containers
ddev ssh                  # Access the container shell
ddev composer <command>   # Run composer inside container
ddev artisan <command>    # Run artisan commands
ddev npm <command>        # Run npm commands
```

---

### 6. Testing

This project includes **PHPUnit** and **Paratest** for parallel testing.

Run tests with:

```bash
ddev phpunit
```

Or for parallel execution:

```bash
ddev vendor/bin/paratest
```

---

## 🛠 Tech Stack

- **Backend:** Laravel 8, PHP 8.2
- **Frontend:** Vue 2.7, Bootstrap 4, Laravel Mix (Webpack 5)
- **Database:** MariaDB 10.4
- **Dev Environment:** DDEV + Docker
- **Testing:** PHPUnit, Paratest
- **Authentication:** Laravel Passport & Sanctum

---

## 📂 Project Structure

```
├── app/                # Application logic
├── bootstrap/          # Laravel bootstrap files
├── config/             # Configuration files
├── database/           # Migrations, seeders, factories
├── public/             # Public assets (entry point)
├── resources/          # Views, SCSS, JS, Vue components
├── routes/             # Route definitions
├── storage/            # Logs, cache, uploads
├── tests/              # Test files
└── webpack.mix.js      # Laravel Mix configuration
```

---

## 📖 Additional Notes

- Error tracking via **Rollbar** (`rollbar/rollbar-laravel`).
- Activity logging with **Spatie Activitylog**.
- Supports both **Passport** and **Sanctum** for API authentication.
- Includes various Vue components for forms, validation, pagination, and UI.

---

## 🔒 License

This project is licensed under the MIT License.

