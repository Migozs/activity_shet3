<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades</title>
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
    <div class="tablecontainer">
        <div class="tableheader">
            <h2>Grades</h2>
            <a href="createGradeForm.php" class="buttonAdd">+ Add Grade</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Grade ID</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Grade</th>
                    <th>Semester</th>
                    <th>School Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include_once 'conn.php';
                $result = $conn->query("SELECT g.*, 
                                        CONCAT(s.last_name, ', ', s.first_name) AS student_name,
                                        c.course_title
                                        FROM grade g
                                        LEFT JOIN student s ON g.student_number = s.student_number
                                        LEFT JOIN course c ON g.course_code = c.course_code
                                        ORDER BY g.grade_id DESC");
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $row['grade_id']; ?></td>
                    <td><?php echo $row['student_name'] . ' (' . $row['student_number'] . ')'; ?></td>
                    <td><?php echo $row['course_title'] . ' (' . $row['course_code'] . ')'; ?></td>
                    <td><?php echo $row['grade']; ?></td>
                    <td><?php echo $row['semester']; ?></td>
                    <td><?php echo $row['school_year']; ?></td>
                    <td class="actioncell">
                        <a href="gradeForm.php?grade_id=<?php echo $row['grade_id']; ?>" class="buttonEdit">Edit</a>
                        <a href="deleteGrade.php?grade_id=<?php echo $row['grade_id']; ?>" class="buttonDelete" onclick="return confirm('Are you sure you want to delete this grade?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="7" class="norecords">No grades found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>