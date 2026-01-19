# AgriBiz Management System

Comprehensive agricultural business management system built with Laravel. Features farmer management, produce purchases/sales tracking, loan management, inventory control, multi-branch operations, and financial reporting. Designed for agricultural cooperatives, produce buyers, and farming businesses to streamline their operations.

## Features

- 🌾 **Farmer Management**: Complete farmer registration and profile management
- 📦 **Purchase & Sales Tracking**: Track produce purchases from farmers and sales to customers
- 💰 **Loan Management**: Manage farmer loans and track repayments
- 📊 **Inventory Control**: Real-time inventory tracking across branches
- 🏢 **Multi-Branch Operations**: Support for multiple branch locations
- 👥 **Employee Management**: Staff records and salary payment tracking
- 📈 **Financial Reporting**: Comprehensive reports and analytics
- 🔒 **Role-Based Access Control**: Secure access management with permissions
- 📱 **Responsive Design**: Works on desktop, tablet, and mobile devices

## Tech Stack

- **Backend**: Laravel 12.x
- **Frontend**: Blade Templates, Bootstrap 5
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Charts**: Chart.js
- **Icons**: Font Awesome

## Requirements

- PHP >= 8.2
- MySQL >= 8.0
- Composer
- Node.js & NPM

## Installation

1. Clone the repository:
```bash
git clone https://github.com/COTE-PROJECTS/agribiz-management-system.git
cd agribiz-management-system
```

2. Install PHP dependencies:
```bash
composer install
```

3. Copy the environment file:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Configure your database in the `.env` file:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agribiz_db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. Run database migrations and seeders:
```bash
php artisan migrate --seed
```

7. Install and compile frontend assets:
```bash
npm install
npm run build
```

8. Start the development server:
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Default Login Credentials

- **Admin**: admin@example.com / password
- **Manager**: manager@example.com / password
- **Staff**: staff@example.com / password

## Key Modules

### Farmer Management
- Register new farmers with complete profiles
- Track farmer codes and contact information
- Manage farmer documents and certifications

### Purchase Management
- Record produce purchases from farmers
- Generate unique purchase numbers
- Link purchases to farmer loans
- Track purchase history and patterns

### Sales Management
- Record sales transactions
- Manage customer information
- Generate sales invoices
- Track revenue and profitability

### Loan Management
- Create and manage farmer loans
- Track loan repayments
- Calculate interest and penalties
- Generate loan statements

### Inventory Management
- Real-time stock levels
- Multi-branch inventory tracking
- Stock alerts and minimum levels
- Inventory movement reports

### Financial Reports
- Purchase reports by date/branch/farmer
- Sales analytics and trends
- Loan portfolio reports
- Profit and loss statements
- Branch performance comparisons

## Security Features

- Role-based access control (Admin, Manager, Staff)
- Activity logging for audit trails
- Secure password hashing
- CSRF protection
- XSS prevention

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is proprietary software. All rights reserved.

## Support

For support and inquiries, please contact the development team.

---

Built with ❤️ by COTE PROJECTS