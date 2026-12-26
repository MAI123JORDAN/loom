# NoteSpace

NoteSpace is a personal notes management application built with PHP, MySQL, HTML, CSS, and vanilla JavaScript. It uses a traditional MVC structure without a PHP framework.

## Requirements

- PHP 8.0 or newer with PDO and the PDO MySQL driver
- MySQL

## Project structure

- `app/controllers/` handles incoming application actions.
- `app/core/` contains shared application infrastructure such as routing and database access.
- `app/config/` stores configuration outside the public web root.
- `app/models/` is for database-related domain logic.
- `app/views/` contains HTML presentation templates.
- `public/` is the only directory that should be exposed by the web server.

## Local development

From the project root, run:

```sh
php -S localhost:8000 -t public
```

Then open <http://localhost:8000>.

Update `app/config/database.php` with local MySQL settings before using the database connection. The database itself must be created separately.
