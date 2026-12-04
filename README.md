# FlightGo — Flight Booking Platform

FlightGo is a flight discovery and booking project built with HTML, CSS, JavaScript, PHP, and MySQLi. It includes flight search, destination browsing, offers, authentication, passenger details, booking management, and a simulated checkout flow.

## Tech stack
- Frontend: HTML5, CSS3, JavaScript, Bootstrap 5
- Backend: PHP 8+ with MySQLi
- Database: MySQL / MariaDB
- Local environment: XAMPP

## Run locally on macOS
1. Place the repository in `/Applications/XAMPP/xamppfiles/htdocs/Flight_Booking`.
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Use the existing `flight_booking` database and its 16 tables. Do not import the schema again if the tables already exist.
5. Confirm the MySQL port in `flight-booking-api/config/db.php`. The current local setup uses port `3309`.
6. Open the app at `http://localhost/Flight_Booking/html/index.html`.
7. Check the API health endpoint at `http://localhost/Flight_Booking/flight-booking-api/health`. It should return a connected status.

## Project structure
- `html/` — application pages
- `css/` — page styles and the shared FlightGo visual system
- `js/` — frontend behavior and API integration
- `flight-booking-api/` — PHP API, database setup, migrations, and Postman collection
- `images/` and `assets/` — project imagery and brand assets

## Main features
- Search flights by origin, destination, and departure date
- Browse destinations and special offers
- View flight details and passenger information
- Register and log in with hashed passwords
- Create bookings and view the signed-in user's booking history
- Simulated payment confirmation and a profile total of successfully paid bookings
- Responsive layout and light/dark theme

## Demo payment safety
Checkout is a simulation only. No real payment gateway is connected and no money is charged. Use fictional test card details only. Card fields are validated in the browser for the demo flow; card number, expiry, and CVV are not sent to the PHP API or saved in the database or browser storage.

## Backend notes
- The frontend communicates with PHP/MySQLi; it does not use json-server or read `data.json` at runtime.
- The API uses the authenticated user when creating and retrieving bookings.
- Existing users and bookings are preserved. Do not run destructive reset scripts against the local database.
- Password reset remains disabled until a trusted email verification provider is configured.
- Before deployment, configure HTTPS and a strong random `APP_SECRET`.

See `flight-booking-api/README.md` for API endpoints, database notes, and the Postman collection.
