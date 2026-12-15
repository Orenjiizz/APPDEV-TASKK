# Book Management System

A simple PHP 8.2 and MySQL 8.0 Book Management System running on Docker.

## How to Run

1. Create your `.env` file:
   ```bash
   cp .env.example .env
   ```
2. Start the containers:
   ```bash
   docker compose up -d --build
   ```
3. Open in your browser:
   - App: `http://localhost:8080`
   - phpMyAdmin: `http://localhost:8081`
