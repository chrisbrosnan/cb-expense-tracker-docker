# Expense Tracker App

## Structure

The structure consists of a Docker build hosting a backend on Slim PHP, a frontend on React/Next JS, phpMyAdmin, nginx and MySQL.

## Credentials

Credentials for 2 test users have been created, with the {email}/{password} below for each:

_user1@example.com / P@ssw0rd123!_
_user2@example.com / W0rdp@ss123!_

Login at `http://localhost:8080/login`

Your can also register a new user on `http://localhost:3000/register`

### Backend

The backend is built on Slim PHP and has routes for authentication and storing of data on tokens, expenses, users, and expenses categories.

### Frontend 

The frontend is built on Next JS as a basic app and has three templates: page.tsx (home), login/page.tsx, register/page.tsx

### Docker

To run the application, at the root of the application run the following command: 

`docker compose up`

This will start the services as specified. 

### System requirements

* Docker (unless running alternative version)

## Alternatively

If running the Docker build encounters a problem or you are unable to do so, you can also run the application in the following way:

1. Download this repo
2. Navigate to `backend` folder in the repo in terminal: "`cd backend`"
3. Run composer install
3. `cd public`
4. Run the following command `cd public/ && php -S localhost:8888`
5. Upload database dump from /docker/mysql/init.sql to local MySQL instance
6. Change credentials as necessary in `backend/src/Database.php` . In live applications this should be stored in a .env file
7. Navigate to frontend `cd ../../frontend` 
8. Run `npm install && npm run dev`
9. Access app from frontend

*NOTE: Routes for api and frontend may differ on local systems. If you need to change the API route in Next js, change it in docker-compose.yml (line 15 and line 20)*