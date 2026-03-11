# Barn Dog WordPress Theme

A modern WooCommerce theme for Barn Dog Lifetime Dog Houses.

## Requirements
- WordPress 6.0+
- PHP 8.0+
- WooCommerce 8.0+

## Installation on Cloudways
1. Zip the `barn-dog-theme/` folder
2. In WordPress Admin → Appearance → Themes → Add New → Upload Theme
3. Activate the theme
4. Install & activate WooCommerce
5. Create these pages in WordPress (Settings → WooCommerce will prompt you):
   - Shop
   - Cart
   - Checkout
   - My Account
6. Create a page titled **"Our Mission"** with slug `our-mission` and assign template **"Our Mission"**
7. Set the front page: Settings → Reading → Static Page → select your homepage
8. Assign the **"Home"** template to your homepage

## Adding Products
1. WooCommerce → Products → Add New
2. Set product type to **Variable Product** to enable size (S/M/L) variations
3. Under **Attributes**, add `Size` with values: Small, Medium, Large
4. Under **Variations**, set prices per size
5. Add a featured image
6. Check **Featured** to display on the homepage

## Custom Orders
Update the email address in `footer.php` and `front-page.php` to your actual email.

## Colors
The theme uses CSS variables in `style.css`. Primary brand colors:
- Barn Red: `#8B2020`
- Cream: `#F5F0E8`
- Gold: `#C8922A`
- Charcoal: `#1E1E1E`

## File Structure
```
barn-dog-theme/
├── style.css              ← Theme stylesheet + metadata
├── functions.php          ← Theme setup, WooCommerce config
├── header.php             ← Site header + navigation
├── footer.php             ← Site footer + features strip
├── front-page.php         ← Homepage template
├── page.php               ← Generic page template
├── index.php              ← Fallback template
├── assets/
│   └── js/main.js         ← Theme JavaScript
├── templates/
│   └── page-our-mission.php ← Our Mission page template
└── woocommerce/
    ├── archive-product.php  ← Shop page
    ├── single-product.php   ← Product detail page
    ├── content-product.php  ← Product card (loop)
    ├── cart/cart.php        ← Cart page
    ├── checkout/
    │   └── form-checkout.php ← Checkout page
    └── myaccount/
        └── my-account.php   ← Account page
```
