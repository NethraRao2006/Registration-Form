# Student Registration Form

A responsive student application form built with PHP, HTML, CSS, JavaScript, and jQuery. It includes text, email, phone, date, select, radio, checkbox, and textarea controls, plus submit and reset buttons. Valid submissions are displayed as a formatted confirmation page. The form validates input in the browser and again on the server, and escapes submitted values before displaying them.

> This assignment example does not save submissions to a database or accept file uploads. Submitted details are only shown in the response page.

## Run locally

Install PHP 8.1 or later and run this command from the project folder:

```sh
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000).

## Deploy to Render

The included `Dockerfile` makes this app deployable as a Render Web Service:

1. Push these project files to a GitHub repository.
2. In Render, choose **New +** > **Web Service**, and connect the repository.
3. Select **Docker** as the runtime and create the service.
4. Wait for the deployment to finish, then open the service's `onrender.com` URL.
5. click the link https://registration-form-l2pj.onrender.com/index.php

The hosted app uses the same PHP form and does not require environment variables or a database.
