# Task Management API (Laravel Backend)

This is the Laravel backend for the Task Management application. It provides a public, RESTful API for creating and managing projects, tasks, and tags. The entire application was built following a strict Test-Driven Development (TDD) workflow.

This API is designed to be **public and does not require authentication**. All data is shared. New data (like projects and tags) is associated with a "Default User" that is created automatically.

## Core Technologies

-   **Framework**: Laravel 10
-   **Database**: MySQL / PostgreSQL (Configurable)
-   **Testing**: PHPUnit

## Setup and Installation

To get the API running on your local machine, please follow these steps.

### Prerequisites

-   PHP >= 8.1
-   Composer
-   A local database server (e.g., MySQL, MariaDB, or PostgreSQL)

### Installation Steps

1.  **Clone the Repository**

    ```bash
    git clone <your-repository-url>
    cd task-manager-api
    ```

2.  **Install PHP Dependencies**

    ```bash
    composer install
    ```

3.  **Create Environment File**
    Copy the example environment file. This file stores your local configuration, like database credentials.

    ```bash
    cp .env.example .env
    ```

4.  **Generate Application Key**
    This is a crucial security step for Laravel.

    ```bash
    php artisan key:generate
    ```

5.  **Configure Your Database**

    -   First, create a new, empty database using your preferred database management tool (e.g., TablePlus, MySQL Workbench).
    -   Next, open the `.env` file and update the `DB_*` variables with your database credentials:
        ```env
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=task_manager_db # The name of the database you created
        DB_USERNAME=root            # Your database username
        DB_PASSWORD=                # Your database password
        ```

6.  **Run Database Migrations and Seeding**
    This command will create all the necessary tables in your database and populate them with initial sample data.
    ```bash
    php artisan migrate --seed
    ```

## How to Run the API Server

Once the setup is complete, you can start the local development server.

1.  **Start the Server**
    Run the following Artisan command. The terminal window must remain open while the server is running.

    ```bash
    php artisan serve
    ```

2.  **Access the API**
    The API will now be running and accessible at `http://localhost:8000`. You can test this by navigating to `http://localhost:8000/api/tasks` in your browser.

---

## How to Run Tests

This project was built with a comprehensive test suite using PHPUnit. The tests cover all API endpoints, model relationships, and validation rules.

### Running ALL Tests

To execute the entire test suite, run the following command from the project's root directory:

```bash
php artisan test
```

This will run every test located in the `tests/` directory and provide a summary of the results.

### Running Tests with Code Coverage

To generate a code coverage report and ensure the project meets the required threshold (e.g., >70%), use the `--coverage` flag:

```bash
php artisan test --coverage
```

A summary of the coverage percentage will be displayed directly in your terminal. For a more detailed view, an HTML report is generated in the `coverage/` directory, which you can open in a browser.

### Running Specific Tests (Filtering)

When debugging or working on a specific feature, it is often useful to run only a subset of your tests. You can do this with the `--filter` option.

**1. To run all tests within a specific file:**
Provide the name of the test file (class name). For example, to run only the tests in `ProjectApiTest.php`:

```bash
php artisan test --filter=ProjectApiTest
```

**2. To run a single, specific test method:**
Provide the name of the test method. For example, to run only the test that verifies project creation:

```bash
php artisan test --filter=it_can_store_a_new_project_without_authentication
```
