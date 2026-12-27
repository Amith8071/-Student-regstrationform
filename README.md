# Student Online Registration

A responsive student registration form built with PHP, HTML, CSS, JavaScript, and jQuery. It collects contact details, date of birth, address, gender, and course selection. Valid submissions render as a formatted, printable receipt in the browser. Server-side validation checks submitted values and escapes them before display.

## Run locally

Requires PHP 8.3 or later.

```powershell
php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000>.

## Deploy to Render

This project includes a Dockerfile and `render.yaml` for Render's Docker web service:

1. Push the project files to a GitHub repository.
2. In Render, choose **New → Blueprint**, connect that repository, and apply the `render.yaml` configuration.
3. Wait for the service to finish building, then open its `onrender.com` URL.

The app does not store submissions or send email. Submitted information is only rendered in the response page. Add an appropriate secure database and privacy notice before using it to collect real student data.
