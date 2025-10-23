<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Auto Pentest - Security Testing Platform

A Laravel-based penetration testing request management system with a modern, responsive frontend built using Blade templates, Tailwind CSS, and Alpine.js.

## Frontend Features

- **Dynamic AJAX Forms**: Real-time validation with progressive enhancement
- **Responsive Design**: Mobile-first layout using Tailwind CSS utilities
- **Accessibility**: ARIA labels, keyboard navigation, screen reader support
- **File Upload**: Progress tracking with drag-and-drop support
- **Real-time Filtering**: Search, status filters, and pagination
- **Toast Notifications**: Success/error feedback system
- **Progressive Enhancement**: Works without JavaScript as fallback

## Frontend Setup

### Prerequisites

- Node.js (v16 or higher)
- npm or yarn
- Laravel 10+ with Vite

### Installation

1. **Install Dependencies**
   ```bash
   npm install
   ```

2. **Package Requirements**
   Ensure your `package.json` includes:
   ```json
   {
     "devDependencies": {
       "@tailwindcss/forms": "^0.5.3",
       "alpinejs": "^3.13.0",
       "autoprefixer": "^10.4.14",
       "laravel-vite-plugin": "^0.8.0",
       "postcss": "^8.4.24",
       "tailwindcss": "^3.3.0",
       "vite": "^4.0.0"
     },
     "scripts": {
       "dev": "vite",
       "build": "vite build"
     }
   }
   ```

3. **Environment Configuration**
   Add the following to your `.env` file:
   ```env
   # API Base URL for frontend AJAX calls
   MIX_PENTEST_API_BASE=/api
   
   # Ensure HTTPS in production for file uploads
   APP_URL=https://yourdomain.com
   ```

3. **Build Assets**
   
   For development (with hot reloading):
   ```bash
   npm run dev
   ```
   
   For production:
   ```bash
   npm run build
   ```

### Frontend Architecture

#### Views Structure
```
resources/views/
├── layouts/
│   └── app.blade.php              # Master layout with navigation
├── components/
│   ├── input.blade.php            # Reusable input component
│   ├── textarea.blade.php         # Textarea component
│   └── checkbox-group.blade.php   # Checkbox group component
└── pentest/
    ├── create.blade.php           # Create request form
    ├── index.blade.php            # List all requests
    ├── show.blade.php             # View request details
    └── partials/
        ├── _form.blade.php        # Form partial
        └── _toast.blade.php       # Toast notifications
```

#### JavaScript Components
```
resources/js/
├── app.js                         # Main entry point
└── pentest/
    ├── formHandler.js             # Form submission & validation
    └── listFetcher.js             # Data fetching & filtering
```

#### Styles
```
resources/css/
├── app.css                        # Main CSS entry
└── pentest.css                    # Pentest-specific styles
```

### API Integration

The frontend expects the following API endpoints:

#### Request Management
- `POST /api/pentest` - Create new request
  - **Request**: `multipart/form-data` with file upload
  - **Response**: `201` with `{id, message}` or `422` with `{errors}`

- `GET /api/pentest` - List requests (paginated)
  - **Query params**: `page`, `per_page`, `status`, `search`, `date_from`, `date_to`
  - **Response**: Paginated JSON with `{data, current_page, last_page, total}`

- `GET /api/pentest/{id}` - Get request details
  - **Response**: Request object with details, logs, and status

- `PATCH /api/pentest/{id}` - Update request (e.g., cancel)
  - **Request**: `{status: 'cancelled'}`
  - **Response**: Updated request object

#### Headers Required
For AJAX requests, ensure your API returns JSON when these headers are present:
- `Accept: application/json`
- `X-Requested-With: XMLHttpRequest`

### Frontend Components

#### 1. Form Handler (`pentestForm()`)
- **Features**: Real-time validation, file upload progress, AJAX submission
- **Validation**: IP/CIDR patterns, hostname validation, datetime checks
- **File Upload**: Drag-and-drop with progress tracking using XMLHttpRequest
- **Progressive Enhancement**: Falls back to standard form submission

#### 2. List Fetcher (`listFetcher()`)
- **Features**: Pagination, filtering, search, status updates
- **Filters**: Status dropdown, date range, text search
- **Actions**: View details, cancel requests
- **Loading States**: Skeleton screens and error handling

#### 3. Request Detail (`requestDetail()`)
- **Features**: Dynamic loading, status timeline, action buttons
- **Display**: Request details, file links, audit logs
- **Actions**: Cancel request, download files

#### 4. Toast Manager (`toastManager()`)
- **Features**: Global notification system
- **Types**: Success, error, warning, info
- **Auto-dismiss**: 5-second timeout with manual close option

### Tailwind Configuration

Key customizations in `tailwind.config.js`:
- **Colors**: Primary, danger, success color schemes
- **Animations**: Fade-in, slide-down for smooth transitions
- **Content paths**: Scans Blade templates and JS files

### Security Considerations

#### File Uploads
- **Client-side**: Type and size validation (PDF, DOC, DOCX, TXT up to 10MB)
- **Server-side**: Backend must validate, scan, and store files securely
- **HTTPS**: Required in production for secure file transmission

#### CSRF Protection
- CSRF tokens automatically included in all AJAX requests
- Uses Laravel's built-in CSRF protection

#### Authorization
- All views require authentication (`auth` middleware)
- API endpoints must implement proper authorization checks
- File access must be controlled by backend

### Testing

#### Browser Testing
- **Chrome/Firefox/Safari**: Modern browser support
- **Mobile**: Responsive design testing
- **Accessibility**: Screen reader and keyboard navigation

#### JavaScript Disabled
- Form submission falls back to standard POST
- Basic functionality remains available
- Progressive enhancement principles applied

### Deployment

#### Production Build
```bash
# Install dependencies
npm ci --production

# Build optimized assets
npm run build

# Ensure proper permissions
chmod -R 755 public/build
```

#### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
MIX_PENTEST_API_BASE=/api
APP_URL=https://yourdomain.com
```

#### Performance Optimization
- **Asset Compression**: Vite automatically compresses CSS/JS
- **Image Optimization**: Use WebP format where possible
- **CDN**: Consider serving assets via CDN
- **Caching**: Enable browser caching for static assets

### Troubleshooting

#### Common Issues

1. **Assets not loading**
   - Run `npm run build`
   - Check `public/build` directory exists
   - Verify `@vite` directive in layout

2. **AJAX requests failing**
   - Verify API endpoints exist and return JSON
   - Check CSRF token is being sent
   - Ensure proper headers (`Accept: application/json`)

3. **File uploads not working**
   - Check file size limits (PHP and nginx/apache)
   - Verify multipart/form-data encoding
   - Ensure proper file permissions on storage

4. **Alpine.js not working**
   - Check browser console for JavaScript errors
   - Verify Alpine.js is loaded before components
   - Ensure proper `x-data` initialization

#### Debug Mode
Enable verbose logging in development:
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

### Browser Support

- **Modern Browsers**: Chrome 88+, Firefox 85+, Safari 14+, Edge 88+
- **Mobile**: iOS Safari 14+, Chrome Mobile 88+
- **Features**: CSS Grid, Flexbox, fetch API, ES6 modules
- **Polyfills**: None required for supported browsers

---

## Backend Laravel Documentation

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
