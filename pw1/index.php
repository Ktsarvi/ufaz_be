<?php
ini_set('log_errors', '1');
ini_set('display_errors', '0');
error_reporting(E_ALL);

function databaseSetting($key, $config, $default)
{
    $value = getenv('TIMETABLE_DB_' . strtoupper($key));
    return $value === false ? ($config[$key] ?? $default) : $value;
}

$step = 'setting up PHP';
try {
    if (!extension_loaded('mysqli')) {
        throw new RuntimeException('The mysqli extension is required.');
    }

    $step = 'reading the database configuration';
    $localConfigPath = __DIR__ . '/pw1-config.php';
    if (is_file($localConfigPath)) {
        require $localConfigPath;
    }

    $dbConfig = [];
    $documentRoot = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\');
    if ($documentRoot !== '') {
        $configPath = dirname($documentRoot) . '/timetable-db.php';
        if (is_file($configPath)) {
            $dbConfig = require $configPath;
            if (!is_array($dbConfig)) {
                throw new RuntimeException('timetable-db.php must return an array.');
            }
        }
    }

    $step = 'connecting to MySQL';
    // Report mysqli errors as exceptions in both PHP 7 and PHP 8.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = mysqli_connect(
        databaseSetting('host', $dbConfig, '127.0.0.1'),
        databaseSetting('user', $dbConfig, 'root'),
        databaseSetting('password', $dbConfig, ''),
        databaseSetting('name', $dbConfig, 'ufaz_db_demo'),
        (int) databaseSetting('port', $dbConfig, 3306)
    );
    $step = 'setting the database encoding';
    mysqli_set_charset($connection, 'utf8mb4');

    $step = 'reading the timetable SQL file';
    $sql = file_get_contents(__DIR__ . '/timetable.sql');
    if ($sql === false) {
        throw new RuntimeException('The timetable query could not be read.');
    }

    $step = 'querying the lessons';
    $lessons = mysqli_query($connection, $sql);
    $returnedRows = mysqli_num_rows($lessons);

    $lessonCountResult = mysqli_query($connection, 'SELECT COUNT(*) FROM lessons');
    $lessonCount = (int) mysqli_fetch_row($lessonCountResult)[0];
    mysqli_free_result($lessonCountResult);
} catch (Throwable $error) {
    error_log('Student Timetable: Error while ' . $step . '. ' . $error->getMessage());
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('The student timetable could not be loaded. Error while ' . $step . '.');
}

function escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Timetable</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.min.css"
          integrity="sha384-5jAaPzKxyMbZrLUcs4QPhUJTzEYuaYFBfAYCHLJRi3dCYUa++EkFgpZDwDqVX0zd" crossorigin="anonymous">
    <style>
        body {
            margin: 0;
            background: #f1f5f9;
            color: #172536;
            font: 1rem/1.5 system-ui, sans-serif;
        }

        main {
            max-width: 78rem;
            margin: auto;
            padding: clamp(1rem, 4vw, 3rem);
        }

        h1 {
            margin: 0;
            font-size: clamp(1.75rem, 5vw, 2.75rem);
            line-height: 1.15;
        }

        .query-status {
            margin: 0.75rem 0 1.5rem;
            color: #42556a;
        }

        .table-frame {
            overflow-x: auto;
            padding: clamp(0.75rem, 2vw, 1.25rem);
            border: 1px solid #cbd5e1;
            border-radius: 0.75rem;
            background: #fff;
        }

        .timetable {
            width: 100%;
            min-width: 47rem;
            border-collapse: collapse;
        }

        .timetable th, .timetable td {
            padding: 0.55rem 0.65rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        .timetable thead {
            background: #e8eff8;
        }

        .timetable td:nth-child(-n+4) {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .timetable input {
            box-sizing: border-box;
            width: 100%;
            min-width: 4.75rem;
            padding: 0.4rem;
            border: 1px solid #8194aa;
            border-radius: 0.25rem;
            background: #fff;
            color: inherit;
            font: inherit;
            font-size: 0.875rem;
        }

        :focus-visible {
            outline: 2px solid #1654a4;
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <main>
        <h1>Student Timetable</h1>
        <p class="query-status">
            Database connected. The query returned <strong><?= number_format($returnedRows) ?></strong> rows.
            The lessons table contains <strong><?= number_format($lessonCount) ?></strong> rows.
            <?= $returnedRows === $lessonCount ? 'Counts match.' : 'Counts differ.' ?>
        </p>

        <div class="table-frame">
            <table id="timetable" class="timetable display" aria-label="Student timetable">
                <thead>
                    <tr>
                        <th scope="col">Lesson date</th>
                        <th scope="col">Start time</th>
                        <th scope="col">End time</th>
                        <th scope="col">Duration (h)</th>
                        <th scope="col">Class</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Professor</th>
                    </tr>
                    <tr id="column-filters" data-dt-order="disable" hidden>
                        <td><input type="search" aria-label="Filter by lesson date" placeholder="Filter"></td>
                        <td><input type="search" aria-label="Filter by start time" placeholder="Filter"></td>
                        <td><input type="search" aria-label="Filter by end time" placeholder="Filter"></td>
                        <td><input type="search" aria-label="Filter by duration" placeholder="Filter"></td>
                        <td><input type="search" aria-label="Filter by class" placeholder="Filter"></td>
                        <td><input type="search" aria-label="Filter by subject" placeholder="Filter"></td>
                        <td><input type="search" aria-label="Filter by professor" placeholder="Filter"></td>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($lesson = mysqli_fetch_assoc($lessons)): ?>
                        <?php
                        $professor = trim(($lesson['professor_first_name'] ?? '') . ' ' . ($lesson['professor_last_name'] ?? ''));
                        ?>
                        <tr>
                            <td><?= escape($lesson['course_date']) ?></td>
                            <td><?= escape($lesson['start_time']) ?></td>
                            <td><?= escape($lesson['end_time']) ?></td>
                            <td><?= escape($lesson['course_duration']) ?></td>
                            <td><?= escape($lesson['class_full_name'] ?? 'Unavailable') ?></td>
                            <td><?= escape($lesson['subject'] ?? 'Unavailable') ?></td>
                            <td><?= escape($professor !== '' ? $professor : 'Unavailable') ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.min.js"
            integrity="sha384-VQb2IR8f6y3bNbMe6kK6H+edzCXdt7Z/3GtWA7zYzXcvfwYRR5rHGl46q28FbtsY" crossorigin="anonymous"></script>
    <script>
        if (window.jQuery && jQuery.fn.DataTable) {
            $('#column-filters').prop('hidden', false);
            $('#timetable').DataTable({
                order: [[0, 'asc'], [1, 'asc']],
                titleRow: 0,
                scrollX: true,
                pageLength: 25,
                language: {
                    emptyTable: 'No lessons are scheduled.',
                    zeroRecords: 'No lessons match the current filters.'
                },
                initComplete: function () {
                    const table = this.api();
                    $(table.table().header()).on('input', 'input', function () {
                        const columnIndex = this.closest('td').cellIndex;
                        table.column(columnIndex).search(this.value).draw();
                    });
                }
            });
        }
    </script>
</body>
</html>
<?php
mysqli_free_result($lessons);
mysqli_close($connection);
