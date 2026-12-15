# Silverline Portfolio inside CodeIgniter 4

## URLs
- `http://localhost:8080/` opens the original CodeIgniter welcome page.
- `http://localhost:8080/portfolio` opens the two-member portfolio.
- Other portfolio pages: `/portfolio/projects`, `/portfolio/contact`, `/portfolio/our-school`, `/portfolio/developer-info`.

## Run
1. Place this project folder in your repository clone.
2. Ensure dependencies are installed if your clone does not already include `vendor/`: run `composer install` in the project root.
3. Ensure PHP 8.2+ and required extensions (intl, mbstring) are enabled.
4. Run `php spark serve --host 127.0.0.1 --port 8080`.
5. Open the URLs above.

The `.env` file is configured for development and `http://localhost:8080/`. The original CI welcome controller remains unchanged. The portfolio uses separate header, navigation, and footer partials.

## Update member/project content
Edit `app/Controllers/Portfolio.php` in `members()` and `projects()`. Replace placeholder images in `public/assets/portfolio/`. Replace the Mission and Philosophy placeholders in `app/Views/portfolio/school.php` with the exact official CCC statements. Confirm all sample biographies and responsibility descriptions before submission.

## Contact form
Uses JavaScript and server-side validation with the `Contact` class. It does not send email and does not store submissions.

## OOP classes
`app/Libraries/Person.php`, `Developer.php`, `Project.php`, and `Contact.php` are used by the portfolio controller and views.
