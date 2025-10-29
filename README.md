# ViTech Banking System

## Overview
This is a comprehensive banking system with a modern frontend and secure user authentication system.

## System Structure

### Frontend (Official Landing Page)
- **Location**: `/frontend/`
- **Purpose**: Modern banking website with Cauldron theme
- **Features**: 
  - Responsive design optimized for mobile devices
  - Login form integrated with user authentication
  - Registration links pointing to signup system
  - Professional banking interface

### User Authentication System
- **Location**: `/user/`
- **Purpose**: Secure user login and account management
- **Features**:
  - User login with email/account number
  - Admin panel for system management
  - User dashboard for account operations
  - Session management and security

### Registration System
- **Location**: `/signup/`
- **Purpose**: New user registration
- **Features**:
  - Multi-step registration process
  - Form validation
  - Email verification

## How It Works

1. **Root Access**: Visiting the root URL (`/`) automatically redirects to the frontend
2. **Frontend**: Users see the modern banking website with login form
3. **Login**: Login form submits to the user authentication system
4. **Authentication**: Users are redirected to appropriate dashboard based on role
5. **Registration**: New users can register through the signup system

## Key Features

- **Mobile-First Design**: Optimized for mobile banking experience
- **Secure Authentication**: Integrated with existing user management system
- **Professional UI**: Modern banking interface with Cauldron theme
- **Seamless Navigation**: Proper routing between frontend and user areas
- **Session Management**: Proper PHP session handling

## File Structure

```
/
├── index.php (redirects to frontend)
├── .htaccess (URL routing rules)
├── frontend/ (official frontend)
│   ├── index.php (main landing page)
│   ├── assets/ (CSS, JS, images)
│   └── other pages...
├── user/ (authentication system)
│   ├── index.php (login page)
│   ├── admin/ (admin panel)
│   └── account/ (user dashboard)
├── signup/ (registration system)
└── assets/ (shared resources)
```

## Setup Instructions

1. Ensure all files are uploaded to your web server
2. Configure database connection in `/user/admin/conf/config.inc.php`
3. Set proper file permissions
4. Access the system through the root URL

## Security Features

- Password hashing with HMAC SHA-256
- Session management
- Input sanitization
- SQL injection prevention
- XSS protection

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Mobile browsers
- Responsive design for all screen sizes
