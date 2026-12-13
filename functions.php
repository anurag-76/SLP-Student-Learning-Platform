<?php


function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

//Array filtering
// Keeps only the courses whose category["Level"] matches $level

function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    function($course) => $course["category"]["Level"] === $level
  );
}

//Array mapping
// Builds a list of "Title (Length)" lines, e.g. "Complete Python Course (6 weeks)"
function getCourseSummaries($courses) {
  return array_map(
    function($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
}


//Array reduce
// Adds up the length of every course and returns a number
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    function($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}