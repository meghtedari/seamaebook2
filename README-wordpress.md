# SeamaeBook — WordPress Theme

Book landing page for **Mama-doc's Guide to Preventing Teenage Depression** by Dr. Seamae Erfani, MD.

## How to install on GoDaddy

### Step 1 — Install WordPress on GoDaddy
1. Log in to GoDaddy → **My Products** → **Web Hosting**
2. Open **cPanel** → find **WordPress** (or use GoDaddy's one-click installer)
3. Follow the installer to create your WordPress site

### Step 2 — Download and upload this theme
1. Download this repo as a ZIP from GitHub:  
   **Code → Download ZIP** → save as `Seamaebook2.zip`
2. Log in to your WordPress admin: `yoursite.com/wp-admin`
3. Go to **Appearance → Themes → Add New → Upload Theme**
4. Choose the ZIP file → click **Install Now** → **Activate**

### Step 3 — Configure the theme
1. In the WordPress admin sidebar click **Book Subscribers → Settings**
2. Set **PDF Download URL** — the public link to your free PDF file
3. Set **Admin Notification Email** — where new-registration alerts go (default: `mamadoc@mamadoc.net`)
4. Click **Save Settings**

### Step 4 — Configure email (optional but recommended)
GoDaddy's built-in PHP mail works out of the box.  
For better deliverability using your `mamadoc@mamadoc.net` SMTP account:
1. Install the free plugin **WP Mail SMTP**
2. Configure it with:
   - SMTP Host: `mail.mamadoc.net`
   - Port: `465` (SSL)
   - Username: `mamadoc@mamadoc.net`
   - Password: your email password

### Step 5 — Set as front page
1. Go to **Settings → Reading**
2. Set **Your homepage displays** to **A static page**
3. Create a blank page titled "Home" and select it as the homepage

---

## Admin features

| Feature | Location |
|---------|----------|
| View all subscribers | WP Admin → Book Subscribers |
| Export CSV | WP Admin → Book Subscribers → Export CSV button |
| Change PDF URL | WP Admin → Book Subscribers → Settings |

---

## Theme files

| File | Purpose |
|------|---------|
| `style.css` | WordPress theme header + all site styles |
| `index.php` | Landing page template |
| `functions.php` | AJAX form handler, email sending, admin pages |
| `assets/js/main.js` | Client-side form validation & submission |
| `FrontCoverOnly.jpg` | Book cover image |
| `Seamae.jpg` | Author photo |
