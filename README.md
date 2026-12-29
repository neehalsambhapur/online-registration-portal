# EnrollNow – Online Registration Portal

A three-page registration application built using HTML, CSS, JavaScript, jQuery and PHP.

## Pages
1. `index.php` – landing page
2. `register.php` – registration form with JavaScript/jQuery validation
3. `success.php` – PHP validation and formatted submission confirmation

## Run locally
- Install XAMPP.
- Copy the `online_registration_portal` folder into `C:\xampp\htdocs\`.
- Start **Apache** from the XAMPP Control Panel.
- Open `http://localhost/online_registration_portal/` in your browser.

PHP is required; do not open the PHP files directly using File Explorer or a static preview extension.

## Host on Render
This project includes a Dockerfile so it can run as a PHP web service.
1. Extract this ZIP and upload the project to a GitHub repository.
2. Sign in to Render and choose **New → Web Service**.
3. Connect the GitHub repository containing the `Dockerfile`.
4. Render should detect the Docker environment. If asked, select **Docker**.
5. Choose an instance plan and click **Deploy Web Service**.
6. Open the generated `onrender.com` URL after deployment finishes.

## Important
This demo validates and displays submitted data, but does not save it to a database or email it. Add a database and privacy/security controls before using it for real registrations. jQuery is loaded from the official jQuery CDN, so internet access is needed for the jQuery validation script.
