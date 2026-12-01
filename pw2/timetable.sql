SELECT
    l.lesson_id,
    l.course_date,
    l.start_time,
    l.end_time,
    l.course_duration,
    c.class_full_name,
    s.subject,
    p.first_name AS professor_first_name,
    p.last_name AS professor_last_name
FROM lessons AS l
LEFT JOIN classes AS c ON c.class_id = l.class_id
LEFT JOIN subjects AS s ON s.subject_id = l.subject_id
LEFT JOIN professors AS p ON p.professor_id = l.professor_id
ORDER BY l.course_date, l.start_time, l.lesson_id;
