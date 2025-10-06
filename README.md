# Work Item Tracker

A modern web application for managing work items built with Laravel and React. This application provides a simple and intuitive interface for creating, viewing, and tracking work items with real-time updates.

## Features

- **Create Work Items**: Add new work items with title and description
- **View Work Items**: Display all work items in a clean, organized list
- **Real-time Updates**: Live updates using Laravel Livewire
- **User Authentication**: Secure user registration and login
- **Responsive Design**: Modern UI built with React and Tailwind CSS
- **API Integration**: RESTful API endpoints for work item management

## Tech Stack

- **Backend**: Laravel 11 with PHP 8.2+
- **Frontend**: React 18 with Inertia.js
- **Styling**: Tailwind CSS
- **Database**: SQLite
- **Authentication**: Laravel Breeze
- **Real-time**: Laravel Livewire

## Quick Start

1. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Setup**
   ```bash
   php artisan migrate
   ```

4. **Start Development Servers**
   ```bash
   # Terminal 1 - Laravel
   php artisan serve
   
   # Terminal 2 - Vite (React)
   npm run dev
   ```

5. **Access Application**
   - Visit `http://localhost:8000`
   - Register a new account or login
   - Start creating and managing work items

## API Endpoints

- `GET /api/work-items` - Retrieve all work items
- `POST /api/work-items` - Create a new work item

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
