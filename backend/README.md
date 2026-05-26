# Café Lumière - Backend

A PHP/MySQL backend for the Café Lumière website with contact form handling, menu management, user authentication, and admin dashboard.

## Features

- **Contact Form API** - Handle contact form submissions
- **Menu Management** - Create, read, update, and delete menu items
- **User Authentication** - Register and login functionality
- **Admin Dashboard** - Manage messages, menu items, and users
- **RESTful API** - All features accessible via API endpoints

## Project Structure

```
backend/
├── config/
│   ├── db.php              # Database configuration
│   └── functions.php       # Utility functions
├── models/
│   ├── User.php            # User model
│   ├── Contact.php         # Contact message model
│   └── Menu.php            # Menu items model
├── api/
│   ├── contact.php         # Contact form API
│   ├── menu.php            # Menu API
│   └── auth.php            # Authentication API
├── admin/
│   ├── index.php           # Admin dashboard
│   ├── login.php           # Admin login
│   ├── logout.php          # Admin logout
│   ├── messages.php        # Messages management
│   ├── menu.php            # Menu management
│   └── users.php           # Users management
├── setup.php               # Database setup script
├── .env.example            # Environment variables example
└── README.md               # This file
```

## Installation

### Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite enabled

### Setup Instructions

1. **Place the project in your web root**
   ```
   Copy the backend folder to your web server root
   ```

2. **Configure Database Connection**
   - Edit `config/db.php`
   - Update the following constants:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', 'your_password');
     define('DB_NAME', 'cafe_lumiere');
     ```

3. **Run Database Setup**
   - Open your browser and go to: `http://localhost/backend/setup.php`
   - This will create all necessary tables and a default admin user

4. **Access Admin Dashboard**
   - URL: `http://localhost/backend/admin/login.php`
   - Default credentials:
     - Email: `admin@cafe-lumiere.local`
     - Password: `admin123`

## API Endpoints

### Contact Form API
**Endpoint:** `/backend/api/contact.php`

**POST - Submit Contact Message**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "subject": "Inquiry about catering",
  "message": "I would like to inquire about your catering services..."
}
```

**GET - Retrieve All Messages** (Admin only - requires session)
```
GET /backend/api/contact.php
```

### Menu API
**Endpoint:** `/backend/api/menu.php`

**GET - Get All Menu Items**
```
GET /backend/api/menu.php
GET /backend/api/menu.php?category=Boissons
```

**POST - Create Menu Item** (Admin only)
```json
{
  "name": "Latte",
  "description": "Espresso with steamed milk",
  "price": 3.50,
  "category": "Boissons",
  "image_url": "https://example.com/image.jpg"
}
```

**PUT - Update Menu Item** (Admin only)
```json
{
  "id": 1,
  "name": "Latte",
  "description": "Espresso with steamed milk",
  "price": 3.75,
  "category": "Boissons",
  "image_url": "https://example.com/image.jpg",
  "available": 1
}
```

**DELETE - Delete Menu Item** (Admin only)
```
DELETE /backend/api/menu.php?id=1
```

### Authentication API
**Endpoint:** `/backend/api/auth.php`

**POST - Login**
```json
{
  "email": "admin@cafe-lumiere.local",
  "password": "admin123"
}
```

**POST - Register**
```json
{
  "username": "john_doe",
  "email": "john@example.com",
  "password": "secure_password",
  "confirm_password": "secure_password"
}
```

**POST - Logout**
```
POST /backend/api/auth.php?action=logout
```

## Frontend Integration

### Example: Submit Contact Form

```javascript
const submitContactForm = async (formData) => {
  const response = await fetch('/backend/api/contact.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      name: formData.name,
      email: formData.email,
      subject: formData.subject,
      message: formData.message
    })
  });
  
  const result = await response.json();
  return result;
};
```

### Example: Fetch Menu Items

```javascript
const getMenuItems = async (category = null) => {
  let url = '/backend/api/menu.php';
  if (category) {
    url += '?category=' + encodeURIComponent(category);
  }
  
  const response = await fetch(url);
  const result = await response.json();
  return result.data;
};
```

## Security Considerations

1. **Passwords**: All passwords are hashed using bcrypt
2. **Input Validation**: All inputs are sanitized to prevent SQL injection and XSS
3. **Session Management**: Sessions are used for admin authentication
4. **CSRF Protection**: CSRF tokens can be implemented (see `functions.php`)

## Default Credentials

⚠️ **IMPORTANT**: Change these immediately after setup!

- Email: `admin@cafe-lumiere.local`
- Password: `admin123`

## Troubleshooting

### Database Connection Error
- Check your database credentials in `config/db.php`
- Ensure MySQL is running
- Verify database exists

### Tables Not Created
- Access the setup.php page again: `http://localhost/backend/setup.php`
- Check server logs for errors

### Admin Login Not Working
- Run setup.php again to reset default credentials
- Clear browser cookies and cache

## License

This backend is part of the Café Lumière project.
