# Online Application & Registration Form

A clean web application for an online course/application registration form built with **HTML5**, **CSS3**, **JavaScript**, **jQuery**, and **PHP**.

## Project Structure

- `index.html` — Registration form (Personal Information, Contact Details, Program & Background, Declaration)
- `css/style.css` — Responsive layout, validation states, and print-friendly receipt styles
- `js/script.js` — Client-side validation, character counter, and scroll-to-error handling using jQuery
- `submit.php` — Server-side sanitization, validation, and formatted application summary view
- `Dockerfile` — Container configuration for cloud hosting (Render, Railway, Fly.io, Google Cloud Run)

## Running Locally

With PHP installed, start the built-in server from the project folder:

```powershell
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.

## Hosting on a Cloud Platform (Render - Free Tier)

1. Push this folder to a GitHub repository:
   ```powershell
   git init
   git add .
   git commit -m "Initial commit: online registration form"
   ```
   Create a repository on GitHub and push your branch.
2. Go to [Render](https://render.com) and click **New +** -> **Web Service**.
3. Connect your GitHub repository.
4. Render will automatically detect the `Dockerfile`. Choose the **Free** instance type and click **Deploy Web Service**.
5. Once deployed, Render provides a live HTTPS URL (e.g. `https://your-app-name.onrender.com`) that you can open during your presentation.

*Alternative:* You can also upload `index.html`, `submit.php`, `css/`, and `js/` directly to any traditional PHP host (such as InfinityFree or AwardSpace) via their File Manager or FTP.
