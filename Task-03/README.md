
# 📄 README.md


# Laravel Form Submission & File Upload Project

This project demonstrates **form submission, session messages, redirection, file upload, and cookie handling** in a Laravel application.  
It covers **Task-3** (Form + Session + Redirect) and **Task-4** (File Upload + Cookie).

---

## 🚀 Features

1. **Form Submission (POST request)**
   - Contact form with name, email, and optional file upload.
   - Validates inputs before submission.

2. **Session Message**
   - Displays success message using Laravel session after submission.

3. **Confirmation Page**
   - Redirects user to a confirmation page showing submitted data.
   - If an image is uploaded, it is displayed.
   - If another file type (PDF/DOCX) is uploaded, a download link is shown.

4. **File Upload + Cookie**
   - Uploaded file is stored in `storage/app/public/uploads`.
   - A cookie (`file_uploaded=true`) is set in the response after successful upload.

---

## 📂 Project Structure

```

app/
└── Http/
└── Controllers/
└── FormController.php
resources/
└── views/
├── form.blade.php
└── confirmation.blade.php
routes/
└── web.php

````

---

## ⚙️ Setup Instructions

1. **Clone the project & install dependencies**
   ```bash
   composer install
   npm install && npm run dev


2. **Run database & storage setup (if needed)**

   ```bash
   php artisan migrate
   php artisan storage:link
   ```

3. **Start the Laravel server**

   ```bash
   php artisan serve
   ```

   App will be available at: `http://127.0.0.1:8000/form`

---

## ✅ Final Notes

* Run `php artisan storage:link` to make uploaded files accessible.
* The cookie `file_uploaded=true` will be available after successful upload.
* Works with **images (jpg, png)** and other file types like **PDF, DOCX**.


---
📌 This completes **Task-3 & Task-4** for the Laravel project.


