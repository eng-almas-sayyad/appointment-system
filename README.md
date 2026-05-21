# Appointment Booking System

## Project Overview

This project is a Laravel-based Appointment Booking System where patients can:

* View doctor availability slots
* Book appointments
* Receive appointment reference numbers
* Cancel appointments
* Reschedule appointments
* Receive email notifications after booking

The system also prevents:

* Double booking
* Past slot booking
* Invalid rescheduling
* Concurrent duplicate booking attempts

---

# Tech Stack

* Laravel 10+
* PHP 8+
* MySQL
* Blade
* REST APIs
* Laravel Queues
* Select2
* SMTP Mail

---

# Features Implemented

## Doctor Management

* Add doctor
* Doctor schedule support
* Different doctor timings
* Different slot duration per doctor

## Patient Management

* Add patient
* Patient email support

## Appointment Booking

* View available slots
* Dynamic slot generation
* Future slot validation
* 7-day advance booking limit
* Booking reference number generation

## Appointment Management

* Cancel appointment
* Reschedule appointment
* Mark appointment as visited

## Notifications

* Notification logs stored
* Email sent to patient
* Queue-based notification processing

## UI Features

* Search doctor/patient
* Add doctor modal
* Add patient modal
* Appointment listing

---

# Database Tables

## doctors

Stores doctor information.

| Column         | Type   |
| -------------- | ------ |
| id             | bigint |
| name           | string |
| email          | string |
| specialization | string |

---

## patients

Stores patient information.

| Column | Type   |
| ------ | ------ |
| id     | bigint |
| name   | string |
| email  | string |

---

## doctor_schedules

Stores doctor schedule configuration.

| Column        | Type    |
| ------------- | ------- |
| id            | bigint  |
| doctor_id     | bigint  |
| start_time    | time    |
| end_time      | time    |
| slot_duration | integer |

---

## appointments

Stores appointment details.

| Column           | Type   |
| ---------------- | ------ |
| id               | bigint |
| reference_number | string |
| doctor_id        | bigint |
| patient_id       | bigint |
| appointment_date | date   |
| start_time       | time   |
| end_time         | time   |
| status           | string |

---

## notification_logs

Stores notification history.

| Column         | Type    |
| -------------- | ------- |
| id             | bigint  |
| appointment_id | bigint  |
| type           | string  |
| message        | text    |
| is_sent        | boolean |

---

# Appointment Reference Number

Reference numbers are generated in the format:

```text
DAS-YYYYMMDD-0001
```

Example:

```text
DAS-20260521-0007
```

The same reference number remains unchanged during rescheduling.

---

# Slot Generation Logic

Slots are generated dynamically based on:

* Doctor start time
* Doctor end time
* Slot duration
* Current time
* Already booked slots

Rules:

* Past slots are hidden
* Past dates are blocked
* Future dates show all available slots
* Slots beyond doctor timing are hidden
* Booked slots are excluded

---

# Double Booking Prevention

Implemented using:

* Database transactions
* lockForUpdate()
* Validation checks

This prevents simultaneous duplicate bookings.

---

# Queue Implementation

Queues are used for sending notifications.

Notification flow:

```text
Appointment Created
→ Notification Log Stored
→ Queue Job Triggered
→ Email Sent
→ is_sent Updated
```

---

# Mail Setup

Emails are sent to:

```text
patients.email
```

Using Laravel SMTP configuration.

---

# Project Setup

## 1. Clone Repository

```bash
git clone <repository-url>
```

---

## 2. Move to Project Folder

```bash
cd doctor-appointment-booking
```

---

## 3. Install Dependencies

```bash
composer install
```

---

## 4. Copy Environment File

```bash
cp .env.example .env
```

---

## 5. Generate Application Key

```bash
php artisan key:generate
```

---

# Database Setup

## Create Database

Example:

```sql
CREATE DATABASE doctor_appointment_booking;
```

---

## Update .env

```env
APP_NAME="Appointment Booking System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=doctor_appointment_booking
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yourgmail@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=yourgmail@gmail.com
MAIL_FROM_NAME="Doctor Appointment System"
```

---

# Queue Setup

## Generate Queue Table

```bash
php artisan queue:table
```

---

## Run Migration

```bash
php artisan migrate
```

---

## Seed Sample Data

```bash
php artisan db:seed
```

---

# Run Application

## Start Laravel Server

```bash
php artisan serve
```

Application URL:

```text
http://127.0.0.1:8000
```

---

# Run Queue Worker

IMPORTANT:

Queue worker must remain running for emails.

```bash
php artisan queue:work
```

---

# Clear Cache Commands

Useful during development.

```bash
php artisan optimize:clear
```

```bash
php artisan config:clear
```

```bash
php artisan cache:clear
```

```bash
composer dump-autoload
```

---

# Email Setup Using Gmail

## Enable 2-Step Verification

Google Account:

```text
https://myaccount.google.com/security
```

---

## Generate App Password

```text
https://myaccount.google.com/apppasswords
```

Use generated password in:

```env
MAIL_PASSWORD=
```

---

# API Endpoints

## Book Appointment

```text
POST /api/appointments/book
```

---

## Get Available Slots

```text
GET /api/doctors/{doctorId}/slots/{date}
```

---

## Cancel Appointment

```text
POST /appointments/{id}/cancel
```

---

## Reschedule Appointment

```text
POST /appointments/{id}/reschedule
```

---

## Mark Visited

```text
POST /appointments/{id}/visited
```

---

# Performance Considerations

The system is designed considering:

* 200 doctors
* 10,000 bookings/day

Optimizations:

* Database indexing
* Slot filtering
* Queue processing
* Pagination
* Transaction locking

---

# Suggested Database Indexes

## appointments table

```sql
CREATE INDEX idx_doctor_date_time
ON appointments(
    doctor_id,
    appointment_date,
    start_time,
    status
);
```

---

# Scaling Strategy

## Future Improvements

### 1. Redis Queue

Use Redis for faster queue processing.

### 2. Load Balancer

Distribute traffic across multiple servers.

### 3. Slot Caching

Cache generated slots using Redis.

### 4. Read Replicas

Use MySQL replicas for heavy reads.

### 5. Horizontal Scaling

Scale API servers independently.

---

# Optional Enhancements

Possible future improvements:

* JWT Authentication
* Role-based login
* Doctor dashboard
* Calendar integration
* SMS notifications
* Unit testing
* API rate limiting
* Event/Listener architecture
* Redis caching
* Docker setup

---

# Design Decisions

## Why Dynamic Slot Generation?

Instead of storing every slot in DB:

* Reduced database size
* Better performance
* Easier schedule management

---

## Why Transactions?

To prevent:

* Duplicate booking
* Race conditions
* Concurrent booking conflicts

---

## Why Queues?

Sending emails synchronously slows response time.

Queues improve:

* Performance
* User experience
* Scalability

---

# Factory & Seeder Support

Factories and seeders were added for:

* doctors
* patients
* doctor schedules
* appointments

This helps:

* quick testing
* demo data generation
* development setup

---

# Final Notes

This project demonstrates:

* Laravel API development
* Queue handling
* Concurrency handling
* Slot management
* Database design
* Blade UI integration
* Real-world appointment booking workflow

---

# Author

Developed as Laravel Assessment Project.
