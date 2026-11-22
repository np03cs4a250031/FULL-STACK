<?php
/* StudyNest — reusable functions
   Week 2 Workshop built these for a hard-coded array.
   Week 4 Workshop keeps them, but they now work on rows from the database. */

// Format a number of weeks as readable text: 1 week / 6 weeks
function formatDuration($weeks) {
    return (int) $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keep only the courses at one level, e.g. "Beginner"
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => ($course["cat_level"] ?? '') === $level
    );
}

// Build the "Title (Length)" lines, e.g. Python (12 weeks)
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["c_title"] . " (" . formatDuration($course["c_length"]) . ")",
        $courses
    );
}

// Work out which picture a course card should show.
// An uploaded file wins. A local path from the database is used as it is.
// The Workshop 3 rows hold external URLs that have since gone dead (404/403),
// so anything starting with http falls back to an icon shipped with the site.
function courseImage($row) {
    if (!empty($row['c_image'])) {
        return 'uploads/' . rawurlencode($row['c_image']);
    }

    $src = $row['img_src'] ?? '';
    if ($src !== '' && stripos($src, 'http') !== 0) {
        return $src;
    }

    $fallbacks = [
        1 => 'images/course-database.svg',
        2 => 'images/resource-programming.svg',
        3 => 'images/course-architecture.svg',
        4 => 'images/resource-math.svg',
        5 => 'images/study-featured.svg',
    ];
    return $fallbacks[(int) ($row['res_id'] ?? 0)] ?? 'images/resource-science.svg';
}

// Add up the length of every course and return one number
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["c_length"],
        0
    );
}
