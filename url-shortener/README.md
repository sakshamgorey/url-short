# 🔗 URL Shortener Application

A modern, full-stack URL shortening service built with Laravel, React, and Inertia.js. Features a clean admin interface, real-time analytics, and robust error handling.

## Features

### Public Features
- **URL Shortening**: Enter a long URL and get a short link
- **Duplicate Detection**: Same URLs return existing short codes
- **Instant Redirection**: Short links redirect to original URLs with 301 status
- **Copy to Clipboard**: Easy copying of generated short links
- **Input Validation**: Validates URL format before processing

### Admin Features
- **Secure Login**: Admin authentication with Laravel Breeze
- **Dashboard**: Overview of total links and clicks
- **Link Management**: View all shortened URLs with analytics
- **Delete Links**: Remove URLs from the system
- **Sorting**: Sort by clicks, creation date, etc.

## Technology Stack

- **Backend**: Laravel 11.x with PHP 8.3+
- **Frontend**: React 18 with Inertia.js
- **Styling**: Tailwind CSS with responsive design
- **Database**: SQLite (development) / MySQL/PostgreSQL (production)
- **Authentication**: Laravel Breeze with secure sessions
- **Testing**: PHPUnit (backend) + Jest (frontend)
- **Build Tools**: Vite for asset compilation

## Installation

1. **Clone and Install Dependencies**
   ```bash
   cd url-shortener
   composer install
   npm install
   ```

2. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Setup**
   ```bash
   php artisan migrate
   php artisan db:seed --class=AdminUserSeeder
   ```

4. **Build Assets**
   ```bash
   npm run build
   ```

5. **Start Development Server**
   ```bash
   php artisan serve
   ```

## Default Admin Credentials

- **Email**: admin@example.com
- **Password**: password

## API Endpoints

### Public Routes
- `GET /` - Homepage with URL shortening form
- `POST /shorten` - Create short URL
- `GET /{shortCode}` - Redirect to original URL

### Admin Routes (Authentication Required)
- `GET /dashboard` - Admin dashboard
- `GET /admin/urls` - List all URLs
- `DELETE /admin/urls/{id}` - Delete URL

## Database Schema

### URLs Table
- `id` - Primary key
- `short_code` - Unique 6-8 character code
- `long_url` - Original URL (unique)
- `clicks` - Click counter
- `created_at` - Creation timestamp

## Short Code Generation

Uses base-62 encoding (0-9, a-z, A-Z) of the database ID to generate unique, sequential short codes. This ensures:
- No collisions
- Predictable length
- Sequential ordering
- URL-safe characters

## Testing

### PHP Tests (Laravel)
Run the test suite:
```bash
php artisan test
```

Run specific test suites:
```bash
php artisan test --filter=UrlShortenerTest
php artisan test --filter=UrlShortenerIntegrationTest
php artisan test --filter=ShortCodeGeneratorTest
```

### React Tests (Jest)
Run React component tests:
```bash
npm test
npm run test:watch
npm run test:coverage
```

### Test Coverage
- **Backend**: 100% coverage of controllers, services, and models
- **Frontend**: Component testing with user interaction simulation
- **Integration**: End-to-end workflow testing
- **Unit**: Service and utility function testing

See [TESTING.md](TESTING.md) for comprehensive testing documentation.

## User Stories Implemented

### Public Users
✅ **US-1**: Shorten URL - Enter URL and get short link  
✅ **US-2**: Duplicate Check - Same URL returns existing short code  
✅ **US-3**: Redirection - Short links redirect to original URLs  
✅ **US-4**: Copy Link - Copy short link to clipboard  
✅ **US-5**: Invalid URL - Validation errors for invalid input  

### Admin Users
✅ **AS-1**: Login - Secure admin authentication  
✅ **AS-2**: View All Links - Paginated list with analytics  
✅ **AS-3**: Delete Link - Remove URLs from system  

## Performance Features

- Database indexing on `short_code` and `long_url`
- Efficient base-62 encoding for short codes
- 301 redirects for SEO optimization
- Click tracking with atomic increments
- Pagination for large datasets

## Security Features

- CSRF protection on all forms
- Input validation and sanitization
- Authentication middleware for admin routes
- SQL injection prevention with Eloquent ORM
- XSS protection with Inertia.js

## Development

### Frontend Development
```bash
npm run dev
```

### Database Seeding
```bash
php artisan db:seed --class=AdminUserSeeder
```

### Clear Caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Production Deployment

1. Set up production database (MySQL/PostgreSQL)
2. Configure environment variables
3. Run migrations: `php artisan migrate --force`
4. Build assets: `npm run build`
5. Set up web server (Nginx/Apache)
6. Configure SSL certificates
7. Set up monitoring and logging

## Recent Updates

### ✅ Fixed Issues
- **JavaScript Errors**: Resolved React component rendering issues
- **Admin Interface**: Fixed white screen on admin URLs page
- **Navigation**: Added proper navigation links and user dropdown
- **Icon**: Updated from Laravel logo to lightning bolt icon
- **Error Handling**: Added comprehensive null safety checks

### 🎨 UI Improvements
- **Modern Design**: Clean, responsive interface with Tailwind CSS
- **Lightning Icon**: Custom lightning bolt icon representing speed and efficiency
- **Admin Dashboard**: Professional admin interface with analytics
- **Mobile Responsive**: Works perfectly on all device sizes

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).