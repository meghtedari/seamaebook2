# Mama-doc's Guide — Website

Book website for **Mama-doc's Guide to Preventing Teenage Depression** by **Dr. Seamae Erfani, MD**.

## Features

- Purple-themed landing page with book cover illustration and author bio
- Email registration form — saves names + emails to a SQLite database
- Confirmation email with PDF download link sent automatically
- Admin API to export subscribers as CSV
- Ready to deploy to **Render** or **GoDaddy**

---

## Local Development

### 1. Install dependencies

```bash
npm install
```

### 2. Configure environment

```bash
cp .env.example .env
```

Edit `.env` and fill in your email credentials and PDF URL (see below).

### 3. Start the server

```bash
npm start          # production
npm run dev        # development (auto-reload with nodemon)
```

Open [http://localhost:3000](http://localhost:3000).

---

## Environment Variables

| Variable       | Description |
|----------------|-------------|
| `MAIL_HOST`    | SMTP host (e.g. `smtp.gmail.com`) |
| `MAIL_PORT`    | SMTP port (587 for TLS) |
| `MAIL_USER`    | Your sending email address |
| `MAIL_PASS`    | App password (Gmail: Settings → Security → App Passwords) |
| `MAIL_FROM`    | Friendly from address, e.g. `"Dr. Seamae Erfani <you@gmail.com>"` |
| `PDF_URL`      | Public URL to the PDF file (Google Drive, Dropbox, your server, etc.) |
| `ADMIN_TOKEN`  | Secret token to access the admin API (make it long and random) |
| `PORT`         | HTTP port — Render sets this automatically |

> **Without** `MAIL_USER`/`MAIL_PASS`, email delivery is skipped but registrations are still saved to the database.

---

## Hosting Your PDF

Upload your PDF to one of these free services and paste the public link as `PDF_URL`:

- **Google Drive** → Share → Anyone with the link → Copy link → use `https://drive.google.com/uc?export=download&id=FILE_ID`
- **Dropbox** → Share → Create link → change `?dl=0` to `?dl=1`
- **GitHub Releases** → upload as a release asset → copy the asset URL

---

## Admin: Exporting Subscribers

```
GET /api/subscribers?token=YOUR_ADMIN_TOKEN          → JSON list
GET /api/subscribers/export?token=YOUR_ADMIN_TOKEN   → CSV download
```

Import the CSV into Mailchimp, ActiveCampaign, or any email marketing platform.

---

## Deploy to Render (recommended)

1. Push this repo to GitHub.
2. Go to [render.com](https://render.com) → New → Web Service.
3. Connect your GitHub repo — Render auto-detects `render.yaml`.
4. Under **Environment**, add all variables from the table above.
5. Click **Deploy**. Your site will be live in ~2 minutes.
6. (Optional) Add a custom domain in Render → Settings → Custom Domains.

> Render's free tier sleeps after 15 min of inactivity. Upgrade to the $7/mo Starter plan for always-on hosting.

---

## Deploy to GoDaddy (shared hosting / cPanel)

GoDaddy shared hosting runs PHP, not Node.js. Two options:

### Option A — GoDaddy VPS / Dedicated (Node.js)
1. SSH into your server.
2. Install Node.js: `curl -fsSL https://deb.nodesource.com/setup_20.x | sudo bash - && sudo apt install nodejs`
3. Clone your repo and run `npm install && npm start`.
4. Use [PM2](https://pm2.keymetrics.io/) to keep it running: `pm2 start server.js --name mama-doc && pm2 save`.
5. Configure nginx/Apache as a reverse proxy to port 3000.

### Option B — GoDaddy + Render combo
- Host the **static files** on GoDaddy (upload `public/` via cPanel File Manager).
- Change the form `fetch` URL in `public/js/main.js` to point to your Render API: `https://your-app.onrender.com/api/register`.
- This lets you use GoDaddy for your domain while the backend runs on Render.

---

## File Structure

```
SeamaeBook/
├── server.js          ← Express server + SQLite + email
├── package.json
├── render.yaml        ← Render deployment config
├── .env.example       ← Copy to .env and fill in values
├── .gitignore
├── data/              ← SQLite DB lives here (git-ignored)
└── public/
    ├── index.html
    ├── css/styles.css
    └── js/main.js
```
