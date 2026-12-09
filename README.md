# Web Technology Lab Assignments

This repository contains both **Programming Assignment 1** and **Programming Assignment 2**, structured for local testing and cloud deployment.

## Project Structure

```text
web-assignment/
├── index.html                                 # Unified portal linking Assignment 1 & Assignment 2
├── Dockerfile                                 # Unified Apache + PHP 8.3 container for Render
├── render.yaml                                # Render blueprint hosting both assignments under one URL
├── .github/workflows/deploy-assignment1.yml   # Auto-deploy Assignment 1 to GitHub Pages
├── assignment-1/                              # Assignment 1: Multi-page Resume & Bio-Data Website
│   ├── index.html
│   ├── resume.html
│   ├── biodata.html
│   ├── css/style.css
│   └── js/main.js
└── assignment-2/                              # Assignment 2: Online Application Form (HTML/CSS/JS/jQuery/PHP)
    ├── index.php
    ├── process.php
    ├── css/style.css
    ├── js/app.js
    └── Dockerfile
```

---

## Programming Assignment 1: Multi-Page Resume & Bio-Data Website

**Location:** `assignment-1/`

### Features
- **3 linked semantic HTML5 pages:** `index.html` (Overview), `resume.html` (Resume), and `biodata.html` (Bio-Data).
- **Responsive CSS3 styling** with light/dark theme toggle (`localStorage`) and `@media print` support for clean PDF printing.
- **JavaScript + jQuery interactivity:** active navigation highlighting, mobile menu toggle, interactive skill category filtering (`All`, `Frontend`, `Backend & DB`, `Languages & Tools`), collapsible project cards, and smooth scroll-to-top.

### Cloud Hosting Options (Assignment 1)
1. **GitHub Pages (Recommended — workflow included):**
   - Push this repository to GitHub (`main` branch).
   - Open your GitHub repository **Settings → Pages → Build and deployment → Source** and choose **GitHub Actions**.
   - The workflow `.github/workflows/deploy-assignment1.yml` publishes `assignment-1/` automatically to `https://<username>.github.io/web-assignment/`.
2. **Netlify / Vercel:**
   - Connect your GitHub repository and set the **Publish / Root Directory** to `assignment-1`.

---

## Programming Assignment 2: Online Application / Registration Form (PHP)

**Location:** `assignment-2/`

### Features
- **HTML5 Form (`index.php`):** Captures applicant name, email, 10-digit mobile number, date of birth, gender, program, semester, CGPA/percentage, technical interests, residential address, and declaration.
- **JavaScript + jQuery (`js/app.js`):** Real-time client-side validation, one-click **Fill Sample Data** helper for testing, and AJAX (`$.ajax`) submission on button click.
- **PHP Backend (`process.php`):** Validates and sanitizes all fields server-side (`htmlspecialchars`, `filter_var`, `DateTime`), generates a unique Reference ID (`APP-YYYY-XXXXXX`) and IST timestamp, and returns/renders a formatted, printable Application Receipt Card. Supports both AJAX JSON and direct HTML POST fallback.

### Local Testing (Docker or PHP CLI)
Using Docker (serves both assignments via the portal):
```powershell
docker build -t web-assignment-portal .
docker run --rm -p 8080:80 web-assignment-portal
```
Then open `http://localhost:8080` in your browser.

Or using PHP CLI / XAMPP:
```powershell
php -S localhost:8080
```

### Cloud Hosting Options (Unified Portal — Assignment 1 & 2 Together)
1. **Render (Recommended — `render.yaml` & root `Dockerfile` included):**
   - Push this repository to GitHub.
   - Sign in to [Render](https://render.com), click **New → Blueprint** (or **New → Web Service** using Docker with Context `.` and Dockerfile Path `./Dockerfile`), and select this repository.
   - Your single Render URL serves:
     - `/` → Portal page (`index.html`)
     - `/assignment-1/` → Assignment 1 (Resume & Bio-Data)
     - `/assignment-2/` → Assignment 2 (Online Registration Form in PHP)
2. **Railway / Fly.io:**
   - Point the service root / Dockerfile path to `assignment-2/Dockerfile`.
3. **InfinityFree / Shared PHP Hosting:**
   - Upload the contents of `assignment-2/` (`index.php`, `process.php`, `css/`, `js/`) into `htdocs/`.
