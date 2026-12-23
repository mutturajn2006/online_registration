# Online Registration Form

A responsive registration form built with HTML, CSS, JavaScript, jQuery and PHP.

## Features
- Applicant details, course selection and declaration checkbox
- Client-side validation with jQuery and server-side validation with PHP
- Clear Form button
- Formatted confirmation page after successful submission
- Output escaping to reduce cross-site scripting (XSS) risk
- Dockerfile for cloud deployment

## Run locally
Requirements: PHP 8.0+ and a web server (or PHP's built-in development server).

```bash
php -S localhost:8000
```

Open http://localhost:8000 in your browser.

## Deploy to Render (Docker)
1. Create a GitHub repository and upload all files in this folder.
2. Sign in to Render and choose **New → Web Service**.
3. Connect the GitHub repository.
4. Select **Docker** as the runtime/environment.
5. Choose an instance plan and click **Deploy Web Service**.
6. When the deployment finishes, open the `.onrender.com` URL shown by Render.

The included Dockerfile runs Apache with PHP 8.3. No database or environment variables are required for this demonstration.

## Important limitations
- This sample displays submitted details in a confirmation page using a PHP session. It does not persist applications to a database, send email, or provide an admin dashboard.
- jQuery is loaded from the official jQuery CDN, so client-side enhancements need an internet connection. Server-side validation remains active.
- Before using this for real registrations, add HTTPS (provided by the hosting platform), CSRF protection, privacy/retention rules, secure database storage, and access controls for administrators.
