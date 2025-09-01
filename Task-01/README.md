# Laravel Template Conversion Project

A Laravel application that demonstrates template conversion, form handling, file uploads, and session management.

## 📋 Project Overview

This project consists of four main tasks that showcase essential Laravel development skills:

1. **Template to Blade Conversion** (25%)
2. **Form Submission + Response** (25%) 
3. **Bonus Task: Cookie + File Upload** (15%)

## 🚀 Getting Started

### Prerequisites

- PHP >= 8.1
- Composer
- Laravel >= 10.x
- Node.js & NPM (for asset compilation)


## 📝 Task Details

### Task 1: Template to Blade Conversion (25%)

**Objective**: Convert an HTML/Bootstrap template into a proper Laravel Blade layout structure.

**Requirements**:
- Create a master layout (`layouts/app.blade.php`)
- Separate header and footer into partials
- Implement proper Blade templating structure
- Maintain Bootstrap styling and responsiveness

**File Structure**:
```
resources/views/
├── layouts/
│   └── app.blade.php          # Master layout
├── partials/
│   ├── header.blade.php       # Header component
│   ├── footer.blade.php       # Footer component
│   └── navigation.blade.php   # Navigation menu
└── pages/
    ├── home.blade.php         # Homepage
    └── contact.blade.php      # Contact page
```

**Implementation Notes**:
- Use `@yield` and `@section` directives
- Include Bootstrap CSS/JS via CDN or npm
- Implement responsive design patterns
- Use Laravel's asset helpers for static files

### Task 2: Form Submission + Response (25%)

**Objective**: Create a functional form with POST submission, validation, and user feedback.

**Requirements**:
- Create a contact form or task creation form
- Handle POST request with proper validation
- Display success message using Laravel Sessions
- Redirect to confirmation page with submitted data

**Features**:
- Form validation with error messages
- CSRF protection
- Session flash messages
- Data persistence and display

**Routes**:
```
// Display form
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');

// Handle form submission
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Confirmation page
Route::get('/contact/success', [ContactController::class, 'success'])->name('contact.success');
```

**Form Fields Example**:
- Name (required, min:2)
- Email (required, email format)
- Subject (required, min:5)
- Message (required, min:10)

### Task 3: Bonus Task - Cookie + File Upload (15%)

**Objective**: Enhance the form with file upload capability and cookie management.

**Requirements**:
- Add file upload field to the form
- Save uploaded files to `storage/app/uploads`
- Set cookie `file_uploaded=true` on successful upload
- Display upload status and file information

**File Upload Features**:
- File validation (type, size limits)
- Secure file storage
- Unique filename generation
- File metadata storage

**Cookie Implementation**:
```php
// Set cookie on successful upload
return response()
    ->redirectToRoute('contact.success')
    ->cookie('file_uploaded', 'true', 60); // 60 minutes
```

## 🛠️ Technical Implementation

### Controller Structure

```php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        // Validation logic
        // File upload handling
        // Session management
        // Cookie setting
    }

    public function success()
    {
        return view('pages.success');
    }
}
```

### Validation Rules

```php
$validated = $request->validate([
    'name' => 'required|min:2|max:255',
    'email' => 'required|email|max:255',
    'subject' => 'required|min:5|max:255',
    'message' => 'required|min:10|max:1000',
    'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048'
]);
```

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   └── ContactController.php
├── Models/
│   └── Contact.php (optional)
public/
├── css/
├── js/
└── uploads/ (symlinked to storage)
resources/
├── views/
│   ├── layouts/
│   ├── partials/
│   └── pages/
└── assets/
storage/
└── app/
    └── uploads/
routes/
└── web.php
```

## 🎨 Frontend Assets

### Bootstrap Integration
- Bootstrap 5.x for responsive design
- Custom CSS for additional styling
- JavaScript for form interactions

### Asset Compilation
\`\`\`bash
# Development
npm run dev

# Production
npm run build

# Watch for changes
npm run dev -- --watch
\`\`\`

## 🧪 Testing

### Manual Testing Checklist

**Template Conversion**:
- [ ] Master layout renders correctly
- [ ] Header and footer display properly
- [ ] Navigation works across pages
- [ ] Responsive design functions

**Form Functionality**:
- [ ] Form displays with proper styling
- [ ] Validation errors show correctly
- [ ] Success message appears after submission
- [ ] Confirmation page displays submitted data

**File Upload & Cookies**:
- [ ] File upload field accepts valid files
- [ ] Files save to storage directory
- [ ] Cookie sets on successful upload
- [ ] File information displays correctly

## 🚨 Common Issues & Solutions

### File Upload Issues
- Ensure `storage/app/uploads` directory exists
- Check file permissions (755 for directories, 644 for files)
- Verify `upload_max_filesize` and `post_max_size` in php.ini

### Session Issues
- Ensure session driver is properly configured in `.env`
- Check that `APP_KEY` is set

### Asset Issues
- Run `npm run dev` to compile assets
- Ensure `storage:link` command was executed

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Bootstrap Documentation](https://getbootstrap.com/docs)
- [Blade Templates](https://laravel.com/docs/blade)
- [Form Validation](https://laravel.com/docs/validation)
- [File Storage](https://laravel.com/docs/filesystem)


