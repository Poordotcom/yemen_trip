# Yemen Inter-City Ground Transport System

A professional, scalable web-based system for managing and booking inter-city ground transportation (buses/cars) in Yemen.

## Features

- **Panels**: Admin, Driver, User.
- **Localization**: Full Arabic (RTL) and English (LTR) support.
- **Management**: Companies, Vehicles, Drivers, Trips.
- **Booking**: Trip search, Seat selection, Booking management.
- **Tech Stack**: Native PHP, MySQL, Tailwind CSS.

## Installation

1.  **Database Setup**:

    - Create a MySQL database named `yemen_trip`.
    - Import `database/schema.sql` to create tables and seed data.
    - Configure connection in `config/database.php` if needed.

2.  **Server Setup**:

    - Serve the `public` directory.
    - Example with PHP built-in server:
      ```bash
      cd public
      php -S localhost:8000
      ```

3.  **Login Credentials**:
    - **Admin**: `admin@yementrip.com` / `password`
    - **User/Driver**: Register a new account. Admin can promote users to Drivers.

## Directory Structure

- `app/`: Core logic (Auth, Helpers).
- `config/`: Configuration files.
- `database/`: SQL schema.
- `lang/`: Localization files.
- `public/`: Web entry point.
- `views/`: HTML/PHP templates.

## License

Proprietary software for Yemen Internal Transport.
