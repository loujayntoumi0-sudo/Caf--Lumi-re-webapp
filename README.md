# Café-Lumière Web Application

[![PHP Version](https://img.shields.io/badge/PHP-7.4+-777BB4.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1.svg)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## Overview

Café-Lumière is a production-ready café management web application that combines an elegant customer-facing interface with a comprehensive administrative dashboard. Built with industry-standard technologies, it delivers seamless menu management, user administration, and customer communication tools.

## Features

### Customer Portal
- Responsive landing page with café presentation
- Dynamic menu browsing interface
- Contact form with automated message handling
- Mobile-first responsive design

### Admin Dashboard
- Secure authentication system
- Menu item management (Create, Read, Update, Delete)
- User account administration
- Customer message tracking and management
- Session-based access control

### Technical Architecture
- RESTful API for frontend-backend communication
- MVC architectural pattern
- MySQL database with migration support
- Environment-based configuration
- Apache-friendly routing with `.htaccess`

## Technology Stack

| Category | Technologies |
|----------|-------------|
| Backend | PHP 7.4+ |
| Database | MySQL 5.7+ |
| Frontend | HTML5, CSS3, JavaScript |
| Server | Apache with mod_rewrite |
| Architecture | MVC, REST API |

## Project Structure
Café-Lumière/
├── backend/
│ ├── admin/ # Admin panel controllers
│ ├── api/ # REST API endpoints
│ ├── config/ # Configuration files
│ ├── controllers/ # Business logic
│ ├── models/ # Database interactions
│ └── views/ # Template files
├── frontend/
│ ├── accueil.html # Home page
│ ├── menu.html # Menu display
│ ├── contact.html # Contact form
│ └── style.css # Global styles
├── logs/ # Application logs
├── .env.example # Environment template
├── .htaccess # Apache rewrite rules
├── index.php # Application entry point
├── setup.php # Installation script
└── migrate.php # Database migration tool

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache server with mod_rewrite enabled
- Composer (optional, for dependency management)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/Cafe-Lumiere-webapp.git
   cd Cafe-Lumiere-webapp
   
2. Configure environment
  cp .env.example .env
  # Edit .env with your database credentials

3. Set up database
   php setup.php
   php migrate.php
   
4. Configure Apache
   Point document root to project directory
   Ensure .htaccess overrides are enabled
   Enable mod_rewrite module

5.Set permissions
  chmod 755 logs/
  chmod 644 .env
  
6. Access the application

Customer portal: http://localhost/Cafe-Lumiere

Admin panel: http://localhost/Cafe-Lumiere/backend/login.php

API Endpoints
Endpoint	Method	Description
/api/menu	GET	Retrieve all menu items
/api/menu/{id}	GET	Retrieve specific menu item
/api/contact	POST	Submit contact form message
/api/auth/login	POST	Authenticate admin user
Security Features
Password hashing with bcrypt

Prepared statements for SQL injection prevention

XSS protection through output escaping

CSRF token implementation

Session security with regeneration

Environment variable isolation



  
