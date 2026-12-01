# Prime Cleaners Ltd

A small, multi-page PHP 8 website for a fictional cleaning business. It demonstrates reusable PHP includes, data-driven service and team pages, server-side form validation, and a password-protected local submissions viewer.

## Project description

Prime Cleaners Ltd is a fictional local cleaning business. This site presents its services and team, accepts contact enquiries, and provides a basic password-protected page for reviewing locally stored submissions.

## Features

- Shared site configuration, header, footer, and navigation.
- Data-driven service cards and individual service detail pages.
- About page with a team roster rendered from PHP data.
- Contact form with server-side validation, sticky values, CSRF protection, and a post/redirect/get flow.
- Contact submissions appended as timestamped JSON Lines records.
- Password-protected messages page with newest-first sorting and escaped output.
- Responsive styling and accessible labels, focus states, and feedback messages.

## Tech stack

- PHP 8 (tested with PHP 8.3)
- Apache through XAMPP
- HTML5 and CSS3
- JSON Lines for local contact-form storage

## Run with XAMPP

1. Make sure the project folder is located at:

   `C:\xampp\htdocs\swd\04-php-site`

2. Open the XAMPP Control Panel and start **Apache**.
3. Visit the site:

   `http://localhost/swd/04-php-site/`

4. Open the submissions page at:

   `http://localhost/swd/04-php-site/messages.php`

5. The messages page password is configured as `$messagesPassword` in `includes/config.php`. Change the example value there for your local setup.

Contact submissions are written to `storage/messages.jsonl` when the first valid form is submitted. The `storage/.htaccess` file prevents Apache from serving files in that folder directly.

## Local-only password warning

The messages page uses one hard-coded password in `includes/config.php` so the login flow is easy to explore locally. This is not production-grade authentication: the password is stored in the application tree, is shared by everyone, and has no rate limiting or account management. A production application should use a proper authentication system, securely managed credentials, HTTPS, and appropriate access controls. The storage `.htaccess` rule also depends on Apache being configured to honor `.htaccess` files.

## Project structure

```text
04-php-site/
├── about.php
├── contact.php
├── index.php
├── messages.php
├── README.md
├── service.php
├── services.php
├── assets/
│   └── css/
│       └── style.css
├── includes/
│   ├── config.php
│   ├── data.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
└── storage/
    ├── .htaccess
    └── messages.jsonl  (created after the first valid contact submission)
```

## What I learned

- [Write one thing you learned about PHP includes or reusable templates.]
- [Write one thing you learned about arrays, loops, or data-driven pages.]
- [Write one thing you learned about validating and safely displaying form input.]
- [Write one thing you learned about sessions, CSRF tokens, or redirects.]
- [Write one thing you would improve in a future version.]
