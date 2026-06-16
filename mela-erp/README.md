# Mela ERP System

## Overview
The Mela ERP System is a comprehensive application built with Laravel 12 that facilitates the management of Mela events. It includes various modules for managing users, stalls, shop allocations, visitor registrations, and generating reports.

## Features
- **Dashboard**: A central hub for monitoring key metrics and activities.
- **Mela Management**: Create, update, and list Mela events.
- **Users Management**: Handle user registration, login, and management.
- **Stall Management**: Manage stalls, including creation and updates.
- **Shop Allocation**: Allocate shops to stalls efficiently.
- **Visitor Registration**: Register and manage visitors attending the Mela.
- **Reports**: Generate and view reports related to Mela activities.

## Technologies Used
- **Laravel 12**: The PHP framework used for building the application.
- **Blade**: The templating engine for rendering views.
- **Tailwind CSS**: A utility-first CSS framework for styling.
- **MySQL**: The database management system for storing application data.

## Installation
1. Clone the repository:
   ```
   git clone <repository-url>
   ```
2. Navigate to the project directory:
   ```
   cd mela-erp
   ```
3. Install dependencies:
   ```
   composer install
   npm install
   ```
4. Set up the environment file:
   ```
   cp .env.example .env
   ```
5. Generate the application key:
   ```
   php artisan key:generate
   ```
6. Run migrations:
   ```
   php artisan migrate
   ```
7. Seed the database (optional):
   ```
   php artisan db:seed
   ```
8. Start the development server:
   ```
   php artisan serve
   ```

## Usage
- Access the application in your browser at `http://localhost:8000`.
- Use the authentication system to log in or register as a new user.
- Navigate through the admin panel to manage Melas, users, stalls, and more.

## Contributing
Contributions are welcome! Please open an issue or submit a pull request for any enhancements or bug fixes.

## License
This project is licensed under the MIT License. See the LICENSE file for details.