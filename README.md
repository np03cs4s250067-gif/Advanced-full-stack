# Advanced Full Stack

# Advanced Full Stack - 6CS056

Welcome to the Advanced Full Stack module. This repository contains the progressive workshops for building the Training Institute application.

## Workshop Status

- ✅ **Workshop 1: Student & Course CRUD**
  - Base setup, forms, validation, database operations, and UI.
  - Code is fully available on the `main` branch.
  - Specific Workshop 1 updates are on the `workshop1` branch.

- ⏳ **Workshop 2: Coming Soon...**
  - (Will include Many-to-Many relationships, Search, Filtering, etc.)

- ✅ **Workshop 3: Student & Course REST APIs**
  - Adds JSON API endpoints, Form Request validation, and API Resources.
  - Includes an importable Postman collection at `postman/Training-Institute-API.postman_collection.json`.

## Workshop 3 API testing

1. Run `php artisan migrate` to prepare the database.
2. Start the application with `php artisan serve`.
3. In Postman, choose **Import** and select `postman/Training-Institute-API.postman_collection.json`.
4. Run the requests under **Students** and **Courses** in order. The create requests save their IDs for the show, update, and delete requests. The default base URL is `http://127.0.0.1:8000/api`.
5. Run the automated API tests with `php artisan test --compact tests/Feature/Api`.
