<?php
/* StudyNest — reusable functions
   Week 2 Workshop — Task 5
   Only functions live in this file: no data, no HTML, no page output. */

// Format a number of weeks as readable text: 1 week / 6 weeks
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keep only the courses at one level, e.g. "Beginner"
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Build the "Title (Length)" lines, e.g. Database Design with MySQL (8 weeks)
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
        $courses
    );
}

// Add up the length of every course and return one number
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
