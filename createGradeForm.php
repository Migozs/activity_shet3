<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Grade</title>
</head>
<body>
<div class="nav">
    <ul>
        <li><a href="colleges.php">Colleges</a></li>
        <li><a href="programs.php">Programs</a></li>
        <li><a href="students.php">Students</a></li>
        <li><a href="courses.php">Courses</a></li>
        <li><a href="grades.php">Grades</a></li>
    </ul>
</div>

<div class="content">
    <div class="formcontainer">
        <div class="formdiv">
            <h2>Add Grade</h2>
            <form action="createGradeProcess.php" method="post">
                <div class="inputgroup">
                    <label>Student</label>
                    <select name="student_number" class="selectelement" required>
                        <option value="">-- Select Student --</option>
                        <?php
                        include_once 'conn.php';
                        $students = $conn->query("SELECT student_number, first_name, last_name FROM student ORDER BY last_name");
                        while ($student = $students->fetch_assoc()):
                        ?>
                        <option value="<?php echo $student['student_number']; ?>">
                            <?php echo $student['last_name'] . ', ' . $student['first_name'] . ' (' . $student['student_number'] . ')'; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="inputgroup">
                    <label>Course</label>
                    <select name="course_code" class="selectelement" required>
                        <option value="">-- Select Course --</option>
                        <?php
                        $courses = $conn->query("SELECT course_code, course_title FROM course ORDER BY course_code");
                        while ($course = $courses->fetch_assoc()):
                        ?>
                        <option value="<?php echo $course['course_code']; ?>">
                            <?php echo $course['course_title'] . ' (' . $course['course_code'] . ')'; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="inputgroup">
                    <label>Grade</label>
                    <input type="number" name="grade" placeholder="e.g. 1.25" step="0.01" min="1.00" max="5.00" required>
                </div>
                <div class="inputgroup">
                    <label>Semester</label>
                    <select name="semester" class="selectelement" required>
                        <option value="">-- Select Semester --</option>
                        <option value="1st Semester">1st Semester</option>
                        <option value="2nd Semester">2nd Semester</option>
                        <option value="Summer">Summer</option>
                    </select>
                </div>
                <div class="inputgroup">
                    <label>School Year</label>
                    <input type="text" name="school_year" placeholder="e.g. 2023-2024" required>
                </div>
                <input type="submit" value="Submit">
            </form>
        </div>
    </div>
</div>
</body>
</html>