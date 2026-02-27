# Voltedge Website - Local Development Setup

This guide explains how to run the **Voltedge WordPress project** locally on Windows, macOS, or Linux.

---

## 1. Clone the Repository

```bash
git clone <repository_url>
cd voltedge-website
```

## 2. Install PHP & MySQL

Choose the setup instructions for your operating system:

### Windows (with XAMPP)

1. Download and install [XAMPP](https://www.apachefriends.org/)
2. Run the XAMPP Control Panel
3. Start **Apache** and **MySQL**
4. PHP and MySQL will be available at:
   - `C:\xampp\php` (PHP executable)
   - `C:\xampp\mysql` (MySQL executable)

Verify installation:

```cmd
C:\xampp\php\php.exe -v
C:\xampp\mysql\bin\mysql.exe -V
```

### macOS

Install using [Homebrew](https://brew.sh/):

```bash
brew install php mysql
```

Verify installation:

```bash
php -v
mysql -V
```

### Linux (Ubuntu/Debian)

```bash
sudo apt update
sudo apt install php php-mysql mysql-server
```

Verify installation:

```bash
php -v
mysql -V
```

For Fedora/CentOS:

```bash
sudo dnf install php php-mysql mysql-server
```

## 3. Create the Database

### macOS & Linux

Login to MySQL:

```bash
mysql -u root -p
```

Create the database:

```sql
CREATE DATABASE voltedge_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
EXIT;
```

### Windows (XAMPP)

Open Command Prompt and navigate to the MySQL directory:

```cmd
cd C:\xampp\mysql\bin
mysql -u root
```

Create the database:

```sql
CREATE DATABASE voltedge_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
EXIT;
```

Use your MySQL username and password for local setup. (Default XAMPP user is `root` with no password.)

## 4. Configure wp-config.php

### All Platforms


Update the database credentials in `wp-config.php`:

```php
define( 'DB_NAME', 'voltedge_db' );
define( 'DB_USER', 'root' );           // Your MySQL username
define( 'DB_PASSWORD', '' );           // Your MySQL password (XAMPP default is empty)
define( 'DB_HOST', 'localhost' );
```

> **Note:** Do not push your local `wp-config.php` to Git — it's gitignored to avoid conflicts.

Ensure authentication keys & salts are set. You can generate fresh ones here:
https://api.wordpress.org/secret-key/1.1/salt/

## 5. Install Node.js & Dependencies (for theme development)

### Windows

1. Download and install [Node.js](https://nodejs.org/) (LTS recommended)
2. Verify installation:

```cmd
node -v
npm -v
```

3. Navigate to the theme folder:

```cmd
cd wp-content\themes\my-theme
npm install
```

4. Start Vite development server:

```cmd
npm run dev
```

### macOS & Linux

Navigate to the WordPress theme folder:

```bash
cd wp-content/themes/my-theme
npm install
```

Start Vite development server (for hot-reload JS/CSS):

```bash
npm run dev
```

## 7. Start Local WordPress Server

### macOS & Linux

From the project root:

```bash
php -S localhost:8000
```

Visit in your browser:

- **Local site:** http://localhost:8000
- **Admin dashboard:** http://localhost:8000/wp-admin

### Windows

#### Option 1: Using XAMPP (Recommended)

1. Place your project in `C:\xampp\htdocs\voltedge-website`
2. Start Apache in XAMPP Control Panel
3. Visit in your browser:
   - **Local site:** http://localhost/voltedge-website
   - **Admin dashboard:** http://localhost/voltedge-website/wp-admin

#### Option 2: Using PHP Built-in Server

Open Command Prompt and navigate to the project root:

```cmd
cd C:\path\to\voltedge-website
C:\xampp\php\php.exe -S localhost:8000
```

Visit in your browser:

- **Local site:** http://localhost:8000
- **Admin dashboard:** http://localhost:8000/wp-admin

## 8. Development Notes

- Local changes to `wp-config.php` are ignored by Git to avoid breaking other developers' environments
- Use Vite dev server for hot-reloading JS/CSS
- Make sure your database name and credentials match your local setup

## References

- [WordPress Local Development](https://developer.wordpress.org/)
- [Vite Documentation](https://vitejs.dev/)
