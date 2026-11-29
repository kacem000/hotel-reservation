# StayEasy – Hotel Reservation Platform

**StayEasy** is a web-based hotel reservation platform developed with Laravel. It allows visitors to explore hotels, compare available room types, and make reservations online. Customers can manage their reservations and submit reviews, while administrators have access to a dedicated dashboard to manage the platform.

## Features

### Guest Features
- Browse available hotels.
- View detailed hotel information and photos.
- Search and filter hotels by city and star rating.
- Sort hotels by name, rating, and price.
- Explore room types, prices, and capacities.
- Register and log in to access customer features.

### Customer Features
- Make hotel room reservations.
- Select check-in and check-out dates.
- Choose room types and specify the number of guests.
- Check room availability.
- Prevent overlapping reservations for the same room.
- View reservation history and details.
- Cancel unpaid reservations.
- Make simulated payments.
- Submit reviews and ratings after completed stays.

### Administrator Features
- Dedicated administration dashboard.
- Manage hotels (Create, Read, Update, Delete).
- Manage room types.
- Manage physical rooms.
- View and manage customer reservations.
- Update reservation statuses.
- View and manage customer reviews.
- View registered customers and their reservation history.
- Monitor statistics such as hotels, rooms, customers, reservations, and revenue.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2 | Backend programming |
| Laravel | Web application framework |
| MySQL | Database management |
| HTML5 | Page structure |
| CSS3 | Styling and responsive design |
| JavaScript | Frontend interactions |
| Blade | Laravel templating engine |
| Vite | Frontend asset management |

## Project Architecture

The application uses the MVC (Model-View-Controller) architecture provided by Laravel.

- **Models:** Manage database entities and relationships.
- **Views:** Display the user interface using Blade templates.
- **Controllers:** Handle application logic and user requests.
- **Middleware:** Protect administrative routes and restrict access based on user roles.

The platform uses role-based access control with customer and administrator accounts.

## Database

The application uses a MySQL relational database with the following main tables:

- `users` – Customer and administrator accounts.
- `hotels` – Hotel information.
- `room_types` – Different room categories and prices.
- `rooms` – Physical hotel rooms.
- `reservations` – Customer booking information.
- `payments` – Payment records.
- `reviews` – Customer ratings and comments.

## Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/hotel-reservation.git
```

### 2. Navigate to the project directory

```bash
cd hotel-reservation
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install frontend dependencies

```bash
npm install
```

### 5. Configure the environment

Copy `.env.example` and rename the copy to `.env`.

Configure your database connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel-reservation
DB_USERNAME=root
DB_PASSWORD=
```

Create the database `hotel-reservation` in MySQL or phpMyAdmin.

### 6. Generate the application key

```bash
php artisan key:generate
```

### 7. Run database migrations and seeders

```bash
php artisan migrate --seed
```

### 8. Create the storage symbolic link

```bash
php artisan storage:link
```

### 9. Start the application

Open two terminals.

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Open the application at:

http://127.0.0.1:8000

## Payment System

StayEasy includes a simulated payment system for demonstration purposes.

Customers can select a payment method and enter fictional card information. Submitting the form confirms the reservation without performing any real financial transaction.

**No real payment gateway or bank transaction is integrated.**

## Reservation Workflow

1. A visitor creates a customer account or logs in.
2. The customer browses available hotels.
3. The customer selects a hotel and room type.
4. The customer chooses reservation dates and the number of guests.
5. The system checks room availability and prevents overlapping bookings.
6. The reservation is created with a pending status.
7. The customer completes the simulated payment.
8. The reservation status changes to confirmed.
9. The administrator can mark the reservation as completed after the stay.
10. The customer can then submit a review.

## Project Purpose

This project was developed as part of a university web development project to practice Laravel application development, MVC architecture, database design, authentication, authorization, CRUD operations, and dynamic web interfaces.

## Author

Developed as a university project by **Kacem**.

## License

This project was developed for educational purposes.
