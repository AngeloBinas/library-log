# Library Book Borrowing Log

A Laravel web app a school librarian can use to manage books and record borrowing and returning.

**Group members:** _(add your names here)_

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
