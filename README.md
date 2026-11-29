# University Student Information and Academic Management System

Mini project – BCA, V Semester
Razin Abdul Saleem – 20231BCA0169

## How to run (XAMPP)

1. Copy this whole folder to `C:\xampp\htdocs\sims`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open http://localhost/phpmyadmin → **Import** → choose `database.sql` → **Go**.
4. Open http://localhost/sims in the browser.
5. Click **Sign up here**, create an account, then log in.

## Files

| File | Purpose |
|---|---|
| index.php | Login page (splash page) |
| register.php | Sign up for new users |
| dashboard.php | Display all students, search |
| add_student.php | Add a new student (INSERT) |
| edit_student.php | Edit a student (UPDATE) |
| delete_student.php | Delete a student (DELETE) |
| student_form.php | Form shared by Add and Edit |
| xml_view.php | XML page – reads and shows students.xml |
| students.xml | XML document with all student records (auto-updated) |
| config.php | MySQL connection, login check, XML export |
| header.php / footer.php | Common menu and footer |
| css/style.css | Styling |
| js/validation.js | JavaScript validation |
| database.sql | Database structure and sample data |

## Hosting on Vercel

The same code also runs on Vercel (`vercel.json` + `api/index.php`, using the
community `vercel-php` runtime) with a free cloud MySQL database (Aiven).

1. Import `database.sql` into the cloud MySQL database.
2. In Vercel → Project → Settings → Environment Variables add:
   `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME=university_db`, `DB_SSL=1`.
3. Deploy. On Vercel, PHP sessions are stored in the `sessions` table and
   `students.xml` is rebuilt in `/tmp` from the database.
