# Wealth Tree Investments – Admin Guide
## WordPress Content Management (No Coding Required)

---

## 1. FIRST-TIME SETUP

After activating the **Wealth Tree Child** theme:

1. Go to **Appearance → Site Setup** in the admin menu
2. Click **"Create Pages & Configure Site"**
3. This automatically creates all pages (Home, About, Services, Calculators, Resources, Contact, Blog)

---

## 2. WRITING BLOG POSTS

1. Go to **Posts → Add New**
2. Enter a **Title** (e.g. "Top 5 Tax-Saving Tips for 2025")
3. Write your content in the editor
4. On the right sidebar:
   - Select a **Category** (e.g. Tax Planning, Mutual Funds, Retirement)
   - Add **Tags** separated by commas
   - Upload a **Featured Image** (recommended: 1200×630 px)
5. Click **Publish**

> The post will automatically appear on the Blog and Resources pages.

---

## 3. ADDING TESTIMONIALS

1. Go to **Testimonials → Add New**
2. **Title** = Client's full name (e.g. "Rajesh Kumar")
3. **Content** = The testimonial text (what the client said)
4. On the right, set **Featured Image** = Client's photo (optional)
5. Scroll down to **Testimonial Details**:
   - **Client Role**: e.g. "Software Engineer"
   - **Company / City**: e.g. "Infosys, Bangalore"
   - **Rating**: 1–5 stars
6. Click **Publish**

> Testimonials appear automatically on the Home page (up to 6 most recent).

---

## 4. MANAGING TEAM MEMBERS

1. Go to **Team Members → Add New**
2. **Title** = Full name (e.g. "Priya Sharma")
3. **Content** = Short bio (2–3 sentences)
4. Set **Featured Image** = Professional photo
5. In **Team Member Details**:
   - **Role / Designation**: e.g. "Certified Financial Planner"
   - **LinkedIn URL**: their LinkedIn profile URL
   - **Email**: professional email
   - **Display Order**: lower number = shown first (e.g. 1, 2, 3...)
6. Click **Publish**

> Team members appear on the About Us page.

---

## 5. UPLOADING RESOURCES (PDFs, Videos, Photos)

### Adding a PDF Download

1. First, upload the PDF: go to **Media → Add New**, upload the PDF, then **copy the file URL**
2. Go to **Resources → Add New**
3. **Title** = Document name (e.g. "Brokerage Structure 2025")
4. **Content** = Brief description
5. In **Resource Details**:
   - **File URL**: paste the PDF URL you copied
   - **File Type**: PDF
   - **File Size**: e.g. "1.2 MB"
6. On the right under **Resource Types**, check **PDF**
7. Click **Publish**

### Adding a Video

1. Upload your video to YouTube
2. Go to **Resources → Add New**
3. **Title** = Video title
4. In **Resource Details**:
   - **File URL**: paste the YouTube video URL (e.g. https://www.youtube.com/watch?v=XXXX)
   - **File Type**: Video
5. Under **Resource Types**, check **Video**
6. Click **Publish**

### Adding Gallery Photos

1. Go to **Resources → Add New**
2. **Title** = Photo description
3. Set **Featured Image** = The photo
4. In **Resource Details**, set **File Type**: Image
5. Under **Resource Types**, check **Image / Gallery**
6. Click **Publish**

---

## 6. VIEWING CONTACT FORM SUBMISSIONS

If you have **Contact Form 7** plugin installed:
1. Go to **Contact → Contact Forms**
2. Click on your form
3. View submissions in the **Messages** tab (CF7 Flamingo plugin adds inbox)

For the built-in fallback form, submissions are sent directly to **wealthtreeinvest@gmail.com**.

---

## 7. EDITING PAGE CONTENT

To edit the fixed text on any page (Home, Services, etc.):
1. Go to **Pages → All Pages**
2. Find the page you want to edit
3. Click **Edit**
4. Use the editor to update text

> **Note:** Some pages use custom PHP templates. The visual sections (hero text, service descriptions) are in the template files. Contact your developer to change these, or use the WordPress block editor for the page content area.

---

## 8. UPDATING CONTACT INFORMATION

The phone number, email, and address appear in the header, footer, and contact page. These are currently hard-coded in the theme templates. To update:

1. Ask your developer to edit `header.php` and `footer.php` in the child theme
2. Or, use **Appearance → Customizer → Additional CSS** for minor styling changes

---

## 9. MANAGING BLOG CATEGORIES

1. Go to **Posts → Categories**
2. Click **Add New Category**
3. Enter a name (e.g. "Mutual Funds", "Tax Planning", "Retirement")
4. Click **Add New Category**

When writing posts, assign them to these categories for organised navigation.

---

## 10. DEPLOYING TO HOSTINGER

1. Log in to Hostinger control panel (hpanel.hostinger.com)
2. Open **File Manager** → navigate to `public_html`
3. Upload all WordPress files using FTP or File Manager
4. Create a MySQL database in Hostinger
5. Import your database (export from Local first via phpMyAdmin)
6. Update `wp-config.php` with Hostinger's database credentials:
   ```
   DB_NAME     → your_hostinger_db_name
   DB_USER     → your_hostinger_db_user
   DB_PASSWORD → your_hostinger_db_password
   DB_HOST     → localhost
   ```
7. Update the site URL in WordPress Admin → Settings → General
8. Install an SSL certificate (Hostinger provides free Let's Encrypt SSL)

---

## 11. RECOMMENDED PLUGINS

Install these free plugins for full functionality:

| Plugin | Purpose |
|--------|---------|
| **Contact Form 7** | Contact forms with email notifications |
| **Yoast SEO** | SEO optimisation and meta tags |
| **WP Super Cache** | Page caching for faster loading |
| **Limit Login Attempts Reloaded** | Security against brute force |
| **UpdraftPlus** | Automated backups |
| **Flamingo** (CF7 addon) | Store contact form submissions in database |
| **Smush** | Image optimisation |

---

## 12. QUICK REFERENCE

| Task | Where to Find It |
|------|-----------------|
| Add blog post | Posts → Add New |
| Add testimonial | Testimonials → Add New |
| Add team member | Team Members → Add New |
| Add PDF/video/photo | Resources → Add New |
| View all pages | Pages → All Pages |
| Change logo | Appearance → Customizer → Site Identity |
| Change site title | Appearance → Customizer → Site Identity |
| Add navigation menu items | Appearance → Menus |
| Check site performance | Plugins → WP Super Cache |

---

*Wealth Tree Investments – Theme Version 1.0 | For support, contact your developer.*
