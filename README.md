# Hotel Management System (Laravel)

A comprehensive full-stack **Hotel Management System** built with **Laravel** and **MySQL**, featuring multi-role access control (Admin, Manager, Receptionist, Client), room and floor management, client approval workflows, Stripe payment integration, queued email notifications, scheduled tasks, and a Sanctum-protected REST API.

---

## Key Features

### Role-Based Access Control (RBAC)
* **Custom Role Middleware (`CheckRole`):** Strictly isolates routes per user role (`admin`, `manager`, `receptionist`, `client`) and redirects unauthorized access attempts.
* **Dynamic Role-Based Home Dashboard:** Personalized quick-access control panel displaying relevant sections based on the authenticated user's role.

### Admin Capabilities
* Default Admin seeded via database seeder (`admin@admin.com`) plus a custom Artisan CLI command (`php artisan create:admin`) to generate additional admin accounts.
* Full CRUD operations across **Managers**, **Receptionists**, and **Clients**.
* Full visibility over creator ownership (`Manager Name` column) across receptionists, floors, and rooms.

### Manager Capabilities
* **Manage Receptionists:** Full CRUD operations with **Ban / Unban** functionality (restricted to receptionists created by that manager).
* **Manage Floors:** Full CRUD operations with auto-generated 4-digit floor numbers (immutable on edit) and deletion protection when rooms are associated with a floor.
* **Manage Rooms:** Full CRUD operations with prices stored in **cents** in the database and formatted in **dollars** in the UI, enforcing unique 4-digit room numbers and integer capacity validation.
* **Manage Clients:** Full CRUD management for client accounts.

### Receptionist Capabilities
* **Client Approval Workflow:** View pending client registrations and approve accounts.
* **My Approved Clients:** Isolated view displaying only clients approved by the logged-in receptionist.
* **Clients Reservations:** Track reservations made by approved clients, preserving historical **paid prices** regardless of future room rate changes.

### Client Capabilities
* **Self-Registration:** Client sign-up with avatar upload, country dropdown (`pragmarx/countries`), gender selection, and pending-approval status.
* **Room Booking & Stripe Checkout:** Browse available rooms, validate accompanying guests against room capacity, and complete exact-price payments via **Stripe**.
* **My Reservations:** View personal booking history, room numbers, guest counts, and paid amounts.

### Background Jobs, Scheduling & API
* **Queued Notifications:** Sends a queued welcome email (`ShouldQueue`) via Laravel Notifications immediately upon client approval.
* **Task Scheduling:** Daily scheduled Artisan command (`app:login-reminder`) that emails clients who have not logged in for over a month.
* **REST API with Sanctum:** Token-authenticated API endpoint (`GET /api/rooms`) secured with `auth:sanctum`.

---

## Tech Stack

* **Backend:** PHP 8.3, Laravel, Eloquent ORM, Blade Templates
* **Database:** MySQL
* **Authentication & Security:** Laravel UI Auth, Custom Role Middleware, Laravel Sanctum
* **Payments:** Stripe Checkout Integration
* **Queues & Scheduling:** Laravel Queues (Database driver), Laravel Console Task Scheduler
* **Frontend:** Bootstrap, Bootstrap Icons, Custom Responsive UI

---

## Local Setup & Installation

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/Ahmed207-dev/hotel.git](https://github.com/Ahmed207-dev/hotel.git)
   cd hotel
## Admin
Email: admin@admin.com
</br>
Password: 123456

