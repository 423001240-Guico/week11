# Week 11 Activity: The Anti-Hacker Lab

## Project Overview

The Anti-Hacker Lab is a hands-on CodeIgniter 4 security activity focused on protecting web applications against common web vulnerabilities such as Cross-Site Request Forgery (CSRF) and Cross-Site Scripting (XSS).

The activity demonstrates how CodeIgniter 4 security features can be used to secure forms and sanitize user-generated content.

---

## Objective

Secure a vulnerable CodeIgniter 4 form against CSRF and XSS attacks through hands-on implementation.

---

## Learning Outcomes

By completing this activity, students will be able to:

* Enable CSRF protection in CodeIgniter 4
* Add CSRF tokens to HTML forms
* Prevent unauthorized form submissions
* Escape user-generated output using the `esc()` function
* Understand how XSS attacks work
* Apply secure coding practices in web development

---

## Task 1: Enable CSRF Protection

### File Modified

```text
app/Config/Filters.php
```

### Configuration

```php
'before' => [
    'csrf',
]
```

### Purpose

Enables CodeIgniter 4's built-in CSRF filter to verify requests before processing form submissions.

---

## Task 2: Add CSRF Token to Form

### Implementation

```php
<?= csrf_field() ?>
```

### Example

```html
<form method="post">
    <?= csrf_field() ?>
</form>
```

### Purpose

Adds a hidden CSRF token field that must be submitted together with the form request.

Without the token, CodeIgniter blocks the request and returns:

```text
403 Forbidden
```

---

## Task 3: Escape User Output

### Implementation

```php
<?= esc($user_input) ?>
```

### Purpose

Converts special characters into safe HTML entities before displaying user input.

Example:

Input:

```html
<b>John</b>
```

Output:

```text
<b>John</b>
```

Instead of rendering bold text, the browser displays the literal string, preventing XSS attacks.

---

## Security Features Demonstrated

### CSRF Protection

Protects forms from unauthorized submissions by validating a unique security token.

### XSS Prevention

Prevents malicious scripts from executing by escaping user-generated content before rendering.

---

## Expected Results

### CSRF Test

If the CSRF token is removed from the form:

```text
403 Forbidden
```

is displayed.

### XSS Test

Input:

```html
<b>John</b>
```

Output:

```text
<b>John</b>
```

The text is displayed literally and does not execute as HTML.

---

## Technologies Used

* CodeIgniter 4
* PHP
* HTML5
* CSS3
* Bootstrap
* Composer

---

## Project Structure

```text
app/
├── Config/
│   └── Filters.php
│
├── Controllers/
│
├── Views/
│
└── Models/
```

---

## How to Run

1. Clone the repository

```bash
git clone <repository-url>
```

2. Install dependencies

```bash
composer install
```

3. Configure environment settings

```bash
copy env .env
```

4. Start the development server

```bash
php spark serve
```

5. Open the application

```text
http://localhost:8080
```

---

## Author

**Karlo Emanuel Guico**
BS Information Technology

---

## Course Activity

Week 11 Hands-On Activity
The Anti-Hacker Lab: Securing Forms Against CSRF and XSS Attacks
