<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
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
            <h2>Courses</h2>
            <a href="createCourseForm.php" class="buttonAdd">+ Add Course</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Units</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include_once 'conn.php';
                $result = $conn->query("SELECT * FROM course ORDER BY course_code");
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $row['course_code']; ?></td>
                    <td><?php echo $row['course_title']; ?></td>
                    <td><?php echo $row['units']; ?></td>
                    <td class="actioncell">
                        <a href="courseForm.php?course_code=<?php echo $row['course_code']; ?>" class="buttonEdit">Edit</a>
                        <a href="deleteCourse.php?course_code=<?php echo $row['course_code']; ?>" class="buttonDelete" onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="4" class="norecords">No courses found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>