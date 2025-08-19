# Laravel CRUD API

A simple Laravel-based CRUD API project.  
This project provides API endpoints for **user registration**, as well as **CRUD operations** (Create, Read, Update, Delete).

---

## 🚀 Features
- User Registration (POST `/api/registrasi`)
- Get All Users (GET `/api/users`)
- Get User by ID (GET `/api/users/{id}`)
- Update User (PUT `/api/users/{id}`)
- Delete User (DELETE `/api/users/{id}`)

---

## 🛠️ Requirements
-   **Laravel Framework**: 12.25.0\
-   **PHP Version**: 8.4.11\
-   **Composer Version**: 2.8.10\
-   **MySQL Version**: 9.4.0

---

## Installation

1.  Clone the repository:

    ``` bash
    git clone https://github.com/yourusername/laravel-api-project.git
    cd laravel-api-project
    ```

2.  Install dependencies:

    ``` bash
    composer install
    ```

3.  Copy `.env.example` to `.env` and configure your database:

    ``` bash
    cp .env.example .env
    ```

4.  Generate application key:

    ``` bash
    php artisan key:generate
    ```

5.  Run migrations:

    ``` bash
    php artisan migrate
    ```

6.  Start the development server:

    ``` bash
    php artisan serve
    ```

    The API will be available at `http://127.0.0.1:8000/api`.

## API Endpoints

### Patient Management

-   `GET /api/patient_list` → Get all patient\
-   `GET /api/patient_detail/{id}` → Get a single patient by ID\
-   `POST /api/patient_create` → Create new patient\
-   `PUT /api/patient_update/{id}` → Update a patient\
-   `DELETE /api/patient_delete/{id}` → Delete a patient

## License

This project is open-source and available under the [MIT
License](LICENSE).