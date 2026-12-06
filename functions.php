<?php
// PHP helper functions

// formatDuration(): takes a number and returns text formatted as weeks
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// getCoursesByLevel(): takes a level name and returns the matching courses
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["level"] === $level
    );
}

// getCourseSummaries(): returns a list of <li> summary lines
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => "<li>" . $course["intro"] . " ("
            . formatDuration((int) $course["category"]["length"]) . ")</li>",
        $courses
    );
}

// getTotalWeeks(): returns the sum of all course lengths
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["length"],
        0
    );
}