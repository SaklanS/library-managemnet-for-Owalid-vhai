# Library Management System

A simple, modern Library Management System built with PHP and MySQL with Bootstrap UI.

## Features

- **Dashboard**: Quick overview with statistics
- **Book Management**: Add, edit, delete books
- **Member Management**: Register and manage members
- **Issue/Return Books**: Track book borrowing
- **Reports**: 
  - Issued Books Report
  - Available Books Report
  - Overdue Books Report
  - Member Activity Report
- **Overdue Tracking**: Automatic tracking of overdue books

## Tech Stack

- **Backend**: PHP (Procedural)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **UI Components**: Bootstrap Icons

## Project Structure

```
library/
├── index.php              # Login page
├── config/
│   └── db_config.php      # Database configuration
├── database/
│   └── schema.sql         # Database schema & sample data
├── pages/
│   ├── dashboard.php      # Main dashboard
│   ├── books.php          # Book management
│   ├── members.php        # Member management
│   ├── borrow.php         # Issue/Return books
│   ├── reports.php        # Reports
│   └── logout.php         # Logout
├── api/
│   ├── books/             # Book CRUD endpoints
│   ├── members/           # Member CRUD endpoints
│   └── borrow/            # Borrow/Return endpoints
├── includes/
│   ├── header.php         # Navigation header
│   ├── sidebar.php        # Side navigation
│   └── footer.php         # Footer
└── assets/
    ├── css/
    │   └── style.css      # Custom styles
    └── js/
        └── script.js      # JavaScript utilities
```

## Setup Instructions

### Prerequisites
- XAMPP or similar PHP server
- MySQL database
- Modern web browser

### Installation Steps

1. **Copy files to web directory**
   - Copy the `library` folder to `C:\xampp\htdocs\`

2. **Create database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Import database schema: 
     - Go to Import tab
     - Select `database/schema.sql`
     - Click Import

   **Or manually run in SQL console:**
   ```sql
   -- Copy and paste content from database/schema.sql
   ```

3. **Configure database connection** (if needed)
   - Edit `config/db_config.php`
   - Update `DB_HOST`, `DB_USER`, `DB_PASS` if different

4. **Access the application**
   - Open browser and navigate to: `http://localhost/library`
   - Login with demo credentials:
     - **Username**: admin
     - **Password**: admin123

## Default Credentials

| Field | Value |
|-------|-------|
| Username | admin |
| Password | admin123 |

## Usage Guide

### Dashboard
- View quick statistics (total books, available books, issued books, overdue books)
- See members count
- View overdue books at a glance

### Books Management
- Click **"Add New Book"** to add books
- Edit or delete books from the list
- Track available quantities

### Members Management
- Register new members with details (name, roll number, department, contact, email)
- Edit or delete member records
- Easy-to-use modal forms

### Issue/Return Books
- Click **"Issue Book"** to issue a book to a member
- Select member and book from dropdown
- Set issue and due dates (default is 14 days)
- Return books when due or early
- View all active borrowings

### Reports
- **Issued Books**: All book transactions
- **Available Books**: Books currently in stock
- **Overdue Books**: Books exceeding due date
- **Member Activity**: Track member borrowing history

## Key Features

✅ **Simple & Clean UI** - Modern Bootstrap design  
✅ **Responsive** - Works on desktop and tablets  
✅ **Easy to Use** - Intuitive navigation and workflows  
✅ **Real-time Updates** - Changes reflect immediately  
✅ **Status Tracking** - Automatic overdue marking  
✅ **Multiple Reports** - Detailed analytics and insights  

## Important Notes

⚠️ **Security Notice**:
- This is a demo/presentation version
- Default password is visible in code for easy demo access
- NOT recommended for production use
- No password hashing or advanced security implemented

## Database Schema

### Books Table
- `id`: Primary Key
- `title`, `author`, `category`, `isbn`
- `quantity`: Total copies
- `available`: Current available copies

### Members Table
- `id`: Primary Key
- `name`, `roll_number`, `department`, `contact`, `email`

### Borrow_Records Table
- `id`: Primary Key
- `book_id`, `member_id`: Foreign Keys
- `issue_date`, `due_date`, `return_date`
- `status`: active / returned / overdue

### Users Table
- `id`: Primary Key
- `username`, `password`, `role`: admin/librarian

## Customization

### Change Database Credentials
Edit `config/db_config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');
```

### Change Theme Colors
Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #0d6efd;    /* Change blue */
    --secondary-color: #6c757d;  /* Change gray */
    --success-color: #198754;    /* Change green */
    --danger-color: #dc3545;     /* Change red */
    --warning-color: #ffc107;    /* Change yellow */
}
```

### Default Loan Duration
In `pages/borrow.php`, modify the due date calculation:
```html
<!-- Change '+14 days' to desired duration -->
<input type="date" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>">
```

## Troubleshooting

**Issue**: "Connection failed" error
- **Solution**: Check if MySQL is running and database is created

**Issue**: Pages not loading / 404 error
- **Solution**: Ensure files are in `C:\xampp\htdocs\library\`

**Issue**: Can't login
- **Solution**: Check if database schema is imported correctly

**Issue**: Can't issue books
- **Solution**: Ensure books have available quantity > 0

## Future Enhancements

- Password hashing and proper authentication
- Fine calculation for overdue books
- Email notifications
- Barcode/QR code integration
- Online member registration
- Advanced search and filters
- Export reports to PDF/Excel
- User roles and permissions
- Activity logs

## License

Open source - Feel free to use and modify for educational purposes.

---

**Created**: April 2026  
**Version**: 1.0
