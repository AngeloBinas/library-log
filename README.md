# Library Book Borrowing Log

A Laravel web app a school librarian can use to manage books and record borrowing and returning.

Group members: Angelo C. Biñas
               Agustin Cordova

## Features
- Books CRUD, with a detail page showing each book's borrowing history
- Borrow a book (decreases `copies_available`) and return it (increases it)
- Borrowing log with status labels (Borrowed / Overdue / Returned), overdue rows highlighted in red, and a status filter
- Business rules: no borrowing at 0 copies, due date must be after today, unique ISBN, cannot delete a book with unreturned borrowings, cannot return twice

## Setup
```bash
git clone <your-repo-url> library-log
cd library-log
composer install
cp .env.example .env
php artisan key:generate
# configure DB_* in .env (SQLite works out of the box: touch database/database.sqlite)
php artisan migrate:fresh --seed
php artisan serve
```
Then open http://127.0.0.1:8000

## Screenshots
_(add screenshots of Books, Add Book, Book Details, Borrow a Book, and Borrowing Log here)_
<img width="1483" height="658" alt="Screenshot 2026-12-02 193834" src="https://github.com/user-attachments/assets/0e227604-4c9d-492d-ab7a-511a405c5e7b" />
