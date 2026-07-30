# AI Contact Form

A web application with an AI-powered contact form.

The user submits a request through the form, after which the system:

- receives and validates the submitted data;
- stores request information in logs;
- sends the request to an AI model to generate a personalized reply;
- sends a notification email to the administrator;
- sends an AI-generated confirmation email to the user.

---

# Project Setup

## Requirements

To run the project, you need:

- PHP >= 8.2
- Composer
- Node.js >= 18
- npm
- Laravel
- SMTP service for email delivery (Mailtrap is used)

---

## Installation

Clone the repository:

```bash
git clone <repository-url>

cd project-name

Install PHP dependencies:
composer install

Install frontend dependencies:
npm install

Create environment file:
cp .env.example .env

Generate application key:
php artisan key:generate
```

# Environment Configuration
Application settings
`APP_NAME="AI Contact Form"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost`

Mail configuration
The project uses SMTP Mailtrap:

`MAIL_MAILER=smtp`
`MAIL_HOST=sandbox.smtp.mailtrap.io`
`MAIL_PORT=2525`
`MAIL_USERNAME=MAILTRAP_USERNAME`
`MAIL_PASSWORD=MAILTRAP_PASSWORD`
`MAIL_ENCRYPTION=tls`
`MAIL_FROM_ADDRESS=noreply@example.com`
`MAIL_FROM_NAME="AI Contact Form"`
`MAIL_ADMIN=admin@example.com`

AI configuration
The project uses Groq API:
`AI configuration
The project uses Groq API:`

Clear Laravel configuration cache:
`php artisan optimize:clear`

Running the project
Start Laravel server:
`php artisan serve`

Start frontend development server:
`npm run dev`



## Technology Stack
# Backend
Used technologies:
PHP 8.2
Laravel 11
Laravel HTTP Client
Laravel Mail
Laravel Validation
Laravel Logging

# Frontend
Used technologies:
JavaScript ES6+
Fetch API
FormData API
Vite

# AI Integration
The project uses:
Groq API
LLM model llama-3.1-8b-instant

AI is used for:
analyzing customer messages;
generating short personalized responses;
automating the first customer interaction.

# Email System
Used technologies:
Laravel Mail
SMTP Mailtrap

Purpose:
sending notifications to administrators;
sending confirmation emails to customers.
