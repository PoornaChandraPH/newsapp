# NewsApp

## Student details

- **Name:** Poorna Chandra P H
- **Register number:** 24UG00368
- **Course:** ECS303 — Web Technologies (B.Tech. CSE, Semester V)
- **School:** School of Engineering, Chanakya University
- **Faculty / Course Coordinator:** Ganesh H S (`ganesh.vf@chanakyauniversity.edu.in`)

## Project overview

NewsApp is a small PHP news website that displays articles from a MySQL database. Visitors can browse articles, open a full article, view news by category, and search for matching stories. An admin page provides basic article management.

The application uses plain PHP with MySQLi for database access. Bootstrap is loaded from a CDN for the page layout and styling.

## Technologies

- PHP
- MySQL / MariaDB
- XAMPP (Apache and MySQL)
- HTML and Bootstrap 5

## Main features

- Home page listing the latest articles
- Article detail pages
- Technology, Sports, and Health category pages
- Search by article title, content, or category
- Admin login and dashboard
- Add, edit, and delete articles

## Pages

| File | Purpose |
|---|---|
| `index.php` | Lists articles on the home page |
| `article.php?id={id}` | Shows a selected article |
| `category.php?name={category}` | Lists articles in a category |
| `search.php?q={word}` | Searches article titles, content, and categories |
| `login.php` | Admin login page |
| `admin.php` | Admin dashboard and article list |
| `add.php` | Adds an article (login required) |
| `edit.php?id={id}` | Edits an article (login required) |
| `db.php` | MySQL database connection |

## Database setup

The application expects a database named `newsapp_db` and an `articles` table with these columns. In phpMyAdmin, select the SQL tab and run:

```sql
CREATE DATABASE IF NOT EXISTS newsapp_db;
USE newsapp_db;

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    content TEXT NOT NULL
);
```

The database connection in `db.php` uses the default XAMPP MySQL account (`root` with no password). If your local MySQL settings are different, update the connection values in that file.

## Run locally with XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Keep the project folder inside `C:\xampp\htdocs\newsapp`.
3. Create the `newsapp_db` database and `articles` table using the SQL above.
4. Open [http://localhost/newsapp/](http://localhost/newsapp/) in your browser.

To manage articles, open the **Login** link and sign in with the demo credentials below. The login is hard-coded for this basic project; do not use these credentials on a public server.

## Demo admin login

- **Username:** `admin`
- **Password:** `password123`

## Project structure

```text
newsapp/
  add.php         Add an article
  admin.php       Admin dashboard
  article.php     Article details
  category.php    Category listing
  db.php          MySQL connection
  edit.php        Edit an article
  index.php       Home page
  login.php       Admin login
  search.php      Search results
  README.md       Project information and setup
```
