# Cookie Theft Prevention using HttpOnly & Secure Flags

This is a simple PHP + MySQL demo project that shows how to prevent cookie theft using secure session flags.

## Features
- Secure login and registration system
- Passwords stored using `password_hash` and verified with `password_verify`
- Session cookies with `HttpOnly` and `Secure` flags
- Logout destroys session
- Demo cosmetics store homepage after login

## Setup Instructions
1. Install [XAMPP](https://www.apachefriends.org/).
2. Start Apache and MySQL in XAMPP.
3. Create a database `cos_db` in phpMyAdmin and a table:

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  uname VARCHAR(50) NOT NULL UNIQUE,
  pwd VARCHAR(255) NOT NULL
);
