# Library Book Borrowing Log

A Laravel web app a school librarian can use to manage books and record borrowing and returning.

Group members: Angelo C. Biñas <br>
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
<img width="1483" height="658" alt="Screenshot 2026-12-02 193834" src="https://github.com/user-attachments/assets/0e227604-4c9d-492d-ab7a-511a405c5e7b" />
<img width="1476" height="661" alt="Screenshot 2026-12-02 193904" src="https://github.com/user-attachments/assets/69445821-68b7-40b5-9201-169be04f17a3" />
<img width="1486" height="649" alt="Screenshot 2026-12-02 194020" src="https://github.com/user-attachments/assets/9f007c25-089b-401e-a5e2-65f5f783cc85" />
<img width="1482" height="694" alt="Screenshot 2026-12-02 194205" src="https://github.com/user-attachments/assets/789df85f-e0e2-400e-a5b9-69a3d8779cb8" />
<img width="1483" height="680" alt="Screenshot 2026-12-02 194225" src="https://github.com/user-attachments/assets/78efe818-ddef-4232-b2e8-333fa772ce9c" />
<img width="1476" height="661" alt="Screenshot 2026-12-02 193904" src="https://github.com/user-attachments/assets/f8682d60-63e1-448a-98f8-5be62e492f18" />
<img width="1473" height="663" alt="Screenshot 2026-12-02 194034" src="https://github.com/user-attachments/assets/7878f1c8-2dd2-44bd-a71e-a880a5fcf5aa" />
<img width="1486" height="649" alt="Screenshot 2026-12-02 194020" src="https://github.com/user-attachments/assets/2e1087a7-e0f3-45c0-a7e7-fb77c2829c08" />
<img width="1480" height="626" alt="Screenshot 2026-12-02 193923" src="https://github.com/user-attachments/assets/413571e2-3aef-4a6f-a702-80d072102242" />
<img width="1482" height="664" alt="Screenshot 2026-12-02 194049" src="https://github.com/user-attachments/assets/fdae9063-b5da-444c-b606-c9bdd5333c65" />




