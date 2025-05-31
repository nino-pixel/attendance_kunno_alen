# Student Attendance Management System

A comprehensive web-based system for managing student attendance, built with Laravel and modern web technologies.

## System Overview

The Student Attendance Management System is designed to streamline the process of tracking and managing student attendance in educational institutions. It provides a user-friendly interface for administrators to manage students, schedules, and attendance records efficiently. 

### Key Features

- **User Authentication**
  - Secure login system
  - Role-based access control
  - Session management

- **Student Management**
  - Add, edit, and delete student records
  - View student details and attendance history
  - Bulk student import/export

- **Schedule Management**
  - Create and manage class schedules
  - Assign students to classes
  - View schedule conflicts

- **Attendance Tracking**
  - Real-time attendance marking
  - Attendance reports and analytics
  - Export attendance data

## System Functionalities

### 1. Authentication System
- Secure login with email and password
- Remember me functionality
- Session management
- Protected routes

### 2. Dashboard
- Overview of attendance statistics
- Quick access to key features
- Recent activity tracking

### 3. Student Management
- Add new students with detailed information
- Edit existing student records
- Delete student records
- View student profiles
- Search and filter students

### 4. Schedule Management
- Create class schedules
- Assign students to classes
- Manage time slots
- Handle schedule conflicts
- View schedule calendar

### 5. Attendance System
- Mark attendance for classes
- View attendance history
- Generate attendance reports
- Export attendance data
- Track attendance patterns

## Technical Stack

- **Backend Framework**: Laravel 10.x
- **Frontend**: Blade Templates with Tailwind CSS
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Additional Features**: 
  - Laravel Excel for data import/export
  - Laravel Mail for notifications
  - Laravel Sanctum for API authentication

## Installation

1. Clone the repository
```bash
git clone [repository-url]
```

2. Install dependencies
```bash
composer install
npm install
```

3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Set up database
```bash
php artisan migrate
php artisan db:seed
```

5. Start the development server
```bash
php artisan serve
npm run dev
```

## Contributing

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a new Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.
