# Custom Email Marketing Platform (MVP)

## Overview
This project is a **working MVP of a custom email marketing platform** built as part of a 24-hour technical assessment.

The application demonstrates:
- Lead scraping and management
- Campaign creation and sending
- Outlook account rotation logic (mocked)
- Basic analytics and reporting
- Clean architecture, security awareness, and scalability-ready design

The goal was to balance **speed of delivery** with **senior-level engineering practices**.

---

## Tech Stack
- **Backend:** PHP 8+, Laravel 12
- **Database:** MySQL / MariaDB
- **Frontend:** Blade + Tailwind (CDN)
- **Architecture:** MVC + Service Layer
- **Email Sending:** Mocked (Outlook rotation logic implemented)

---

## Core Features (MVP Scope)

### 1. Lead Management
- Store leads with:
  - Name
  - Company (auto-derived)
  - Website
  - Email
  - Phone
- Duplicate email protection
- Secure mass-assignment handling

### 2. Web Scraping
- Scrapes **publicly available** website HTML
- Extracts first visible email and phone number
- Uses timeouts and safe regex
- No crawling, no authentication bypass

### 3. Campaign System
- Create campaigns (subject + body)
- Send campaigns to all leads
- Campaign lifecycle:
  - `draft → sending → completed`

### 4. Outlook Account Rotation (Mocked)
- Multiple Outlook accounts
- Daily send limits per account
- Automatic rotation when limits are reached
- Clean service-based architecture (ready for real Outlook API)

### 5. Analytics Dashboard
- Total leads
- Total campaigns
- Campaign status breakdown
- Emails sent today (based on Outlook account counters)

---

## Architecture & Design Decisions

### Clean Separation of Concerns
- **Controllers:** Thin, request/response only
- **Services:** Business logic (scraping, rotation, sending)
- **Models:** Data access with mass-assignment protection
- **Views:** Simple, clean Blade templates

### Security Awareness
- CSRF protection enabled
- Input validation on all forms
- Mass assignment explicitly controlled
- No sensitive credentials committed

### Performance & Scalability
- Pagination for lead listing
- Efficient database aggregation for analytics
- Rotation logic implemented at query level
- Ready for async jobs / queues

---

## Setup Instructions

### 1. Clone Repository
```bash
git clone https://github.com/purvesh5159/email-marketing-mvp.git
cd email-marketing-mvp
2. Install Dependencies
bash
Copy code
composer install
3. Environment Configuration
Create .env from example:

bash
Copy code
cp .env.example .env
Update database settings in .env:

env
Copy code
APP_URL=http://localhost


DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=email_marketing_mvp
DB_USERNAME=root
DB_PASSWORD=
4. Generate App Key
bash
Copy code
php artisan key:generate
5. Run Migrations & Seeders
bash
Copy code
php artisan migrate
php artisan db:seed
6. Start Server
bash
Copy code
php artisan serve
Application will be available at:

cpp
Copy code
http://127.0.0.1:8000
Application Routes
Lead Management
Scrape lead:
GET /leads/scrape

View leads:
GET /leads

Campaigns
Campaign list & create:
GET /campaigns

Send campaign:
POST /campaigns/{campaign}/send

Analytics
Dashboard:
GET /analytics

Outlook Account Logic (Mocked)
For MVP purposes:

Outlook accounts are stored locally

Daily limits are enforced

Email sending is mocked and logged

Rotation logic is real and production-ready

In production, this can be replaced with:

Outlook SMTP

Microsoft Graph API

OAuth-based account management

Assumptions & Trade-offs
Tailwind is loaded via CDN to reduce build complexity

Email sending is mocked to focus on architecture

Scraping is limited to homepage HTML for safety and legality

No background jobs used (but architecture supports it)