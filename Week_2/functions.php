<?php
// Reusable functions for Gyan Hub.
// This file only holds functions: no HTML, no data and no page output.

// Turns a number of weeks into text, e.g. 6 -> "6 weeks", 1 -> "1 week".
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level, e.g. "Beginner".
// array_filter keeps the items where the rule returns true.
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Builds one "Title (Length)" line for every course.
// array_map changes every item and returns a new list.
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

// Adds up the length of every course into one number of weeks.
// array_reduce combines all the items into one value.
// (int) turns "6 weeks" into 6.
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
