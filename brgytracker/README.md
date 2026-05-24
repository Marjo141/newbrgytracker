# Barangay Borrow Checker Management System

A simple PHP/MySQL system to manage barangay item borrowing and returns.

## Setup

1. Copy the project into your XAMPP `htdocs` folder if not already there.
2. Open `http://localhost/brgy tracker` in your browser.
3. Create the database and tables using the `db.sql` script.
   - In phpMyAdmin, import `db.sql`, or run it from the MySQL command line.

## Features

- **Professional Login Interface**: Modern design with barangay logo and responsive layout
- **Role-based Access Control**: Admin and regular user permissions
- **Item Inventory Management**: Track available quantities and borrowing history
- **Borrower Management**: Maintain records of barangay residents/borrowers
- **Loan Tracking**: Record borrow and return transactions with due dates
- **Dashboard**: Overview of system statistics and recent activity
- **REST API**: Programmatic access for mobile apps and integrations
 
## API Endpoints

The system includes REST API endpoints for programmatic access:

### Authentication
- `POST /api/login` - Login with JSON: `{"username": "admin", "password": "admin123"}`
- `POST /api/logout` - Logout (requires authentication)

### Items Management (Admin only)
- `GET /api/items` - List all items
- `POST /api/items` - Create item: `{"name": "Item Name", "description": "Description", "total_quantity": 10}`
- `PUT /api/items` - Update item: `{"id": 1, "name": "Updated Name", "total_quantity": 15}`
- `DELETE /api/items?id=1` - Delete item

### Borrowers Management (Admin only)
- `GET /api/borrowers` - List all borrowers
- `POST /api/borrowers` - Create borrower: `{"name": "John Doe", "address": "Address", "phone": "1234567890"}`
- `PUT /api/borrowers` - Update borrower: `{"id": 1, "name": "Updated Name"}`
- `DELETE /api/borrowers?id=1` - Delete borrower

### Loans Management
- `GET /api/loans` - List all loans with borrower/item details
- `POST /api/loans` - Borrow item: `{"borrower_id": 1, "item_id": 1, "quantity": 2, "due_date": "2024-12-31", "notes": "Optional notes"}`
- `PUT /api/loans` - Return item: `{"id": 1}`

### Dashboard
- `GET /api/dashboard` - Get statistics and recent loans

### API Usage Notes
- All requests require authentication except login
- Use JSON content type for POST/PUT requests
- CORS enabled for cross-origin requests
- Returns JSON responses with `success`, `message`, and `data` fields
- HTTP status codes: 200 (success), 400 (bad request), 401 (unauthorized), 403 (forbidden), 404 (not found), 405 (method not allowed), 500 (server error)

## Pages

- `login.php` - admin login
- `dashboard.php` - summary and recent loans
- `items.php` - add/edit/delete inventory items
- `borrowers.php` - add/edit/delete borrower records
- `borrow.php` - record item borrowing
- `return.php` - process returned items
- `history.php` - view loan history

## API Directory

- `api/` - REST API endpoints for programmatic access

## Notes

- Update `includes/config.php` if your MySQL password or host differs from the default XAMPP settings.
- Make sure PHP sessions are enabled in your environment.
