# UFAZ Backend Web Development

Repository for practical coursework and assignments in backend web development.

- **Main Website:** [https://teymur.alwaysdata.net/](https://teymur.alwaysdata.net/)

---

## PW0: Credit / Loan Repayment Schedule

Implementation of a free-of-charge credit repayment schedule calculator using PHP.

- **PW0 - Step 1:** [https://teymur.alwaysdata.net/pw0/step1.php](https://teymur.alwaysdata.net/pw0/step1.php)  
  Displays the repayment table schedule using predefined initial variables, a `for` loop, and the `strtotime()` function.

- **PW0 - Step 2:** [https://teymur.alwaysdata.net/pw0/step2.php](https://teymur.alwaysdata.net/pw0/step2.php)  
  An interactive HTML web form that accepts the loan amount, initial deposit, and duration, processing the input via `$_POST` to dynamically generate the repayment schedule.

## PW1 — Student Timetable

### 1. Database and query

Create a new database named `ufaz_db_demo` and import the supplied `ufaz_students_lessons_absencesStructureDataNoConstraint_DataIntegrityOK.sql` as UTF-8. Use a new database because the dump recreates its tables. If MySQL rejects the legacy `0000-00-00` default, prepend the following statement to a copy of the dump and import that copy. The change applies only to the import connection.

```sql
SET SESSION sql_mode = REPLACE(REPLACE(@@SESSION.sql_mode, 'NO_ZERO_DATE', ''), 'NO_ZERO_IN_DATE', '');
```

Run [the timetable query](pw1/timetable.sql) in the database's phpMyAdmin SQL tab. Compare the result with `SELECT COUNT(*) FROM lessons;`. On the supplied dataset, phpMyAdmin confirmed **1,799 lessons** and **1,799 query rows**. The three `LEFT JOIN`s use the IDs on each lesson to look up its class, subject, and professor. Each lookup targets a primary key, so it can match at most once. The joins retain the lesson even when a lookup is missing. The query uses `course_date` from the dump and displays the stored duration in hours. Six lessons have a stored duration that differs from the interval between their start and end times.

```mermaid
erDiagram
    CLASSES ||--o{ STUDENTS : has
    CLASSES ||--o{ LESSONS : schedules
    SUBJECTS ||--o{ LESSONS : covers
    PROFESSORS ||--o{ LESSONS : teaches
    STUDENTS ||--o{ ABSENCES : records
    LESSONS ||--o{ ABSENCES : has
```

| Child table and column | Parent primary key        | Relationship                              |
| ---------------------- | ------------------------- | ----------------------------------------- |
| `students.class_id`    | `classes.class_id`        | One class has many students               |
| `lessons.class_id`     | `classes.class_id`        | One class has many lessons                |
| `lessons.subject_id`   | `subjects.subject_id`     | One subject has many lessons              |
| `lessons.professor_id` | `professors.professor_id` | One professor teaches many lessons        |
| `absences.student_id`  | `students.student_id`     | One student can have many absence records |
| `absences.lesson_id`   | `lessons.lesson_id`       | One lesson can have many absence records  |

Conceptually, students and lessons have a many-to-many relationship for absences. Logically, `absences` is the junction table and stores the absence duration. Physically, the dump enforces one record per student–lesson pair with `UNIQUE (student_id, lesson_id)`. Its primary keys and matching ID columns show the intended relationships, and the imported schema leaves those foreign keys unenforced.

### 2. Local PHP page

Enable the `mysqli` PHP extension. The page defaults to MySQL on `127.0.0.1:3306` with the local user `root`, an empty password, and the database `ufaz_db_demo`. Set `TIMETABLE_DB_HOST`, `TIMETABLE_DB_PORT`, `TIMETABLE_DB_USER`, `TIMETABLE_DB_PASSWORD`, and `TIMETABLE_DB_NAME` as needed before starting PHP.

```sh
php -S 127.0.0.1:8000
```

Open [Student Timetable on localhost](http://127.0.0.1:8000/pw1/). The script logs PHP errors, selects the database on connection, and uses `utf8mb4` for MySQL traffic. It exits with HTTP 500 on database errors. After a successful query, `mysqli_num_rows()` gives the result count, and `mysqli_fetch_assoc()` supplies each row for the seven-column table. `htmlspecialchars()` escapes the values before they appear in HTML.

### 3. DataTables controls

The page loads pinned jQuery and DataTables assets from their CDNs. Click a heading to sort, use the general search to search across the timetable, or combine the fields directly under the headings to narrow the results. The controls also support pagination and page-size selection. [DataTables column search reference](https://datatables.net/examples/core/api/multi_filter.html)

### 4. Alwaysdata and Moodle

Select the database in Alwaysdata phpMyAdmin and run `SELECT COUNT(*) FROM lessons;` to confirm the import. If you still need to import the supplied dump, use a new database. Get the server, full database name, and permitted database user from **Databases → MySQL**. [Alwaysdata database settings](https://help.alwaysdata.com/en/docs/web-hosting/databases/mariadb/)

Create a private `timetable-db.php` one directory above the site's document root. For a document root of `/home/teymur/www`, use `/home/teymur/timetable-db.php`. Fill it with the values for your database user. Existing `TIMETABLE_DB_*` environment variables override the corresponding file values.

```php
<?php
return [
    'host' => 'mysql-teymur.alwaysdata.net',
    'port' => 3306,
    'user' => 'your_mysql_user',
    'password' => 'your_mysql_password',
    'name' => 'your_full_mysql_database_name',
];
```

If you already have a `pw1-config.php` that sets the five `TIMETABLE_DB_*` values with `putenv()`, keep it beside `index.php`. The page loads it using its own directory. The updated `.user.ini` disables PHP's automatic prepend, which previously tried to open `/pw1-config.php` at the filesystem root. PHP caches `.user.ini` by default for up to five minutes. [PHP `.user.ini` documentation](https://www.php.net/manual/en/configuration.file.per-user.php)

Upload `pw1/index.php`, `pw1/timetable.sql`, and the updated `pw1/.user.ini` to the site's `pw1` directory. Open the [Student Timetable on Alwaysdata](https://teymur.alwaysdata.net/pw1/index.php). If it returns HTTP 500, check the newest `Student Timetable:` line in the account's `admin/logs/php/php.log`. The browser shows the step that failed, and the PHP log has the detailed reason. [Alwaysdata PHP configuration](https://help.alwaysdata.com/en/docs/web-hosting/languages/php/configuration/)

Submit the two source files and the verified page URL in the Moodle homework section. Keep the private database configuration on Alwaysdata.
