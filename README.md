# Rating & Review System

A full-stack web application that allows users to register, log in, create posts, and add or update ratings and reviews on them. Built using PHP and MySQL.

## Features

- User registration and login (authentication)
- Create, view, edit, and update posts
- Add and update ratings/reviews on posts
- Responsive frontend built with HTML, CSS, and JavaScript
- Modular code structure with reusable components

## Tech Stack

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Server:** XAMPP (Apache + MySQL)

## How to Run Locally

1. Install [XAMPP](https://www.apachefriends.org/)
2. Clone this repository into your `htdocs` folder:
git clone https://github.com/Rick8715/rating-review-system.git
3. Start Apache and MySQL from the XAMPP control panel
4. Import the database:
   - Open phpMyAdmin
   - Create a new database
   - Import the `reviews_db.sql` file included in this repository
5. Open your browser and go to:
http://localhost/rating-review-system

## Project Structure
mini_projects/
├── components/     # Reusable PHP components (header, footer, alerts, etc.)
├── css/            # Stylesheets
├── js/             # JavaScript files
├── login.php
├── register.php
├── add_review.php
├── update_review.php
├── all_posts.php
├── view_post.php
├── edit_post.php
└── update.php

## Author
Built by Rick as a personal project.
