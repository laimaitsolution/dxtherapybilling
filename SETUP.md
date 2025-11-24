# Quick Setup Guide

## Step-by-Step Installation

### 1. Install Dependencies
```bash
composer install
```

### 2. Configure Environment
Create `.env` file (if not exists) and set:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dxtherapy
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Create Database
Create MySQL database named `dxtherapy` (or update DB_DATABASE in .env)

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Seed Default Users (Optional)
```bash
php artisan db:seed
```

This creates:
- Admin: admin@dxtherapy.com / password
- Staff: staff@dxtherapy.com / password

### 7. Start Server
```bash
php artisan serve
```

### 8. Access Application
Open browser: http://localhost:8000

Login with:
- Email: admin@dxtherapy.com
- Password: password

## Important Notes

1. **Change default passwords** after first login
2. **Storage permissions**: Ensure `storage` and `bootstrap/cache` are writable
3. **Database**: Make sure MySQL is running before migrations

## Troubleshooting

### Database Connection Error
- Verify MySQL service is running
- Check database credentials in `.env`
- Ensure database exists

### Permission Errors
```bash
chmod -R 775 storage bootstrap/cache
```

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## Next Steps

1. Login as admin
2. Add customers, therapies, medicines, and doctors
3. Create invoices
4. View reports and dashboard

For detailed documentation, see README.md

