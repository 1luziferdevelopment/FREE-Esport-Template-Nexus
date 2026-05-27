# NEXUS Esports Template

A modern, multi-page PHP website template with a futuristic esports style.

> Focus: quick setup without build tools, clean structure, strong animations, and an extendable component library.

Developed by LuziferDevelopment: https://luziferdevelopment.de/

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Feature Highlights](#feature-highlights)
3. [What Is Included](#what-is-included)
4. [Technical Requirements](#technical-requirements)
5. [Installation and Local Setup](#installation-and-local-setup)
6. [Configuration](#configuration)
7. [Project Structure](#project-structure)
8. [Pages and Routing](#pages-and-routing)
9. [Design System and Components](#design-system-and-components)
10. [JavaScript Behavior](#javascript-behavior)
11. [Custom Branding and Content](#custom-branding-and-content)
12. [Deployment](#deployment)
13. [Troubleshooting](#troubleshooting)
14. [FAQ](#faq)

---

## Project Overview

This template provides a complete esports website with:

- central PHP configuration
- reusable header and footer includes
- modular CSS files
- interactive JavaScript features
- a dedicated component showcase section

The project is intentionally built without a build pipeline. You can start immediately with a local PHP server.

---

## Feature Highlights

- Multi-page structure with navigation, detail pages, and shared layout
- Hero sections, animations, counters, countdowns, cards, and news teasers
- Component library with showcase pages:
  - Buttons
  - Pagination
  - Progress
  - Accordion
  - Tabs
  - Badges
  - Alerts
  - Changelog timeline
  - Modal
  - Cards
  - Tables (including sorting)
- SEO basics (meta tags, Open Graph, Twitter card)
- Mobile navigation (hamburger menu)
- Discord widget and social links in the footer

---

## What Is Included

### Core Pages

- Home: index.php
- About: about.php
- Team: team.php
- Team Detail: team-detail.php
- Matches: matches.php
- Match Detail: match-detail.php
- Standings: standings.php
- News List: news.php
- News Article: news-article.php
- Partners: partners.php
- Gallery: gallery.php
- Contact: contact.php

### Components Hub

- Hub: components.php
- All demo pages: component-*.php

### Shared Layer

- Includes: includes/config.php, includes/header.php, includes/footer.php
- Styles: css/style.css, css/components.css, css/animations.css, css/pages/*
- Scripts: js/main.js, js/components.js, js/particles.js, js/gallery.js, js/match-detail.js

---

## Technical Requirements

- PHP 7.4 or higher
- Local web server or PHP built-in server
- Modern browser (Chrome, Edge, Firefox, Safari)

Optional but recommended:

- VS Code for editing
- Git for version control

---

## Installation and Local Setup

### 1) Prepare the Project

- Clone the repository or extract the project folder locally
- Change into the project directory

### 2) Start a Local PHP Server

Run this command in the project folder:

```bash
php -S localhost:8000
```

Then open in your browser:

- http://localhost:8000/index.php

### 3) Alternative: XAMPP/WAMP/MAMP

- Move the project into your web root folder (for example htdocs)
- Start Apache
- Open the URL in your browser, for example http://localhost/your-project/index.php

---

## Configuration

The central configuration file is:

- includes/config.php

### Important Constants

- ORG_NAME: Organization name
- SITE_TAGLINE: Tagline
- FOUNDED_YEAR: Foundation year
- CONTACT_EMAIL: Contact email address
- MERCH_SHOP_URL: External shop URL
- DISCORD_WIDGET_ID: Discord server widget ID
- DISCORD_INVITE_CODE: Discord invite code

### Social Links

In includes/config.php, the social_links array includes:

- twitter
- discord
- twitch
- youtube
- instagram

### Navigation

The menu is maintained centrally via nav_menu. Add new pages there so they appear automatically in the header and footer.

---

## Project Structure

```text
.
|-- about.php
|-- components.php
|-- component-*.php
|-- contact.php
|-- gallery.php
|-- index.php
|-- matches.php
|-- news.php
|-- partners.php
|-- standings.php
|-- team.php
|-- assets/
|   |-- icons/
|   `-- images/
|-- css/
|   |-- animations.css
|   |-- components.css
|   |-- style.css
|   `-- pages/
|-- includes/
|   |-- config.php
|   |-- footer.php
|   `-- header.php
`-- js/
    |-- components.js
    |-- gallery.js
    |-- main.js
    |-- match-detail.js
    `-- particles.js
```

---

## Pages and Routing

Each page is implemented as its own PHP file and includes the shared layout:

```php
<?php
require_once 'includes/header.php';
?>

<!-- Page content -->

<?php
require_once 'includes/footer.php';
?>
```

### Page-Specific Assets

- CSS is loaded in includes/header.php based on the file name
- JS is loaded in includes/footer.php based on the file name

For component pages, js/components.js is loaded automatically when:

- the file name is components.php
- the file name starts with component-
- or the variable include_components_js is set to true

---

## Design System and Components

Global CSS base:

- css/style.css

Component styles:

- css/components.css

Animations:

- css/animations.css

The component demo pages provide directly reusable markup patterns and classes for production usage.

---

## JavaScript Behavior

Global interactions:

- js/main.js

Special features:

- js/particles.js for hero canvas effects
- js/gallery.js for gallery interactions
- js/match-detail.js for match/detail views
- js/components.js for component demos (accordion, dropdown, tabs, modal, alerts, sorting, progress)

---

## Custom Branding and Content

### Replace Branding

1. Update values in includes/config.php
2. Replace logos/graphics in assets/images and assets/icons
3. Update social and shop links

### Replace Content

- Edit text directly in each page file
- Replace news, team, match, and partner data in the corresponding PHP files

### Add a New Page

1. Create a new file, for example my-page.php
2. Include header and footer
3. Add the page to nav_menu in includes/config.php
4. If needed, create a new CSS file under css/pages and map it in includes/header.php
5. If needed, map new JS in includes/footer.php

---

## Deployment

### Shared Hosting

1. Upload all files to the server
2. Set the document root to the project folder
3. Configure PHP to version 7.4+
4. Point your domain to index.php

### VPS / Dedicated Server

- Configure an Nginx or Apache virtual host for the project directory
- Enable HTTPS via TLS
- Enable caching and compression (gzip/brotli)

Production recommendations:

- Disable error display
- Enable logging
- Optimize images
- Set HTTP security headers

---

## Troubleshooting

### Page Loads Without Styles

- Check whether css/* files are reachable
- Check whether relative paths remained unchanged after deployment

### JavaScript Features Are Not Working

- Check browser console errors
- Ensure expected IDs/classes exist in the HTML
- Verify that the corresponding script file was loaded

### New Page Does Not Appear in Navigation

- Check the nav_menu entry in includes/config.php
- Ensure the file name matches the real file exactly

### Discord Widget Does Not Load

- Set DISCORD_WIDGET_ID to a valid server
- Check hosting CSP/iframe policies

---

## FAQ

### Do I need Node.js or a build process?

No. The template runs without build tooling.

### Can I use individual pages independently?

Yes. You can use pages modularly as long as header/footer and required CSS/JS files remain included.

### Is this template suitable for multiple projects?

Yes. The central configuration and modular structure make it easy to adapt for new brands or campaigns.

---

## License and Usage

Please add or adjust the license terms in this repository according to your project's needs if no license has been set yet.
