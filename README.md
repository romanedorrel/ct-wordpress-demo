# WordPress Project Demo – Custom Theme & ACF

## Overview
This repository contains a demonstration WordPress project built to showcase custom theme development, structured content modeling, and clean template architecture using modern WordPress best practices.

The project emphasizes maintainable PHP templates, proper use of the WordPress template hierarchy, and admin-friendly content management via Advanced Custom Fields (ACF). It is intended as a professional demonstration rather than a production site.

---

## Features
- Custom WordPress theme (no page builders)
- Custom Post Type for Projects
- Archive and Single templates using WordPress template hierarchy
- Structured project metadata using Advanced Custom Fields (ACF)
- Responsive, semantic HTML markup
- Performance-conscious asset loading
- Clean separation of content, structure, and presentation

---

## Technology Stack
- WordPress
- PHP
- Advanced Custom Fields (ACF)
- HTML5
- CSS3
- JavaScript
- Git / GitHub

---

## Project Structure
ct-demo-theme/
├── archive-project.php
├── single-project.php
├── functions.php
├── header.php
├── footer.php
├── index.php
├── style.css
└── assets/
├── css/
│ └── main.css
└── js/
└── main.js

---

## Custom Post Type
A custom post type named **Project** is registered to represent individual projects.

- Archive URL: `/projects`
- Single URL: `/projects/project-name`

The archive displays a grid of project cards, while the single template displays detailed project information.

---

## Advanced Custom Fields (ACF)
Structured metadata for each Project is managed using ACF.

### Fields Used
- **Project Summary** – Short description of the project
- **Tech Stack** – Technologies used
- **Project URL** – Link to live site or repository

Fields are rendered conditionally and safely using WordPress-appropriate escaping functions.

---

## Local Development
This project was developed locally using a standard WordPress local environment.

### Recommended setup
- LocalWP or similar local WordPress environment
- PHP 8.x
- WordPress 6.x+

Only the custom theme files are included in this repository. WordPress core files, uploads, and database files are intentionally excluded.

---

## Coding Practices
- WordPress hooks and template hierarchy are used appropriately
- Assets are enqueued using `wp_enqueue_style` and `wp_enqueue_script`
- Output is escaped using `esc_html`, `esc_url`, and `wp_kses_post` where appropriate
- CSS is scoped by template context to avoid global conflicts
- PHP-only files omit closing PHP tags per WordPress coding standards

---

## Purpose
This project exists to demonstrate:
- Real-world WordPress theme development practices
- Clean, readable PHP templates
- Structured content modeling with ACF
- Attention to maintainability, security, and performance

It does not represent a client project and contains no proprietary or confidential material.

---

## Author
**Romane Dorrel**  
Software Engineering | WordPress Development  
GitHub: https://github.com/romanedorrel  
LinkedIn: https://www.linkedin.com/in/romane-dorrel-842b55128/

---

## Next Steps (Optional Enhancements)
- Convert Tech Stack field to an ACF repeater
- Add pagination to project archive
- Add basic accessibility refinements
- Add caching or performance notes
