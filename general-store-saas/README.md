# StoreFlow — General Store Management (PHP MVC Frontend Starter)

A frontend-first starter for a multi-business store-management SaaS concept. It includes a public welcome page, login and signup screens, and an example business dashboard.

## Requirements

- PHP 8.1 or newer
- A web browser
- MySQL will be added when you implement the backend (not required for this UI-only starter)

## Run locally

From the project root, run:

```bash
php -S localhost:8000 -t public
```

Then open:

- `http://localhost:8000/` — welcome page
- `http://localhost:8000/login.php` — login screen
- `http://localhost:8000/signup.php` — registration screen
- `http://localhost:8000/dashboard.php` — dashboard preview

The dashboard is intentionally accessible without authentication for frontend practice. Add your session/authentication guard in `app/Controllers/DashboardController.php` when you build the backend.

## MVC structure

```text
general-store-saas/
├── app/
│   ├── Controllers/          # Request handling and page selection
│   ├── Models/               # Add PHP classes that interact with MySQL here
│   └── Views/
│       ├── layouts/           # Shared page shells
│       ├── pages/             # Home, login, signup and dashboard views
│       └── partials/          # Reusable navigation and page components
├── public/
│   ├── assets/
│   │   ├── css/style.css
│   │   └── js/script.js
│   ├── index.php              # Public welcome page
│   ├── login.php              # Login route
│   ├── signup.php             # Registration route
│   └── dashboard.php          # Dashboard route
└── README.md
```

### MVC responsibilities

- **Model:** Your future `User`, `Business`, `Product`, `Sale`, `Customer`, `Expense` and other classes will hold data-access/domain logic.
- **View:** The PHP files in `app/Views/` render the HTML interface. Keep SQL queries out of views.
- **Controller:** The classes in `app/Controllers/` decide which view to show and will later validate requests, call models and choose redirects.
- **Public entry points:** The PHP files in `public/` are the routes that a browser can access directly.

## What is already implemented

- Responsive welcome/marketing page.
- Login and signup UI.
- Business dashboard UI with sidebar navigation, summary cards, sales chart, top products and recent activity.
- Mobile sidebar toggle, password visibility toggle, demo period selector and frontend-only form feedback.
- Reusable layouts and partials.

## What is intentionally NOT implemented

This is a frontend practice starter, not a functioning SaaS backend. There is no database connection, real authentication, sessions, authorization, tenant isolation, payment processing, data persistence, or real report calculation.

The forms currently show a frontend-only message. Replace that behavior with your own POST handling. Suggested next backend steps:

1. Create a `config/database.php` PDO connection.
2. Design the database (start with `users`, `businesses`, `business_members` and `subscriptions`).
3. Implement registration and login in `AuthController` and corresponding models.
4. Hash passwords with `password_hash()` and verify with `password_verify()`.
5. Use PHP sessions and protect `dashboard.php` with an authentication check.
6. Enforce tenant ownership in every business-data query. Never trust a `tenant_id` submitted by the browser.
7. Add CSRF protection and server-side validation before accepting POST requests.

## Important product note

The long-term product concept is multi-tenant: several independent businesses use the same platform. Every business-owned record (products, sales, customers, expenses, stock movements, etc.) must be scoped to the correct business on the server. This starter only demonstrates the interface; it does not provide that security yet.
