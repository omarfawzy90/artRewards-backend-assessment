# ArtRewards - Collection Management Task


## Backend Setup (Laravel)

1.  **Navigate to the backend directory:**
    ```bash
    cd Backend-artRewards
    ```

2.  **Install dependencies:**
    ```bash
    composer install
    ```

3.  **Create your environment file:**
    Copy the example environment file.
    ```bash
    cp .env.example .env
    ```

4.  **Configure your `.env` file:**
    Update the database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
    ```ini
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=artrewards_db
    DB_USERNAME=root
    DB_PASSWORD=

    FRONTEND_URL=http://127.0.0.1:5500
    ```

5.  **Generate an application key:**
    ```bash
    php artisan key:generate
    ```

6.  **Run database migrations and seeders:**
    This will create the necessary tables and populate them with sample artists and artworks.
    ```bash
    php artisan migrate --seed
    ```

7.  **Link the storage directory:**
    This makes uploaded cover images publicly accessible.
    ```bash
    php artisan storage:link
    ```

8.  **Start the Laravel development server:**
    The backend will run on `http://127.0.0.1:8000`.
    ```bash
    php artisan serve
    ```

---
