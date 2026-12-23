# The Moving Table

A website for a rotating pop-up supper club: themed menus, chef stories, photos, a seat reservation form and an admin page.
Built with PHP, MySQL, Bootstrap 5 and Tailwind CSS 4. Everything is included, so it runs without internet.

## Run it with XAMPP

1. Copy this folder into `htdocs`.
2. Start Apache and MySQL.
3. Open `http://localhost/phpmyadmin`, choose Import and import `database.sql`.
4. Open `http://localhost/el3anteel/`.

If your MySQL username or password is not the XAMPP default (`root`, no password), change it in `includes/config.php`.

## Admin

Use the Admin link in the footer. Username `admin`, password `supperclub`.
**Change the password before putting the site online**; the steps are in `includes/config.php`.

Admins can confirm, cancel, edit, delete and filter reservations, and see how many seats are taken at each dinner.

## Where the requirements are

| Requirement | File |
| --- | --- |
| Menu cards in CSS Grid | `.menu-grid` and `.menu-card` in `assets/css/style.css` |
| Responsive design | Bootstrap grid, plus the grid and media queries in `style.css` |
| Navigation that highlights the current page | `includes/header.php` |
| Bootstrap navbar and reservation form | `includes/header.php`, `reserve.php`, `includes/reservation_fields.php` |
| Tailwind menu-card styling and hover effects | `tw:` classes in `menus.php` |
| Reservation form handled by PHP | `reserve.php`, `includes/functions.php` |
| MySQL table | `database.sql` |
| Admin view | `admin.php`, `admin_edit.php`, `admin_login.php`, `admin_logout.php` |

## Changing the content

Dinners, chefs and photos are in `includes/data.php`. A dinner stops taking reservations after its date, so
update the dates for each new season. Don't rename a dinner's key (such as `oyster-night`) once it has reservations.

Photos are from Flickr under CC BY 2.0. The photographers are credited at the bottom of the Photos page, so keep that section if you keep the photos.
