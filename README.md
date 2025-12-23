# Custom Email Marketing Platform — MVP

## 📌 Overview

This repository contains a **working MVP of a custom email marketing platform** built as part of a **24-hour technical assessment**.

The objective was not to build a production-ready Mailchimp clone, but to demonstrate:
- Strong **backend architecture**
- Clean **separation of concerns**
- **Security awareness**
- **Scalable design decisions**
- Ability to **explain technical choices clearly**

All core requirements from the assignment have been implemented within a realistic MVP scope.

---

## 🧱 Tech Stack

- **Backend:** PHP 8+, Laravel 12
- **Database:** MySQL / MariaDB
- **Frontend:** Blade templates + Tailwind CSS (CDN)
- **Architecture:** MVC + Service Layer
- **Email Provider:** Outlook (mocked, rotation logic implemented)

---

## ✨ Core Features

### 1. Lead Management
- Store leads with:
  - Name
  - Company (auto-derived from domain)
  - Website
  - Email (unique)
  - Phone (optional)
- Duplicate email protection
- Secure mass assignment handling
- Paginated lead listing

---

### 2. Web Scraping
- Scrapes **publicly available homepage HTML only**
- Extracts:
  - First visible email address
  - First visible phone number
- Uses:
  - Request timeouts
  - Simple, explainable regex
- No crawling, no JavaScript execution, no authentication bypass

> Scraping is intentionally limited for legal, ethical, and performance reasons.

---

### 3. Campaign System
- Create campaigns with:
  - Name
  - Subject
  - Body
- Campaign lifecycle:
  - `draft → sending → completed`
- Campaign sending is handled via a dedicated service layer

---

### 4. Outlook Account Rotation (Mocked)
- Multiple Outlook sender accounts
- Per-account daily send limits
- Automatic rotation when limits are reached
- Least-used account is selected first
- Graceful stop when no accounts are available

> Email sending itself is mocked, but the **rotation logic is real and production-ready**.

---

### 5. Analytics Dashboard
A lightweight analytics view showing:
- Total leads
- Total campaigns
- Campaign status breakdown
- Emails sent today (derived from Outlook account counters)

This provides immediate visibility without overengineering.

---

## 🧠 Architecture & Design Decisions

### Clean Separation of Concerns
- **Controllers**
  - Handle HTTP requests and responses only
  - No business logic
- **Services**
  - Scraping logic
  - Outlook account rotation
  - Campaign sending flow
- **Models**
  - Data access only
  - Explicit mass-assignment protection
- **Views**
  - Simple, clean Blade templates
  - Focused on usability and clarity

---

### Security Considerations
- CSRF protection enabled
- Input validation on all forms
- Mass assignment explicitly controlled via `$fillable`
- No credentials committed
- ORM usage prevents SQL injection

---

### Performance & Scalability
- Pagination for lead listing
- Database-level aggregation for analytics
- Rotation logic implemented at query level
- Architecture ready for:
  - Queues
  - Background jobs
  - Real Outlook API integration

---

## 🚀 Setup Instructions

### 1. Clone Repository
git clone https://github.com/purvesh5159/email-marketing-mvp.git
cd email-marketing-mvp

### 2. Install Dependencies
composer install

### 3. Environment Configuration

Create .env from example:

cp .env.example .env

Update database configuration:

APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=email_marketing_mvp
DB_USERNAME=root
DB_PASSWORD=

### 4. Generate Application Key
php artisan key:generate

### 5. Run Migrations & Seeders
php artisan migrate
php artisan db:seed

### 6. Start Development Server
php artisan serve


Application will be available at:

http://127.0.0.1:8000

🌐 Application Routes

1) Lead Management

** Scrape lead **
GET /leads/scrape

** View leads **
GET /leads

2) Campaigns

** List & create campaigns **
GET /campaigns

** Send campaign **
POST /campaigns/{campaign}/send

3) Analytics

** Dashboard **
GET /analytics

🔁 Outlook Account Logic (Mocked)

For MVP purposes:

-- Outlook accounts are stored locally

-- Daily limits are enforced

-- Email sending is mocked and logged

-- Rotation logic is real and production-ready


🔁 In production, this can be replaced with:

1) Outlook SMTP

2) Microsoft Graph API

3) OAuth-based account management


🔁 Assumptions & Trade-offs

-- Tailwind is loaded via CDN to reduce build complexity

-- Email sending is mocked to focus on architecture

-- Scraping is limited to homepage HTML for safety and legality

-- No background jobs used (but architecture supports it)

🧪 Testing Notes

-- Scraping works best on websites with visible email addresses in homepage HTML

-- Rotation logic can be observed by setting low daily limits

-- Logs for mock email sending can be found in:

storage/logs/laravel.log


