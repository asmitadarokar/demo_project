# Demo Project

This project is developed as part of the technical assignment. It demonstrates CRUD operations using Core PHP and MySQL along with a responsive and interactive user interface.

## Technologies Used

### Backend
- Core PHP
- MySQL

### Frontend
- HTML5
- CSS3
- Bootstrap 5
- jQuery
- AJAX

## Features

- Navigation Header CRUD functionality
- Slider CRUD functionality
- Responsive design for Desktop and Mobile views
- Single-page experience using AJAX (without page reload)
- Dynamic navigation and slider content fetched from database
- Desktop view with tabs and synchronized image section
- Mobile view with accordion layout and background images
- Clean and user-friendly interface

## Project URLs

### Main Application
URL = > http://localhost:8080/demo_project/

This URL displays the main frontend section with responsive layouts for desktop and mobile devices.

### Admin Panel
URL=>http://localhost:8080/demo_project/admin

The admin panel is used to manage:

- Navigation Header
- Slider content
- Images and related information

## Database

Import the provided SQL file into MySQL and update database credentials in:
admin/db.php
Then Update Base URL in:
config.php

## How to Run

1. Copy the project folder into your XAMPP htdocs directory.
2. Start Apache and MySQL.
3. Import the database.
4. Update database connection details in "admin/db.php"
5. Access the project using: http://localhost:8080/demo_project/

## Technical questions Answers
1. = >
    I spent around 3 days (approximately 22–24 hours) completing the assignment. Since I noticed the email a day after it was sent, I started working on it immediately and focused on implementing all the required functionality. With additional time, I would have made more sections configurable from the admin panel, added proper validation and error handling, improved code reusability, and enhanced the UI and overall user experience.
2. = > 
    I would start by identifying where the slowdown is occurring by checking application logs, database queries, and server resource usage. I would analyze slow queries, verify indexes, and review recent changes that might have affected performance. In my experience, I have encountered situations where pages were loading slowly due to large datasets and inefficient queries. By optimizing SQL queries and reviewing the data retrieval logic, I was able to improve the response time.
3. = >
    {
    "name": "Asmita Darokar",
    "role": "Software Developer",
    "experience": "4+ years",
    "primary_skills": ["PHP","CodeIgniter","Laravel","MySQL","JavaScript","jQuery","AJAX","HTML","CSS","Bootstrap"],
    "strengths": ["Problem Solving","Quick Learner","Team Collaboration"],
    }

Thank you for reviewing my submission.