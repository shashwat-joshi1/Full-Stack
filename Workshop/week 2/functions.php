
<?php

// 1. FORMAT COURSE DURATION
function formatDuration($weeks) {

    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }

}


// 2. GET COURSES BY LEVEL
function getCoursesByLevel($courses, $level) {

    return array_filter($courses, function($course) use ($level) {

        return $course["category"]["Level"] == $level;

    });

}


// 3. GET COURSE SUMMARIES
function getCourseSummaries($courses) {

    return array_map(function($course) {

        $title = $course["title"];

        $weeks = (int) $course["category"]["Length"];

        return $title . " (" . formatDuration($weeks) . ")";

    }, $courses);

}


// 4. GET TOTAL STUDY WEEKS
function getTotalWeeks($courses) {

    return array_reduce($courses, function($total, $course) {

        $weeks = (int) $course["category"]["Length"];

        return $total + $weeks;

    }, 0);

}

?>
