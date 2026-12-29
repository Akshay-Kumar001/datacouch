# DataCouch - AI Training Landing Page

A responsive B2B lead-generation landing page built
for the DataCouch Web Developer Test.

## Live Website

https://datacouch.page.gd/

## Technology Stack

- HTML5
- Custom CSS3
- Vanilla JavaScript (ES6+)
- PHP
- MySQL
- InfinityFree Hosting

## Setup

1. Upload the project files, including .htaccess files,
   into the htdocs directory.
2. Create a MySQL database and import database.sql
   using phpMyAdmin.
3. Update the database credentials, email and site URL
   in includes/config.php.
4. Open the website and test the enquiry form.

## Project Structure

- index.php, thank-you.php: Main pages
- menu.php, form.php, footer.php, testimonials.php:
  Reusable page sections
- includes/: Configuration and shared PHP functions
- actions/: Form submission and request handling
- data/: Programs, testimonials and FAQ arrays
- assets/css/: Stylesheets
- assets/js/: JavaScript functionality
- assets/img/: Images and icons
- database.sql: Database structure

## Five Main Decisions

1. Progressive enhancement:
   The form supports standard PHP POST submission,
   with AJAX added for a better user experience.

2. PDO prepared statements:
   Used for database operations to prevent SQL injection.

3. Form security:
   CSRF tokens, honeypot fields, submission time checks
   and a 60-second session rate limit provide basic
   spam protection.

4. Reusable data:
   PHP arrays are used to manage programs, testimonials
   and FAQs. FAQ content and JSON-LD use the same
   data source.

5. Responsive design and performance:
   Mobile-first CSS, reusable classes, Flexbox, Grid,
   optimized images and deferred scripts are used
   for maintainability and performance.

## Lighthouse Results

- Performance: 94
- Accessibility: 100
- Best Practices: 100
- SEO: 100

## Known Limitations

- InfinityFree may restrict outgoing emails. If an email
  fails, the enquiry is still saved in the database
  and a clear message is displayed.

- Rate limiting is session-based. IP-based rate limiting
  or CAPTCHA can be added for production use.

- Sample statistics, testimonials and contact details
  are used for demonstration purposes.

- Database credentials are excluded from the source ZIP.
  Update includes/config.php before deployment.