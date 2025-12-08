# 🏨 Hotel Booking API

![Laravel](https://img.shields.io/badge/Laravel-10.0-FF2D20?style=for-the-badge&logo=laravel) 
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-316192?style=for-the-badge&logo=postgresql&logoColor=white)

A robust RESTful API for managing hotels, rooms, and reservations. This project demonstrates advanced Laravel patterns including Service Layers, Event Listeners, Concurrency Control, and complex Database Queries.

## Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [System Requirements](#system-requirements)
- [Installation and Setup](#installation-and-setup)
- [Architecture and Design](#architecture-and-design)
- [API Endpoints](#api-endpoints)
  - [Hotel API](#hotel-api)
  - [Room API](#room-api)
  - [Reservation API](#reservation-api)
- [Docker Services](#docker-services)
  


##  Features

*   **Hotel & Room Management:** Full CRUD operations with relationship handling.
*   **Smart Reservation System:**
    *   **Concurrency Safe:** Uses `DB::transaction` and `lockForUpdate()` to prevent double-booking race conditions.
    *   **Overlap Protection:** Strict validation logic ensures a room cannot be booked twice for the same dates.
    *   **Event-Driven Status:** Automatically updates Room status to `booked` upon reservation creation using Model Events and Listeners.
*   **Dynamic Availability:** API calculates real-time availability based on date filters, intelligently overriding static database statuses to show accurate results to the user.
*   **Dockerized:** Fully containerized setup for easy deployment.


##  Technologies Used

*   **Framework:** Laravel 10
*   **Language:** PHP 8.2
*   **Database:** PostgreSQL 15
*   **Containerization:** Docker & Docker Compose



## System Requirements

- Docker
- Docker Compose
- A code editor of your choice (e.g., VSCode)
- A terminal or command prompt



##  Installation and Setup
Follow these steps to get your development environment up and running.

### 1. Clone the repository
```bash
git clone https://github.com/sirinberhus/Hotel-Booking-API.git
cd Hotel-Booking-API
```

### 2. Configure the environment
Copy the example environment file.
```bash
cp .env.example .env
```
Now, open the .env file and configure your database credentials (DB_DATABASE, DB_USERNAME, DB_PASSWORD).

### 3. Start Containers
Build and start the application in detached mode.
```bash
docker compose up -d --build
```
### 4. Install Dependencies
Run composer inside the container.
```bash
docker-compose exec app composer install
```
### 5.Generate Key
```bash
docker-compose exec app php artisan key:generate
```
### 6.Migrate & Seed 
This command sets up the database and runs the custom HotelSeeder and ReservationSeeder. It creates:
- 5 Hotels with 10 Rooms each.
- Reservations in various states to demonstrate filtering logic.
```bash
docker-compose exec app php artisan migrate:fresh --seed
```
## Architecture and Design

### 1. Concurrency Control (The "Double Booking" Problem)
To handle high-traffic scenarios where two users try to book the same room simultaneously, I implemented Pessimistic Locking (lockForUpdate) within a ReservationService. This serializes requests at the database level, ensuring data integrity.

### 2. The "Status" Logic Conflict
The requirements state: "When a reservation is created, the room status should update automatically."
- The Implementation: An Event Listener (UpdateRoomStatusToBooked) immediately marks the room's database column as booked.
- The Solution for Searching: Since a room booked for next year is technically available today, the GET /rooms endpoint logic ignores the static DB status when filtering by date. If the Controller verifies the room is free for the requested dates, the API Resource dynamically returns status: "available".

### 3. Service Layer Pattern
Business logic (locking, overlap checks, transaction management) is decoupled from the Controller and placed into ReservationService. This keeps Controllers "thin" and readable.

## API Endpoints

### Hotel API

| Feature            | Method | Endpoint         |
| ------------------ | ------ | ---------------- |
| List All Hotels    | GET    | /api/hotels      |
| Create a New Hotel | POST   | /api/hotels      |
| Get Hotel Details  | GET    | /api/hotels/{id} |
| Update Hotel       | PUT    | /api/hotels/{id} |
| Delete Hotel       | DELETE | /api/hotels/{id} |

### Room API

| Feature            | Method | Endpoint         |
| ------------------ | ------ | ---------------- |
| List All Rooms    | GET    | /api/rooms      |
| Create a New Room | POST   | /api/rooms      |
| Get Room Details  | GET    | /api/rooms/{id} |
| Update Room       | PUT    | /api/rooms/{id} |
| Delete Room       | DELETE | /api/rooms/{id} |

### Reservation API

| Feature            | Method | Endpoint         |
| ------------------ | ------ | ---------------- |
| List All Reservations    | GET    | /api/reservations      |
| Create a New Reservation | POST   | /api/reservations      |
| Get Reservation Details  | GET    | /api/reservations/{id} |
| Update Reservation       | PUT    | /api/reservations/{id} |
| Delete(Cancell) Reservation       | DELETE | /api/reservations/{id} |

## Docker Services

| Service | Image | Port | Purpose |
|----------|--------|------|----------|
| app | hotel-api-app | 9000 | Laravel application |
| nginx | nginx:alpine | 8080 | Web server & reverse proxy |
| pgsql | postgres:15 | 5432 | Primary database |
| pgadmin | dpage/pgadmin4 | 5050 | PostgreSQL database management UI |



