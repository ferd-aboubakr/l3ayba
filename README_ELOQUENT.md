# Eloquent Migration Guide

## Setup Instructions

### 1. Install Dependencies
```bash
composer install
```

### 2. Database Configuration
Ensure your `config/config.php` has the correct database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'job_dating');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```

### 3. New Eloquent Models
- `UserEloquent` - User model with Eloquent
- `AnnonceEloquent` - Announcement model with relationships
- `EntrepriseEloquent` - Company model with relationships

### 4. New Eloquent Controller
- `StudentControllerEloquent` - Student controller using Eloquent models

### 5. Routes
- `config/routes_eloquent.php` - Routes using Eloquent controllers
- `public/index.php` updated to use Eloquent routes

### 6. Key Features

#### UserEloquent
- Mass assignment protection
- Hidden fields (password_hash)
- Type casting
- Scopes for students/admins
- Email-based lookup

#### AnnonceEloquent
- Relationship with EntrepriseEloquent
- Scopes for active/archived
- Advanced search with multiple filters
- Mass assignment protection

#### EntrepriseEloquent
- Has many announcements relationship
- Mass assignment protection

#### StudentControllerEloquent
- Uses Eloquent models instead of raw SQL
- Proper error handling
- JSON responses for AJAX

### 7. Usage Examples

#### Find user by email
```php
$user = UserEloquent::where('email', 'test@example.com')->first();
```

#### Get active announcements with company
```php
$annonces = AnnonceEloquent::with('entreprise')
    ->active()
    ->orderBy('created_at', 'desc')
    ->get();
```

#### Search announcements
```php
$annonces = AnnonceEloquent::with('entreprise')
    ->search('developer', 1, 'CDI')
    ->get();
```

### 8. Benefits of Eloquent

1. **Relationships**: Easy model relationships
2. **Query Builder**: Fluent interface for queries
3. **Mass Assignment**: Built-in protection
4. **Type Casting**: Automatic type conversion
5. **Scopes**: Reusable query constraints
6. **Events**: Model lifecycle hooks
7. **Collections**: Rich collection methods
8. **Pagination**: Built-in pagination support

### 9. Migration Path

To switch to Eloquent:
1. Update `composer.json` (done)
2. Run `composer install`
3. Update `public/index.php` to use `routes_eloquent.php` (done)
4. Test with existing functionality
5. Gradually migrate other controllers

### 10. Testing

After installation, test:
- Student login: `http://localhost/student/login`
- Student announcements: `http://localhost/student/annonces`
- Search functionality
- Filter functionality
