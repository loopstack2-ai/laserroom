# Content Guide — The Laser Room Stratford

A practical guide for swapping in real photos and updating content on the website.
No technical knowledge required — just a text editor and an FTP client.

---

## Adding Photos

### Where to put images

All images go in the `assets/images/` folder. Upload them to `public_html/assets/images/` on the server using FileZilla (see the Deployment Guide for FTP instructions).

### Recommended image formats

- **WebP** — use this as the primary format. It produces smaller file sizes than JPEG with the same quality, which means faster page loads.
- **JPEG** — use as a fallback if WebP is not available, or if your image editing tool does not support WebP.
- **PNG** — only use for images that need transparency (logos, icons). Avoid PNG for photographs as file sizes are large.

### Size and compression guidelines

| Image type | Maximum dimensions | Target file size |
|------------|-------------------|-----------------|
| Hero / full-width background | 1920 × 1080 px | Under 200 KB |
| Treatment images | 800 × 600 px | Under 150 KB |
| Team / clinic photos | 800 × 800 px | Under 150 KB |
| Before/after photos | 800 × 600 px | Under 150 KB |

**Free compression tool:** Use https://squoosh.app — it is free, runs in your browser, and supports WebP conversion. Upload your image, choose WebP format, reduce quality to around 75–80%, and download. Check the file size shown on screen before downloading.

### How to reference images in HTML

When you add an image to the HTML, use this format:

```html
<img src="assets/images/your-image-filename.jpg" alt="Descriptive text about the image">
```

The `alt` text should describe what is in the image — this is important for accessibility and for Google. For example:

```html
<img src="assets/images/laser-hair-removal-treatment.webp" alt="Laser hair removal treatment at The Laser Room Stratford">
```

### Recommended photos to get

These are the images that will make the biggest difference to the site:

| Image | Where it is used | Notes |
|-------|----------------|-------|
| Hero background | Homepage hero section | Dark, atmospheric — treatment room, laser equipment, or abstract purple/dark aesthetic. Landscape orientation. |
| Laser hair removal | Treatment card + treatment page | In-treatment shot or equipment photo |
| Laser tattoo removal | Treatment card + treatment page | In-treatment shot or result photo |
| Dermaplane / Microneedling | Treatment card + treatment page | Close-up facial treatment |
| Carbon Laser Facial | Treatment card + treatment page | In-treatment shot (the carbon paste looks great on camera) |
| 7-in-1 Facial | Treatment card + treatment page | Equipment or in-treatment shot |
| Clinic interior | About page | Clean, professional treatment room |
| Team photo | About page | Clinician(s) in professional setting |
| Before/after results | Treatment pages | Only use with written client consent |

---

## Adding the og:image (Social Media Preview)

When someone shares the website on Facebook, WhatsApp, or other platforms, it shows a preview image. This is controlled by the `og:image` meta tag.

### Create the image

- Dimensions: **1200 × 630 px** (this is the standard size for social previews)
- Content: the clinic logo, business name, and a tagline or background image
- Save as: `assets/images/og-image.jpg`
- Upload to the server at `public_html/assets/images/og-image.jpg`

### Add it to every page

Open each HTML file and find the `<head>` section near the top. Add this line alongside the other `<meta>` tags:

```html
<meta property="og:image" content="https://www.thelaserroomstratford.co.uk/assets/images/og-image.jpg">
```

Pages to update: `index.html`, `treatments.html`, `laser-hair-removal.html`, `laser-tattoo-removal.html`, `dermaplane-microneedling.html`, `carbon-laser-facial.html`, `seven-in-one-facial.html`, `prices.html`, `about.html`, `faq.html`, `contact.html`, `privacy.html`, `terms.html`

---

## Adding Real Testimonials

The homepage currently has placeholder testimonials. When you have real ones, replace them as follows.

1. Open `index.html` in a text editor
2. Search for the comment: `<!-- Replace with real testimonials when available -->`
3. You will find three `.testimonial-card` blocks below that comment
4. Replace them with real ones using this HTML structure:

```html
<div class="testimonial-card reveal">
    <div class="testimonial-stars">★★★★★</div>
    <p class="testimonial-quote">"Write the client's quote here — their exact words work best."</p>
    <div class="testimonial-author">
        <span class="testimonial-name">Client First Name</span>
        <span class="testimonial-treatment">Treatment Name</span>
    </div>
</div>
```

**Tips for testimonials:**
- Use the client's first name only (or initials if they prefer)
- Include the treatment they had
- Get written permission before publishing any testimonial
- Specific results are more convincing than general praise ("After 4 sessions my bikini line was completely clear" beats "Great results!")

---

## Updating Prices

The prices page currently uses a "contact us for pricing" approach, which is intentional — treatment costs vary by area and number of sessions. When you are ready to publish a price list:

1. Open `prices.html` in a text editor
2. Add a new section with price cards. The CSS class `.price-card` is already styled in `style.css`. Use this structure:

```html
<div class="price-card reveal">
    <h3 class="price-card-title">Laser Hair Removal — Upper Lip</h3>
    <div class="price-card-amount">From £XX</div>
    <ul class="price-card-includes">
        <li>Free consultation included</li>
        <li>Free patch test included</li>
        <li>Single session</li>
    </ul>
    <a href="contact.html" class="btn-primary rainbow-glow">Book Now</a>
</div>
```

3. Repeat this block for each treatment / treatment area

---

## Adding the Google Maps Embed

The contact page has a placeholder for a Google Maps embed. To add the real map:

1. Go to https://maps.google.com
2. Search for: `The Mansley Business Centre, Timothys Bridge Road, Stratford-upon-Avon, CV37 9NQ`
3. Click **Share** (the share icon)
4. Click **Embed a map**
5. Choose a size (Medium or Large works well)
6. Click **Copy HTML** — you will get an `<iframe>` tag

7. Open `index.html` and `contact.html` in a text editor
8. Search for: `<!-- REPLACE: Add Google Maps embed iframe here -->`
9. Replace that comment with the iframe code you copied from Google Maps
10. Add `loading="lazy"` inside the iframe tag if it is not already there. For example:

```html
<iframe
    src="https://www.google.com/maps/embed?pb=..."
    width="600"
    height="450"
    style="border:0;"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
</iframe>
```

---

## Updating Contact Details

If the phone number, email address, or clinic address ever changes, you will need to update them in multiple places.

### Where contact details appear

Contact details are used in:
- The navigation bar (some pages)
- The footer on every page
- `contact.html`
- The JSON-LD schema markup in the `<head>` of every page (this is invisible to visitors but important for Google)
- `contact.php` (the form handler)

### Current contact details (as built)

| Detail | Value |
|--------|-------|
| Phone | 07301 123434 |
| Email | info@thelaserroomstratford.co.uk |
| Address | The Mansley Business Centre, Timothys Bridge Road, Stratford Enterprise Park, Stratford-upon-Avon, Warwickshire, CV37 9NQ |

### How to update

**For HTML files:** Open each `.html` file in a text editor and use Find & Replace (usually Ctrl+H on Windows, Cmd+H on Mac) to find the old value and replace it with the new one. Do this for all 13 HTML files.

**For contact.php:** Open `contact.php` and find this line near the top:

```php
define('CLINIC_EMAIL', 'info@thelaserroomstratford.co.uk');
```

Change the email address inside the quotes to the new address.

---

## Opening Hours

Opening hours appear in the footer of every page and on `contact.html`. Current hours:

- Monday – Friday: 9AM – 6PM
- Saturday – Sunday: 11AM – 4PM

To update, open each HTML file and use Find & Replace to locate the current hours text and replace with the new hours. Also check the JSON-LD schema in the `<head>` section — it contains structured opening hours data for Google.

---

*The Laser Room Stratford · thelaserroomstratford.co.uk*
