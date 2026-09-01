# Newton Academy

Newton Academy is a learning management website developed as a personal web development project.

## About the Project

The project provides a basic learning platform where registered users can create an account, log in, manage their profile, and access different sections of the website.

The project was built to practice full-stack web development using PHP, MySQL, HTML, CSS, and JavaScript.

## Features

### User Authentication

* User registration
* SignUp
* Login and logout
* Remember-me login
* Email verification
* Password reset
* Change password
* Session-based authentication

### User Profile

* View profile information
* Edit profile information
* Profile photo upload
* Change password

### Students Section

* Display enrolled students
* Student information
* Student profile photos
* Search students
* Filter students
* Student status information

### Other Website Sections

* Dashboard
* Courses
* Materials
* Certificates
* Account menu
* Notifications interface

## Technologies Used

* HTML
* CSS
* JavaScript
* PHP
* MySQL
* PDO
* XAMPP
* Font Awesome

## Database

The project uses MySQL as its database.

PHP communicates with the database using PDO and prepared statements.

## Security

The project includes several basic security practices:

* Password hashing using PHP's password hashing functions
* Password verification
* Session-based authentication
* Remember-me authentication using tokens
* CSRF tokens for protected forms
* Prepared SQL statements
* HTML output escaping using `htmlspecialchars()`

## Project Structure

The main project contains PHP pages for authentication, profiles, students, and other website sections, along with CSS and JavaScript files.

User-uploaded profile photos are stored inside the `upload/profile` directory.

## Running the Project Locally

The project was developed using XAMPP.

The project files can be placed inside the XAMPP `htdocs` directory and accessed through a local Apache server.

The MySQL database must also be configured before using the database-dependent features.

## Project Status

The main planned functionality of the project has been completed.

This project was created as a learning project to gain practical experience with PHP, MySQL, frontend development, authentication, sessions, database interaction, and basic web security.

## Future Improvements

Possible future improvements could include:

* More advanced student management
* Course management
* Real notification functionality
* Improved deployment
* Additional security hardening
* More dynamic LMS features

## Author
Amna-Khan

Newton Academy was developed as a personal learning project.
## Live Demo

[Visit Newton Academy](https://newtonacademy.ct.ws/Accadmywbsite/2ndweb.html)
