# BookNest — Book Review Club

**Every Book Has a Story to Share.**

BookNest is a web-based book review platform designed for readers who want to discover new books, share their opinions, and connect with a community of book lovers.

The platform brings books and readers together in one place, creating a space where everyone can explore stories, express their thoughts, and discover different perspectives.

---

## Features

### User Authentication
- User registration and login.
- Password hashing for secure password storage.
- Session-based authentication.
- Different access levels for regular users and administrators.

### Book Collection
- Browse the book collection.
- Explore book details, including titles, authors, and categories.
- View book cover images and descriptions.
- Discover books from different genres.

### Reviews & Ratings
- A book-focused review community.
- Book ratings on a 1–5 star scale.
- Review management through the administration panel.

### Admin Dashboard
- Dedicated administrator dashboard.
- Add new books to the collection.
- Edit existing book information.
- Delete books from the collection.
- View and manage submitted reviews.
- Role-based access control to protect administrative pages.

---

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Frontend interactions |
| PHP | Backend development |
| MySQL | Database management |
| PDO / MySQLi | Database connectivity |
| Git & GitHub | Version control and collaboration |

---

## Project Structure

```text
a3-book-club/
├── admin/
├── css/
├── database/
├── images/
├── includes/
├── uploads/
├── index.php
├── books.php
├── books-detail.php
├── login.php
├── register.php
├── config.php
└── README.md
```

---

## Run the Project

Start Apache and MySQL in XAMPP, then open the following address in your browser:

```text
https://booknest.freepage.cc/
```

---

## Security

- Password hashing using PHP's `password_hash()`.
- Password verification using `password_verify()`.
- Prepared SQL statements to help prevent SQL injection.
- Session-based user authentication.
- Role-based authorization for administrator pages.
- CSRF token validation for administrative actions.

---

## Project Goal

The goal of BookNest is to combine web development technologies with a practical book community platform.

Through this project, we aim to create a user-friendly environment where readers can explore books, exchange ideas, and enjoy a shared passion for reading.

---

## Team Members

| Name | Role |
|---|---|
| Hilal Esma Sümeyra Karahan | Project Developer |
| Yağız Ezel | Project Developer |

---

**BookNest — Where Readers Connect and Stories Come Alive.**

Live Adress: http://booknest.freepage.cc
