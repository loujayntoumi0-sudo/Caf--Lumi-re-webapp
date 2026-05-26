# Backend Integration Guide

This guide explains how to integrate the Café Lumière backend with your frontend.

## Quick Start

### 1. Initialize Database

First, run the setup script:
```
http://localhost/backend/setup.php
```

This will create all database tables and a default admin user.

### 2. Admin Dashboard

Access the admin panel at:
```
http://localhost/backend/admin/login.php
```

Default credentials:
- Email: `admin@cafe-lumiere.local`
- Password: `admin123`

⚠️ Change these credentials immediately!

---

## Contact Form Integration

### HTML Form Example

```html
<form id="contactForm">
    <input type="text" id="name" name="name" placeholder="Your name" required>
    <input type="email" id="email" name="email" placeholder="Your email" required>
    <input type="text" id="subject" name="subject" placeholder="Subject" required>
    <textarea id="message" name="message" placeholder="Your message" required></textarea>
    <button type="submit">Send Message</button>
</form>
```

### JavaScript Integration

```javascript
// Configuration
const BACKEND_API = './backend/api/contact.php';

// Submit contact form
document.getElementById('contactForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch(BACKEND_API, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Message sent successfully!');
            e.target.reset();
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to send message');
    }
});
```

---

## Menu API Integration

### Fetch All Menu Items

```javascript
const MENU_API = './backend/api/menu.php';

async function loadMenu() {
    try {
        const response = await fetch(MENU_API);
        const result = await response.json();
        
        if (result.success) {
            const items = result.data;
            displayMenuItems(items);
        }
    } catch (error) {
        console.error('Error loading menu:', error);
    }
}

function displayMenuItems(items) {
    const container = document.getElementById('menuContainer');
    
    items.forEach(item => {
        const itemHtml = `
            <div class="menu-item">
                <h3>${item.name}</h3>
                <p>${item.description}</p>
                <div class="price">${item.price} €</div>
                <small>${item.category}</small>
            </div>
        `;
        container.innerHTML += itemHtml;
    });
}

// Load menu on page load
document.addEventListener('DOMContentLoaded', loadMenu);
```

### Fetch Menu by Category

```javascript
async function loadMenuByCategory(category) {
    try {
        const response = await fetch(
            `${MENU_API}?category=${encodeURIComponent(category)}`
        );
        const result = await response.json();
        
        if (result.success) {
            displayMenuItems(result.data);
        }
    } catch (error) {
        console.error('Error loading menu:', error);
    }
}

// Example usage
loadMenuByCategory('Boissons');
```

---

## Authentication Integration

### Login

```javascript
const AUTH_API = './backend/api/auth.php';

async function login(email, password) {
    try {
        const response = await fetch(`${AUTH_API}?action=login`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email: email,
                password: password
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            console.log('Logged in as:', result.data.username);
            return result.data;
        } else {
            console.error('Login failed:', result.message);
            return null;
        }
    } catch (error) {
        console.error('Error:', error);
        return null;
    }
}
```

### Register

```javascript
async function register(username, email, password, confirmPassword) {
    if (password !== confirmPassword) {
        alert('Passwords do not match');
        return null;
    }
    
    try {
        const response = await fetch(`${AUTH_API}?action=register`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                username: username,
                email: email,
                password: password,
                confirm_password: confirmPassword
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Registration successful! Please log in.');
            return true;
        } else {
            alert('Registration failed: ' + result.message);
            return false;
        }
    } catch (error) {
        console.error('Error:', error);
        return false;
    }
}
```

### Logout

```javascript
async function logout() {
    try {
        const response = await fetch(`${AUTH_API}?action=logout`, {
            method: 'POST'
        });
        
        const result = await response.json();
        
        if (result.success) {
            console.log('Logged out successfully');
            window.location.href = 'login.html';
        }
    } catch (error) {
        console.error('Error:', error);
    }
}
```

---

## Admin Dashboard Features

### Contact Messages Management
- View all contact messages
- Mark messages as read/new
- Reply to messages via email
- View message details

### Menu Management
- Add new menu items
- Edit existing items
- Delete items
- Manage item availability
- Organize by category

### User Management
- View all users
- Create new admin users
- Delete users

---

## API Response Format

All API endpoints return JSON in the following format:

### Success Response
```json
{
    "success": true,
    "message": "Operation successful",
    "data": {
        // Response data here
    }
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error description",
    "data": []
}
```

---

## CORS Support

All API endpoints support CORS headers, allowing requests from:
- Same origin
- Any origin (*)

If you need to restrict CORS, edit the headers in each API file.

---

## Security Best Practices

1. **Change Default Credentials** - Change admin password after first login
2. **Use HTTPS** - Always use HTTPS in production
3. **Sanitize Input** - All inputs are automatically sanitized server-side
4. **Validate Input** - Always validate on client-side before sending
5. **Session Security** - Admin sessions are protected
6. **Database Security** - Use strong database passwords

---

## Troubleshooting

### API Returns 404
- Check the path: `/backend/api/contact.php`
- Verify the backend folder is in the root directory

### Contact Form Not Working
- Check browser console for errors
- Verify database is running
- Check `backend/logs/error.log` for server errors

### Admin Dashboard Not Loading
- Ensure PHP sessions are enabled
- Check default credentials are correct
- Clear browser cookies

### Menu Not Displaying
- Verify menu items exist in database
- Check API response in browser console
- Run setup.php again to add sample data

---

## Support

For issues or questions, check:
1. Backend README.md for detailed setup instructions
2. API endpoint documentation in `backend/index.php`
3. Browser console for JavaScript errors
4. Server logs for PHP errors
