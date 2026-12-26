# StoreFlow — Simple PHP MVC Frontend

A beginner-friendly frontend starter for the general store management SaaS idea. It contains only four website pages:

- `index.php` — welcome page
- `login.php` — login form
- `signup.php` — account and business registration form
- `dashboard.php` — sample business dashboard

The visual interface is prepared. You will implement the PHP and MySQL backend yourself.

## Run the project

Requirements: PHP 8.0+ and a browser. MySQL is not needed until you begin backend development.

Open a terminal in the project folder and run:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000`.

## Simple MVC structure

```text
storeflow-simple/
├── index.php                 # Welcome page entry point
├── login.php                 # Login page entry point
├── signup.php                # Signup page entry point
├── dashboard.php             # Dashboard page entry point
├── app/
│   ├── controllers/
│   │   └── PageController.php
│   ├── models/                # Add your PHP model classes here
│   └── views/
│       ├── index.php
│       ├── login.php
│       ├── signup.php
│       └── dashboard.php
├── assets/
│   ├── style.css
│   └── script.js
└── README.md
```

## How MVC works here

1. **Entry point:** When someone opens `login.php`, that file creates the controller and calls its `login()` method.
2. **Controller:** `PageController.php` chooses which view to display. Later, you will add request handling, validation, sessions and redirects here.
3. **View:** Files in `app/views/` contain the HTML and PHP needed to display each page.
4. **Model:** The `app/models/` folder is where you will create classes that work with MySQL, such as `User`, `Business` and `Product`.

## Page navigation

- The welcome page's **Sign in** links open `login.php`.
- The welcome page's **Start free trial** links open `signup.php`.
- The login page links to signup, and signup links back to login.
- The dashboard is a sample preview and is currently accessible without signing in. Add a session check later.

## Your backend tasks

The login and signup forms already use `method="POST"` and have useful input `name` attributes. They do not yet save or check accounts.

A sensible learning order:

1. Create a MySQL database and a PDO connection.
2. Create a `users` table.
3. Process the signup form and save a user with `password_hash()`.
4. Process the login form and verify the password with `password_verify()`.
5. Start a PHP session after successful login.
6. Protect `dashboard.php` and redirect guests to `login.php`.

The dashboard numbers are sample data. There is no database connection, authentication, session handling, tenant isolation or real report calculation yet.
