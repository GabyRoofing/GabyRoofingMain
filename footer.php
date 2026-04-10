# Gaby Roofing — WordPress Theme
**Version:** 1.0.0  
**Author:** Gaby Roofing  
**URL:** https://www.gabyroofing.com  

---

## 📦 Installation

1. Zip the entire `gaby-roofing-theme` folder
2. In WordPress admin go to **Appearance → Themes → Add New → Upload Theme**
3. Upload the zip and click **Activate**

---

## 📄 Page Setup (CRITICAL — Preserves Your Google Rankings)

Create the following pages in **Pages → Add New**. The slug MUST match exactly.

| Page Title            | Slug (Permalink)                              |
|-----------------------|-----------------------------------------------|
| Home                  | *(set as static front page — see below)*      |
| Services              | `roofing-services-in-nj`                      |
| Flat Roofing          | `flat-roof-installation-in-newjersey`         |
| Shingle Roofing       | `shingle-roofing-installation-in-new-jersey`  |
| Exterior Siding       | `exterior-siding-in-new-jersey`               |
| Commercial Roofing    | `commercial-roofing-in-jersey-city`           |
| Project Gallery       | `why-a-new-roof`                              |
| Roofing FAQ           | `roofreplacement`                             |
| Contact               | `newroofcontact`                              |

> **How to set the slug:** When editing a page in WordPress, look for "Permalink" 
> under the title, or in the right sidebar. Click "Edit" and type the slug exactly.

---

## 🏠 Setting the Homepage

1. Go to **Settings → Reading**
2. Select **"A static page"**
3. Set **"Homepage"** to your "Home" page
4. Leave "Posts page" blank (you don't have a blog)

---

## 🖼️ Adding Your Photos

Upload your project photos to:  
`/wp-content/uploads/` (via **Media → Add New**)

Then update image paths in the page template files:
- `front-page.php` — hero image, truck image
- `page-why-a-new-roof.php` — gallery images (replace placeholder divs with `<img>` tags)
- Individual service pages as desired

**Hero image reference in front-page.php:**
```php
background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-roof.jpg');
```
Upload your hero photo to `/wp-content/themes/gaby-roofing-theme/assets/images/hero-roof.jpg`

---

## 📞 Updating Contact Info

All contact details are in `header.php` and `footer.php`.  
Search for `201-638-8556` or `Damian@gabyroofing.com` to update.

Schema markup (for Google) is in `functions.php` → `gabyroofing_schema_markup()`.

---

## 🔌 Recommended WordPress Plugins

| Plugin | Purpose |
|--------|---------|
| **Yoast SEO** or **RankMath** | Full SEO control (meta titles, descriptions, sitemaps) |
| **WP Rocket** or **W3 Total Cache** | Page caching & speed |
| **Smush** or **ShortPixel** | Image compression |
| **Wordfence** | Security |
| **UpdraftPlus** | Backups |
| **Contact Form 7** | If you want to replace the built-in form |
| **WPForms** | Drag-and-drop form builder alternative |
| **Google Site Kit** | Connect Google Analytics & Search Console |

---

## 🔀 Redirects (When Going Live)

Before switching DNS from Wix to WordPress, add these redirects in your `.htaccess`  
or via **Yoast SEO → Tools → File Editor**, to be safe:

```apache
# Gaby Roofing - preserve all URLs (already matching, but 301s add safety)
Redirect 301 /roofing-services-in-nj /roofing-services-in-nj/
Redirect 301 /flat-roof-installation-in-newjersey /flat-roof-installation-in-newjersey/
Redirect 301 /shingle-roofing-installation-in-new-jersey /shingle-roofing-installation-in-new-jersey/
Redirect 301 /exterior-siding-in-new-jersey /exterior-siding-in-new-jersey/
Redirect 301 /commercial-roofing-in-jersey-city /commercial-roofing-in-jersey-city/
Redirect 301 /why-a-new-roof /why-a-new-roof/
Redirect 301 /roofreplacement /roofreplacement/
Redirect 301 /newroofcontact /newroofcontact/
```

---

## ⚙️ Permalink Settings

Go to **Settings → Permalinks** and select **"Post name"** (`/%postname%/`).  
This ensures your URLs match the Wix structure exactly.

---

## 🚀 SEO Already Built In

The theme includes:
- **LocalBusiness / RoofingContractor Schema** (JSON-LD) — auto-outputs in `<head>`
- **Semantic HTML** — correct h1/h2/h3 hierarchy on every page  
- **Breadcrumb navigation** on all inner pages  
- **Phone call click tracking** (fires a GA4 event on every `tel:` link click)  
- **Mobile-responsive** design
- **Fast-loading** — no unnecessary scripts or frameworks

---

## 📋 File Structure

```
gaby-roofing-theme/
├── style.css                          ← Theme info + all CSS
├── functions.php                      ← Theme setup, schema, form handler
├── header.php                         ← Top bar + navigation
├── footer.php                         ← Footer with links + contact
├── index.php                          ← WordPress fallback
├── front-page.php                     ← Homepage (/)
├── page.php                           ← Generic page fallback
├── 404.php                            ← 404 error page
├── page-roofing-services-in-nj.php           ← /roofing-services-in-nj/
├── page-flat-roof-installation-in-newjersey.php  ← /flat-roof-installation-in-newjersey/
├── page-shingle-roofing-installation-in-new-jersey.php
├── page-exterior-siding-in-new-jersey.php
├── page-commercial-roofing-in-jersey-city.php
├── page-why-a-new-roof.php            ← /why-a-new-roof/ (Gallery)
├── page-roofreplacement.php           ← /roofreplacement/ (FAQ)
├── page-newroofcontact.php            ← /newroofcontact/ (Contact)
└── assets/
    ├── css/                           ← (empty — all CSS is in style.css)
    ├── js/
    │   └── main.js                    ← Mobile nav, FAQ accordion, tracking
    └── images/                        ← Drop your photos here
        ├── hero-roof.jpg              ← Main hero background
        ├── gaby-roofing-truck.jpg     ← Homepage about section
        └── gallery/                   ← Project photos
```
