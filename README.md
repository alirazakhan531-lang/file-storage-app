📂 File Storage App (Laravel 9 + Sanctum)

A simple Dropbox-like file storage API built with Laravel 9 and Sanctum for authentication.
Users can register, login, upload, list, download, and delete files securely.

🚀 Features

✅ User registration & login (token-based authentication via Laravel Sanctum)

✅ Upload files with metadata (name, size, MIME type, path)

✅ List all uploaded files for the authenticated user

✅ Download files

✅ Delete files

🛠️ Installation

Clone the repo:

git clone https://github.com/<your-username>/<your-repo>.git
cd <your-repo>


Install dependencies:

composer install
npm install && npm run dev


Copy environment file and configure:

cp .env.example .env
php artisan key:generate


Update .env with your database details, e.g.:

DB_CONNECTION=sqlite
# or
DB_CONNECTION=mysql
DB_DATABASE=your_db
DB_USERNAME=root
DB_PASSWORD=


Run migrations:

php artisan migrate


Serve the app:

php artisan serve

🔑 Authentication

This project uses Laravel Sanctum for API token authentication.

Register → receive an API token

Login → receive an API token

Pass token in the Authorization header as Bearer <token> for all protected routes

📡 API Endpoints
🔐 Auth
Register
POST /api/register


Body (JSON):

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password"
}


Response:

{
  "user": { ... },
  "token": "your-api-token"
}

Login
POST /api/login


Body (JSON):

{
  "email": "john@example.com",
  "password": "password"
}


Response:

{
  "user": { ... },
  "token": "your-api-token"
}

Logout
POST /api/logout
Authorization: Bearer <token>

📂 Files
Upload File
POST /api/files
Authorization: Bearer <token>
Content-Type: multipart/form-data


Body:

file: <your-file>

List Files
GET /api/files
Authorization: Bearer <token>

Download File
GET /api/files/{id}/download
Authorization: Bearer <token>

Delete File
DELETE /api/files/{id}
Authorization: Bearer <token>

📦 Tech Stack

Laravel 9

Laravel Sanctum (Auth)

SQLite / MySQL (Database)

PHP 8+

🤝 Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.
