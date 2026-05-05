# MovieBook Pro

A complete Movie Booking System built with PHP and MySQL.

## Setup Instructions

1.  **Database Setup**:
    -   Ensure you have a MySQL database named `movie_booking_db`.
    -   Ensure the required tables (`users`, `movies`, `shows`, `categories`, `seats`, `bookings`, `booking_seats`, `payments`) exist.

2.  **Configuration**:
    -   Open `includes/config.php`.
    -   Update `DB_USER` and `DB_PASS` with your MySQL credentials.

3.  **Run the Application**:
    -   You can use XAMPP/WAMP/MAMP or PHP's built-in server.
    -   To use PHP built-in server, open a terminal in the project root and run:
        ```bash
        php -S localhost:8000
        ```
    -   Visit `http://localhost:8000` in your browser.

## Features

-   **User Authentication**: Sign up, Login, Logout.
-   **Movie Browsing**: Filter by category, watch trailers.
-   **Booking**: Select seats visually, automatic discount for under-18s.
-   **Payment**: Simulated payment processing.
-   **Admin Panel**: Manage system references (accessible via `admin@moviebook.com`).

## Admin Access
To access the admin panel:
1.  Register a new user with email `admin@moviebook.com`.
2.  Login with this account.
3.  You will be redirected to the Admin Dashboard.
