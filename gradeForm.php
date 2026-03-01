<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Grade</title>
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
            <h2>Update Grade</h2>
            <?php
            include_once 'conn.php';
            $grade_id = $_GET['grade_id'];
            $result = $conn->query("SELECT * FROM grade WHERE grade_id = $grade_id");
            $grade = $result->fetch_assoc();
            ?>
            <form action="gradeProcess.php" method="post">
                <input type="hidden" name="grade_id" value="<?php echo $grade['grade_id']; ?>">

                <div class="inputgroup">
                    <label>Student</label>
                    <select name="student_number" class="selectelement" required>
                        <?php
                        $students = $conn->query("SELECT student_number, first_name, last_name FROM student ORDER BY last_name");
                        while ($student = $students->fetch_assoc()):
                            $selected = ($grade['student_number'] == $student['student_number']) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $student['student_number']; ?>" <?php echo $selected; ?>>
                            <?php echo $student['last_name'] . ', ' . $student['first_name'] . ' (' . $student['student_number'] . ')'; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="inputgroup">
                    <label>Course</label>
                    <select name="course_code" class="selectelement" required>
                        <?php
                        $courses = $conn->query("SELECT course_code, course_title FROM course ORDER BY course_code");
                        while ($course = $courses->fetch_assoc()):
                            $selected = ($grade['course_code'] == $course['course_code']) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $course['course_code']; ?>" <?php echo $selected; ?>>
                            <?php echo $course['course_title'] . ' (' . $course['course_code'] . ')'; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="inputgroup">
                    <label>Grade</label>
                    <input type="number" name="grade" value="<?php echo $grade['grade']; ?>" step="0.01" min="1.00" max="5.00" required>
                </div>

                <div class="inputgroup">
                    <label>Semester</label>
                    <select name="semester" class="selectelement" required>
                        <?php
                        $semesters = ['1st Semester', '2nd Semester', 'Summer'];
                        foreach ($semesters as $sem):
                            $selected = ($grade['semester'] == $sem) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $sem; ?>" <?php echo $selected; ?>><?php echo $sem; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inputgroup">
                    <label>School Year</label>
                    <input type="text" name="school_year" value="<?php echo $grade['school_year']; ?>" required>
                </div>

                <input type="submit" value="Update Grade">
            </form>
        </div>
    </div>
</div>
</body>
</html>