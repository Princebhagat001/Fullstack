<?php
$featuredCourses = [
  [
    "title" => "Full Stack Development",
    "description" => "Learn HTML, CSS, JavaScript, PHP and MySQL.",
    "image" => "Public/image2.jpg",
    "alt" => "Laptop showing HTML code on screen",
    "category" => [
      "Type" => "Programming Course",
      "Level" => "Beginner",
      "Length" => "6 weeks"
    ],
    "link" => "https://www.w3schools.com/html/"
  ],
  [
    "title" => "Software Development",
    "description" => "Learn software development using Java.",
    "image" => "Public/image3.jpg",
    "alt" => "Database diagram on a whiteboard",
    "category" => [
      "Type" => "Programming Course",
      "Level" => "Intermediate",
      "Length" => "8 weeks"
    ],
    "link" => "https://www.w3schools.com/java/"
  ],
  [
    "title" => "Machine Learning",
    "description" => "Learn basic concepts of AI and Machine Learning.",
    "image" => "Public/image1.jpg",
    "alt" => "Students studying together in a library",
    "category" => [
      "Type" => "Machine Learning Course",
      "Level" => "Beginner",
      "Length" => "5 weeks"
    ],
    "link" => "https://www.w3schools.com/ai/"
  ]
];

function formatDuration($weeks) {
  if ($weeks == 1) {
    return "1 week";
  } else {
    return $weeks . " weeks";
  }
}

function getCoursesByLevel($courses, $level) {
  return array_filter($courses, function($course) use ($level) {
    return $course["category"]["Level"] == $level;
  });
}

function getCourseSummaries($courses) {
  return array_map(function($course) {
    return $course["title"] . " (" . $course["category"]["Length"] . ")";
  }, $courses);
}

function getTotalWeeks($courses) {
  return array_reduce($courses, function($total, $course) {
    return $total + (int) $course["category"]["Length"];
  }, 0);
}
