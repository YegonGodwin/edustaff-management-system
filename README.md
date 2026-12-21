# Teacher Management and Deployment System

A comprehensive web-based system for managing teachers and their deployments across educational institutions.

## Features

- **Teacher Management**: Complete CRUD operations for teacher records
- **School Management**: Track schools and their details
- **Deployment Tracking**: Manage teacher assignments to schools
- **Transfer Requests**: Handle teacher transfer applications
- **Leave Management**: Track and approve teacher leave requests
- **Performance Evaluations**: Record and monitor teacher performance
- **User Authentication**: Secure login system with role-based access

## Tech Stack

- **Backend**: PHP 8.0+
- **Frontend**: Bootstrap 5, JavaScript, HTML5, CSS3
- **Database**: MySQL/MariaDB
- **Architecture**: MVC Pattern with custom routing

## Project Structure

```
teacher-management-system/
├── config/              # Configuration files
│   ├── app.php         # Application settings
│   └── database.php    # Database configuration
├── database/           # Database schemas and migrations
│   └── schema.sql      # Database schema
├── public/             # Public web root
│   ├── index.php       # Application entry point
│   └── assets/         # Static assets (CSS, JS, images)
├── routes/             # Route definitions
│   └── web.php         # Web routes
├── src/                # Application source code
│   ├── Controllers/    # Controller classes
│   ├── Models/         # Model classes
│   └── Core/           # Core framework classes
├── views/              # View templates
│   ├── layouts/        # Layout templates
│   └── errors/         # Error pages
├── vendor/             # Composer dependencies
├── .env.example        # Environment variables template
└── composer.json       # Composer configuration
```

## Installation

### Prerequisites

- PHP 8.0 or higher
- MySQL/MariaDB
- Apache/Nginx web server (or XAMPP)
- Composer

### Setup Steps

1. **Clone or download the project**
   ```bash
   cd C:\xampp\htdocs\teacher-management-system
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   - Copy `.env.example` to `.env`
   - Update database credentials in `.env`

4. **Create database**
   - Import `database/schema.sql` into your MySQL database
   ```bash
   mysql -u root -p < database/schema.sql
   ```

5. **Configure web server**
   - Ensure document root points to the `public` folder
   - Enable mod_rewrite for Apache

6. **Access the application**
   ```
   http://localhost/teacher-management-system/public/
   ```

### Default Login

- **Username**: admin
- **Password**: admin123
- ⚠️ **Change this password immediately in production!**

## Configuration

### Database Configuration
Edit `config/database.php` or set environment variables:
- `DB_HOST`: Database host (default: localhost)
- `DB_PORT`: Database port (default: 3306)
- `DB_NAME`: Database name (default: teacher_management)
- `DB_USER`: Database username (default: root)
- `DB_PASS`: Database password

### Application Configuration
Edit `config/app.php` for:
- Application name
- Base URL
- Session settings
- Pagination settings

## Usage

### Managing Teachers
1. Navigate to **Teachers** menu
2. Click **Add New Teacher** to create a teacher record
3. Fill in required information (name, qualifications, etc.)
4. Save and view teacher details

### Creating Deployments
1. Navigate to **Deployments** menu
2. Click **New Deployment**
3. Select teacher and school
4. Set deployment details and dates
5. Submit for approval

### Tracking Performance
1. Access teacher profile
2. Navigate to **Evaluations** tab
3. Add performance evaluation
4. Rate on multiple criteria
5. Save evaluation record

## Development

### Adding New Routes
Edit `routes/web.php`:
```php
$router->get('/your-route', [YourController::class, 'method']);
$router->post('/your-route', [YourController::class, 'method']);
```

### Creating Controllers
Create new controller in `src/Controllers/`:
```php
namespace App\Controllers;

use App\Core\View;

class YourController {
    public function index() {
        View::renderWithLayout('your-view', ['data' => $data]);
    }
}
```

### Creating Models
Create new model in `src/Models/`:
```php
namespace App\Models;

use App\Core\Model;

class YourModel extends Model {
    protected string $table = 'your_table';
}
```

## Security Considerations

- Always use prepared statements (included in base Model)
- Validate and sanitize all user inputs
- Use HTTPS in production
- Change default passwords
- Enable secure session settings
- Keep PHP and dependencies updated
- Implement proper access control

## Contributing

1. Create feature branches
2. Follow PSR-12 coding standards
3. Test thoroughly before submitting
4. Document new features

## License

This project is proprietary software. All rights reserved.

## Support

For issues and questions, please contact the development team.
