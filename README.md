# DX Therapy Center Management System

A comprehensive Laravel-based therapy center management system with customer management, therapy tracking, medicine inventory, invoice management, and reporting capabilities.

## Features

### 1. Admin Panel
- Secure authentication system
- Role-based access control (Admin & Staff)
- Responsive Bootstrap design

### 2. Customer Information Module
- Add, edit, update, delete customer profiles
- Store customer Name, Mobile Number, Address, Email
- View customer history (therapy sessions, invoices, medicine purchases)

### 3. Therapy Management Module
- Therapy master list management
- Therapy pricing setup
- Therapy timeline/duration setup
- Active/Inactive therapy status

### 4. Medicine Inventory Management
- Medicine entry with name, company, expiry date, price, stock quantity
- Auto stock deduction when medicine is issued
- Real-time stock updates
- Expiry & low-stock notifications (dashboard alerts with red highlight)
- Medicine category support

### 5. Doctor Management Module
- Doctor profile management (name, education, professional background, contact details)
- Assign doctors to invoices/therapies

### 6. Therapy Invoice Management
- Invoice creation with multiple therapies as line items
- Assign doctor to invoice
- Draft status initially, can be completed later
- Auto-calculation of totals and discounts
- Due management (paid amount, outstanding amount)
- Payment tracking and updates

### 7. Medicine Invoice Management
- Medicine sale entry with multiple medicines
- Select doctor issuing medicine
- Dosage/take instructions
- Auto stock deduction
- Alerts & validation (prevent issuing more than available stock)
- Payment and due tracking

### 8. User Management & RBAC
- Admin: Full system access
- Staff: Can create invoices, limited access to sensitive modules
- User creation, editing, suspension
- Activity logs for auditing

### 9. Dashboard & Reports
- Total customers, therapies today, medicines sold today
- Low stock notifications (red highlight)
- Pending dues
- Upcoming therapy timeline
- Daily/Monthly therapy reports
- Sales reports (therapy + medicine)
- Due collection reports
- Expiry reports

## Technology Stack

- **Backend**: Laravel 12 (Latest LTS)
- **Database**: MySQL
- **Frontend**: Bootstrap 5.3 (Fully responsive, mobile-first)
- **Authentication**: Laravel Authentication
- **Architecture**: RESTful API structure, MVC pattern

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL
- XAMPP (or similar local server)

### Setup Instructions

1. **Clone/Download the project**
   ```bash
   cd dxtherapy
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Configure Environment**
   - Copy `.env.example` to `.env` (if not exists)
   - Update `.env` file with your database credentials:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=dxtherapy
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Create Database**
   - Create a MySQL database named `dxtherapy`
   - Or update the database name in `.env` if you prefer a different name

6. **Run Migrations**
   ```bash
   php artisan migrate
   ```

7. **Create Admin User (Optional - Use Tinker)**
   ```bash
   php artisan tinker
   ```
   Then run:
   ```php
   \App\Models\User::create([
       'name' => 'Admin',
       'email' => 'admin@dxtherapy.com',
       'password' => bcrypt('password'),
       'role' => 'admin',
       'is_active' => true
   ]);
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

9. **Access the Application**
   - Open browser and go to: `http://localhost:8000`
   - Login with the admin credentials created above

## Default Login Credentials

After creating the admin user via tinker:
- **Email**: admin@dxtherapy.com
- **Password**: password

**Important**: Change the default password after first login!

## Project Structure

```
dxtherapy/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # All controllers
│   │   └── Middleware/      # RBAC middleware
│   └── Models/              # Eloquent models
├── database/
│   └── migrations/          # Database migrations
├── resources/
│   └── views/              # Blade templates
│       ├── layouts/        # Master layout
│       ├── auth/           # Authentication views
│       ├── customers/      # Customer views
│       ├── therapies/      # Therapy views
│       ├── medicines/      # Medicine views
│       ├── doctors/        # Doctor views
│       ├── therapy-invoices/  # Therapy invoice views
│       ├── medicine-invoices/ # Medicine invoice views
│       ├── reports/        # Report views
│       └── users/          # User management views
└── routes/
    └── web.php             # Application routes
```

## Key Features Implementation

### Role-Based Access Control
- Admin users have full access to all modules
- Staff users can create invoices but have limited access to system configuration
- Middleware: `AdminMiddleware` protects admin-only routes

### Stock Management
- Automatic stock deduction when medicines are sold
- Low stock alerts on dashboard
- Expiry date tracking with notifications

### Invoice System
- Therapy invoices start as "Draft" and can be completed later
- Medicine invoices automatically deduct stock
- Payment tracking with due amount calculation

### Reports
- Daily/Monthly therapy reports
- Combined sales reports
- Due collection reports
- Medicine expiry reports

## Usage Guide

### Creating a Customer
1. Navigate to **Customers** → **Add New Customer**
2. Fill in customer details (Name and Mobile are required)
3. Save

### Adding a Therapy
1. Navigate to **Therapies** → **Add New Therapy**
2. Enter therapy name, price, duration
3. Set active/inactive status
4. Save

### Managing Medicines
1. Navigate to **Medicines** → **Add New Medicine**
2. Enter medicine details including expiry date and stock quantity
3. Set low stock threshold
4. Save

### Creating Therapy Invoice
1. Navigate to **Therapy Invoices** → **Create**
2. Select customer and doctor
3. Add multiple therapies as line items
4. Invoice starts as "Draft"
5. Complete invoice when therapy is done
6. Update payment as needed

### Creating Medicine Invoice
1. Navigate to **Medicine Invoices** → **Create**
2. Select customer and doctor
3. Add medicines with quantities
4. System automatically deducts stock
5. Add dosage instructions
6. Save invoice

## Database Schema

Key tables:
- `users` - System users (admin/staff)
- `customers` - Customer information
- `therapies` - Therapy master data
- `medicines` - Medicine inventory
- `doctors` - Doctor profiles
- `therapy_invoices` - Therapy invoices
- `therapy_invoice_items` - Therapy invoice line items
- `medicine_invoices` - Medicine invoices
- `medicine_invoice_items` - Medicine invoice line items
- `activity_logs` - System activity tracking

## Security Features

- Password hashing (bcrypt)
- CSRF protection
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade templating)
- Role-based access control
- Session management

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (responsive design)

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `.env`
- Ensure database `dxtherapy` exists

### Migration Errors
- Clear config cache: `php artisan config:clear`
- Check database permissions
- Verify all migration files are present

### Permission Issues
- Ensure `storage` and `bootstrap/cache` directories are writable
- Run: `chmod -R 775 storage bootstrap/cache`

## Future Enhancements (Optional)

- SMS notification integration
- Email notifications
- PDF export for invoices
- Excel export for reports
- Dark mode toggle
- Document attachment support
- Advanced analytics dashboard

## Support

For issues or questions, please check:
1. Laravel documentation: https://laravel.com/docs
2. Bootstrap documentation: https://getbootstrap.com/docs

## License

This project is proprietary software for DX Therapy Center.

---

**Version**: 1.0.0  
**Last Updated**: 2024
