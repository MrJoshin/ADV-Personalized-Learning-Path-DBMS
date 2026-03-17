<?php
// recommend.php - AUTO RECOMMENDATION ENGINE
// Call this after student submits preferences OR faculty adds grade
// Rule-based: checks grade + preference to recommend next course

include 'db.php';

function generateRecommendations($conn, $student_id) {

    // Get student grades
    $sql = "SELECT p.course_id, p.grade, c.name, c.difficulty
            FROM performance p
            JOIN course c ON p.course_id = c.course_id
            WHERE p.student_id = '$student_id'";
    $perfs = $conn->query($sql);

    // Get student preference
    $pref_sql = "SELECT preference FROM learningpreference
                 WHERE student_id = '$student_id'";
    $pref_res = $conn->query($pref_sql);
    $pref = $pref_res->num_rows > 0
            ? $pref_res->fetch_assoc()['preference']
            : '';

    // Get already recommended courses
    $rec_sql = "SELECT course_id FROM recommendation
                WHERE student_id = '$student_id'";
    $rec_res = $conn->query($rec_sql);
    $already = [];
    while($r = $rec_res->fetch_assoc()) {
        $already[] = $r['course_id'];
    }

    // Get all courses
    $all_sql = "SELECT * FROM course";
    $all_courses = $conn->query($all_sql);

    while($perf = $perfs->fetch_assoc()) {
        $grade = $perf['grade'];
        $course_id = $perf['course_id'];
        $course_name = $perf['name'];

        // Rule 1: Grade A in any course -> recommend a Hard course
        if($grade == 'A') {
            $all_courses->data_seek(0);
            while($course = $all_courses->fetch_assoc()) {
                if($course['difficulty'] == 'Hard'
                   && $course['course_id'] != $course_id
                   && !in_array($course['course_id'], $already)) {
                    $reason = "Excellent grade ($grade) in $course_name.
                               Ready for advanced: {$course['name']}";
                    $ins = "INSERT IGNORE INTO recommendation
                            (student_id, course_id, reason)
                            VALUES ('$student_id',
                                    '{$course['course_id']}',
                                    '$reason')";
                    $conn->query($ins);
                    $already[] = $course['course_id'];
                }
            }
        }

        // Rule 2: Grade B / B+ -> recommend a Medium course
        if($grade == 'B' || $grade == 'B+') {
            $all_courses->data_seek(0);
            while($course = $all_courses->fetch_assoc()) {
                if($course['difficulty'] == 'Medium'
                   && $course['course_id'] != $course_id
                   && !in_array($course['course_id'], $already)) {
                    $reason = "Good grade ($grade) in $course_name.
                               Recommended: {$course['name']}";
                    $ins = "INSERT IGNORE INTO recommendation
                            (student_id, course_id, reason)
                            VALUES ('$student_id',
                                    '{$course['course_id']}',
                                    '$reason')";
                    $conn->query($ins);
                    $already[] = $course['course_id'];
                    break; // one Medium recommendation is enough
                }
            }
        }

        // Rule 3: Preference-based boost
        if(stripos($pref, 'video') !== false) {
            $reason = "Based on your video learning preference,
                       we recommend online-friendly courses.";
            // Recommend Easy courses for video learners starting out
            $all_courses->data_seek(0);
            while($course = $all_courses->fetch_assoc()) {
                if($course['difficulty'] == 'Easy'
                   && !in_array($course['course_id'], $already)) {
                    $ins = "INSERT IGNORE INTO recommendation
                            (student_id, course_id, reason)
                            VALUES ('$student_id',
                                    '{$course['course_id']}',
                                    '$reason')";
                    $conn->query($ins);
                    $already[] = $course['course_id'];
                    break;
                }
            }
        }
    }
}
?>
 
