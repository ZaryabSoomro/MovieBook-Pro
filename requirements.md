Advanced Movie Booking System – Complete Web Application Prompt
📌 Project Overview
You are required to build a fully functional Movie Booking System web application with the name "MovieBook Pro" (or similar). The system must include all modern features found in professional movie ticketing platforms. The application will be built using only HTML, CSS, JavaScript (frontend) and PHP, MySQL (backend). No third-party frameworks or libraries (like React, Vue, Angular) are allowed, but you may use Bootstrap 5 or Tailwind CSS for rapid UI development if desired. The UI must be advanced, responsive, and visually appealing.

Important: The MySQL database and all required tables are already created manually by the developer. Your code must assume the database and tables exist with the exact names and structures provided below. Do not include any database/table creation scripts in your code. Simply connect to the existing database and use the tables.

🔥 Core Features
1. User Authentication
Sign Up / Login system with email and password.

Password hashing using password_hash().

Session management to keep users logged in.

Role-based access: normal users and admin (admin can manage movies/shows from a separate panel – optional but recommended).

2. Movie Listings with Categories (Gold/Silver/Platinum)
Display movies on the home page with filters by category (Gold, Silver, Platinum) – these represent different pricing tiers or seat classes.

Each movie card shows: poster, title, language, genre, duration, and a "Book Now" button.

Clicking on a movie takes the user to a Movie Details page with more info, trailer, show timings, and seat selection.

3. Discount for Under 18 Users
During registration, users must provide their date of birth.

If the user is under 18 years at the time of booking, they automatically get a 20% discount on ticket price (configurable).

The discount should be applied at the payment step and reflected in the final bill.

4. Trailer Playback on Home Page
On the homepage, for each movie, there is a small "Watch Trailer" button that opens a modal or lightbox with the embedded YouTube trailer.

Trailers can be stored as YouTube video IDs in the database.

5. Booking & Seat Selection
Users select a show date and time, then choose seats from an interactive seat map (visual representation).

Seat types: Gold, Silver, Platinum (each with different prices).

Real-time seat availability – booked seats are disabled.

After seat selection, proceed to checkout.

6. Payment Integration (Demo + Real)
Demo Payment: Provide a mock payment gateway that simulates success/failure without actual money transfer (for testing).

Real Payment: Integrate a popular payment gateway like Razorpay or Stripe (in test mode) to handle actual transactions.

The system should support both modes (toggle via admin setting or environment variable).

After successful payment, generate a ticket/bill.

7. Ticket Generation & Bill
After payment, a detailed ticket is generated in HTML format (printable).

The ticket includes: movie name, show date/time, seats, total price, discount applied, booking ID, user name, and a QR code (optional) containing booking details.

The bill is shown on screen and can be downloaded as PDF (optional but nice).

8. User Dashboard
Logged-in users can view their booking history and download past tickets.

Profile management (update name, password, etc.).

9. About Us Section
A separate page with information about the company/team (static content, editable later by the developer).

10. Multiple Pages
Home

Movies (list with filters)

Movie Details (with showtimes)

Seat Selection / Booking

Checkout / Payment

Ticket Confirmation

User Dashboard (Login required)

Login / Register

About Us

Admin Panel (optional – for managing movies, shows, users)

🗄️ Database Structure (Pre-created)
The database is named movie_booking_db. Below are the tables with their exact structure. You must use these tables exactly as described. All foreign key relationships are defined.

Table: users
Column	Type	Description
id	INT(11) AUTO_INCREMENT PRIMARY KEY	User ID
name	VARCHAR(100)	Full name
email	VARCHAR(100) UNIQUE	Email for login
password	VARCHAR(255)	Hashed password
dob	DATE	Date of birth (for discount)
created_at	TIMESTAMP	Default CURRENT_TIMESTAMP
Table: movies
Column	Type	Description
id	INT(11) AUTO_INCREMENT PRIMARY KEY	Movie ID
title	VARCHAR(200)	Movie title
description	TEXT	Full description
poster	VARCHAR(255)	Path to poster image
trailer_url	VARCHAR(255)	YouTube video ID or embed link
language	VARCHAR(50)	e.g., Hindi, English
genre	VARCHAR(100)	e.g., Action, Comedy
duration	INT(11)	Duration in minutes
release_date	DATE	
created_at	TIMESTAMP	
Table: categories
Column	Type	Description
id	INT(11) AUTO_INCREMENT PRIMARY KEY	Category ID
name	VARCHAR(50)	Gold, Silver, Platinum
price	DECIMAL(10,2)	Base price per seat
Table: shows
Column	Type	Description
id	INT(11) AUTO_INCREMENT PRIMARY KEY	Show ID
movie_id	INT(11)	Foreign key to movies.id
show_date	DATE	Date of show
show_time	TIME	Show time
category_id	INT(11)	Foreign key to categories.id
total_seats	INT(11)	Total seats available for this show (e.g., 100)
created_at	TIMESTAMP	
Table: seats
Column	Type	Description
id	INT(11) AUTO_INCREMENT PRIMARY KEY	Seat ID
show_id	INT(11)	Foreign key to shows.id
seat_number	VARCHAR(10)	e.g., A1, B12
is_booked	TINYINT(1)	0 = available, 1 = booked
booked_by	INT(11)	Foreign key to users.id (NULL if available)
booked_at	TIMESTAMP	NULL if available
Table: bookings
Column	Type	Description
id	INT(11) AUTO_INCREMENT PRIMARY KEY	Booking ID
user_id	INT(11)	Foreign key to users.id
show_id	INT(11)	Foreign key to shows.id
booking_date	TIMESTAMP	Default CURRENT_TIMESTAMP
total_amount	DECIMAL(10,2)	Total amount before discount
discount	DECIMAL(10,2)	Discount applied
final_amount	DECIMAL(10,2)	Amount paid
payment_status	ENUM('pending','success','failed')	Default 'pending'
payment_method	VARCHAR(50)	e.g., 'demo', 'razorpay'
transaction_id	VARCHAR(100)	Payment gateway transaction ID
Table: booking_seats
Column	Type	Description
id	INT(11) AUTO_INCREMENT PRIMARY KEY	
booking_id	INT(11)	Foreign key to bookings.id
seat_id	INT(11)	Foreign key to seats.id
Table: payments (optional, for logging)
Column	Type	Description
id	INT(11) AUTO_INCREMENT PRIMARY KEY	
booking_id	INT(11)	Foreign key to bookings.id
amount	DECIMAL(10,2)	
payment_date	TIMESTAMP	
status	VARCHAR(50)	
gateway_response	TEXT	Raw response from gateway
🔧 Technical Requirements
Backend: PHP 7.4+ (procedural or OOP – your choice). Use mysqli or PDO for database connection.

Frontend: HTML5, CSS3, JavaScript (ES6). Use modern CSS (Flexbox/Grid) for layout. Ensure responsive design for mobile, tablet, and desktop.

Session Handling: PHP sessions for user login.

Security: Prepared statements to prevent SQL injection, password hashing, XSS prevention (htmlspecialchars).

File Structure: Organize code into folders: assets/ (css, js, images), includes/ (header, footer, config), pages/ (individual page files), admin/ (if any).

Configuration: Create a config.php file with database connection constants.

📝 Deliverables
You are expected to provide the complete source code for the web application, including:

All PHP files for pages and logic.

CSS and JavaScript files.

SQL dump of the database structure (for reference, even though tables are pre-created).

A README file explaining how to set up and run the project.

⚠️ Important Notes
Database tables are already created. Your code should not attempt to create them. Just connect and query.

Use the exact table and column names as specified.

For the under-18 discount, calculate age based on dob from users table at the time of booking.

For demo payment, simply simulate a success response after a delay (or a button click). For real payment, integrate Razorpay/Stripe test keys.

The ticket/bill page should be accessible via a unique URL (e.g., ticket.php?booking_id=123) and protected so only the logged-in user can view their own ticket.

The trailer modal on homepage should load the YouTube video from trailer_url field.

🧩 Sample UI/UX Expectations
Homepage: Hero banner with now showing movies, grid of movies with hover effects, filter buttons (Gold/Silver/Platinum), trailer icons.

Movie Details Page: Large poster, movie info, show date/time selection, "Select Seats" button.

Seat Selection Page: Visual seat map (grid of seats with colors for booked/available/category), legend, total price update as seats are selected, proceed to checkout.

Checkout Page: Summary of booking, discount calculation, payment method selection (demo/real), payment button.

Ticket Page: Styled like a cinema ticket with all details, print button.

About Us: Simple card layout with team info (placeholders).

Login/Register: Clean forms with validation.

🔗 Additional Features (Nice to Have)
Email confirmation after booking (using PHP mailer or SMTP).

Search movies by title, language, genre.

Admin panel to add/edit movies, shows, and set seat prices.

QR code on ticket using a library like phpqrcode.

AJAX for seat selection and availability check without page reload.

✅ Final Prompt Instructions
Now, using the above detailed specifications, build the complete Movie Booking System web application with all features, adhering to the tech stack and database structure. Ensure the code is clean, well-commented, and follows best practices. The UI must be professional and user-friendly. Assume the database is already set up with the given tables. Provide the full source code in your response.