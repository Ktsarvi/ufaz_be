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

## pw1 — Student Timetable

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

If `pw1-config.php` is present beside `index.php`, the page loads it and uses the `TIMETABLE_DB_*` values it sets.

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

The `pw1/.user.ini` file disables automatic prepending so `index.php` can load the private configuration. PHP caches `.user.ini` by default for up to five minutes. [PHP `.user.ini` documentation](https://www.php.net/manual/en/configuration.file.per-user.php)

Upload `pw1/index.php`, `pw1/timetable.sql`, and `pw1/.user.ini` to the site's `pw1` directory. Open the [Student Timetable on Alwaysdata](https://teymur.alwaysdata.net/pw1/index.php). If it returns HTTP 500, check the newest `Student Timetable:` line in the account's `admin/logs/php/php.log`. The browser shows the step that failed, and the PHP log has the detailed reason. [Alwaysdata PHP configuration](https://help.alwaysdata.com/en/docs/web-hosting/languages/php/configuration/)

Submit the two source files and the verified page URL in the Moodle homework section. Keep the private database configuration on Alwaysdata.

## PW1 Part A — Customer REST API

Run `npm ci` and `npm run start` from the repository root. Morgan logs requests in the terminal during development.

| GET path | Expected response |
| --- | --- |
| `/` | `Main Route /` as plain text |
| `/api/customers/` | `/api/customers/ Route` as plain text |
| `/api/customers/1` | Customer 1 as JSON |
| `/api/customers/100` | `404` with `Customer_id 100 not found` as plain text |
| `/api/customers/abc` | `400` with a JSON error |

Use `http://localhost:3000` for these requests. The supplied customer records live in `src/db/data-customers.js`. The lookup route lives in `src/routes/findOneCustomerFromJSONfile.js`, and `src/models/` is reserved for Sequelize.

## PW1 Part B — Express on Alwaysdata

Run `cd my-app`, `npm ci`, and `npm start`, then open `http://localhost:3000/`. Both `/` and `/node1` should display `Bonjour Alwaysdata !`. Stop Part A first to free port 3000.

`package.json` declares the dependencies and start command. `package-lock.json` records the resolved versions, and `node_modules/` holds the installed packages. The app uses CommonJS with `"type": "commonjs"` and `const express = require('express');`. To try the ES module version, change `type` to `module` and use `import express from 'express';`.

1. Upload `my-app/app.js`, `my-app/package.json`, and `my-app/package-lock.json` via SFTP or FTPS to `/home/teymur/my-app`. Transfer only those files. [Alwaysdata SFTP documentation](https://help.alwaysdata.com/en/docs/web-hosting/remote-access/sftp/)
2. Connect with `ssh teymur@ssh-teymur.alwaysdata.net`, then run `cd ~/my-app` and `npm install`. [Alwaysdata SSH documentation](https://help.alwaysdata.com/en/docs/web-hosting/remote-access/ssh/)
3. In **Web → Sites**, add a **Node.js** site with address `teymur.alwaysdata.net/node1`, command `node /home/teymur/my-app/app.js`, and working directory `/home/teymur/my-app`. The app uses the host and port Alwaysdata supplies. [Alwaysdata Node.js configuration](https://help.alwaysdata.com/en/docs/web-hosting/languages/nodejs/configuration/)
4. Save and start or restart the site, then verify [the deployed `/node1` page](https://teymur.alwaysdata.net/node1) shows `Bonjour Alwaysdata !`.

## MongoDB customer API

This lab reads from the `ecommerce.customers` collection. In Atlas Data Explorer, use **Add Data → Insert Document**, switch to JSON mode, and paste the array from `ecommerce.customers.json`. The collection should show 10 documents. [Atlas insert guide](https://www.mongodb.com/docs/atlas/atlas-ui/documents/#insert-documents)

From the repository root in PowerShell, prepare the project's local configuration.

```powershell
cd mongodb-api
npm ci
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Open `.env` and replace the placeholder `MONGODB_URI` with the connection string from **Atlas → Connect → Drivers**, using your database user's credentials. Keep `.env` local. Set `PORT=3001` if the PW1 app is already running on port 3000. [Atlas connection guide](https://www.mongodb.com/docs/atlas/driver-connection/)

Run `npm start` or use `npm run dev` to restart automatically on code changes. The API waits for MongoDB before it starts listening.

| GET path on `http://localhost:3000` | Expected response |
| --- | --- |
| `/` | `{ "message": "API is running" }` |
| `/api/customers` | All 10 customers as a JSON array |
| `/api/customers?customer_id=1` | Delly Walford as a JSON object |
| `/api/customers/65bd5591b160156bd9b9f220` | The same customer by MongoDB `_id` |

## PW3 — Object-oriented MySQLi

### Run locally

1. Enable PHP's `mysqli` extension. Create a database named `ufaz_pw3`, or select an existing database you can write to, then import [products.sql](pw3/products.sql) into it.
2. The connection defaults to `127.0.0.1:3306`, user `root`, an empty password, and database `ufaz_pw3`. Set `PRODUCTS_DB_HOST`, `PRODUCTS_DB_PORT`, `PRODUCTS_DB_USER`, `PRODUCTS_DB_PASSWORD`, and `PRODUCTS_DB_NAME` in the environment as needed.
3. Run `php -S 127.0.0.1:8000` from the repository root and open the [product form](http://127.0.0.1:8000/pw3/index.html). The form in `index.html` posts to `index.php`, which handles the submission and displays the stored products.

If your Windows PHP installation has `php_mysqli.dll` in its `ext` directory and has no `php.ini`, use this PowerShell command to load the extension for the local server.

```powershell
$phpExtensionDir = Join-Path (Split-Path (Get-Command php).Source) 'ext'
php -d "extension_dir=$phpExtensionDir" -d extension=mysqli -S 127.0.0.1:8000
```

Enter `50% off O'Reilly "Deluxe" \ Edition` as the product name, `4` as the quantity, and `12.75` as the unit price. After submission, check that the count increases by one and that the name and numbers appear as entered. The successful POST redirects to the list, so refreshing the page does not repeat the insert.

### Object-oriented and procedural calls

[connection.inc.php](pw3/connection.inc.php) creates a `mysqli` connection. In [index.php](pw3/index.php), `prepare()` returns a `mysqli_stmt` for the insert, and `bind_param('sid', ...)` binds a string, integer, and double in placeholder order. The `SELECT` returns a `mysqli_result`, which exposes the row count and fetches the associative rows. The object-oriented style keeps each operation on the connection, statement, or result it acts on. The procedural style passes that same object as the first argument. [PHP MySQLi API styles](https://www.php.net/manual/en/mysqli.quickstart.dual-interface.php)

| Object-oriented                                                      | Procedural                                                                       |
| -------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| `new mysqli($host, $user, $password, $database, $port)`              | `mysqli_connect($host, $user, $password, $database, $port)`                      |
| `$mysqliObject->prepare($sql)`                                       | `mysqli_prepare($mysqliObject, $sql)`                                            |
| `$statement->bind_param('sid', $productName, $quantity, $unitPrice)` | `mysqli_stmt_bind_param($statement, 'sid', $productName, $quantity, $unitPrice)` |
| `$statement->execute()`                                              | `mysqli_stmt_execute($statement)`                                                |
| `$mysqliObject->query($sql)`                                         | `mysqli_query($mysqliObject, $sql)`                                              |
| `$products->num_rows`                                                | `mysqli_num_rows($products)`                                                     |
| `$products->fetch_assoc()`                                           | `mysqli_fetch_assoc($products)`                                                  |
