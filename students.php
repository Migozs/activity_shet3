<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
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
            <h2>Students</h2>
            <a href="createStudentForm.php" class="buttonAdd">+ Add Student</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Student Number</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Birthday</th>
                    <th>Program</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include_once 'conn.php';
                $result = $conn->query("SELECT s.*, p.program_name FROM student s
                                        LEFT JOIN program p ON s.program_code = p.program_code 
                                        ORDER BY s.last_name, s.first_name");
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $row['student_number']; ?></td>
                    <td><?php
                        $middleName = !empty($row['middle_name']) ? ' ' . $row['middle_name'] : '';
                        echo $row['last_name'] . ', ' . $row['first_name'] . $middleName;
                    ?></td>
                    <td><?php echo $row['gender']; ?></td>
                    <td><?php echo $row['birthday']; ?></td>
                    <td><?php echo $row['program_name']; ?></td>
                    <td class="actioncell">
                        <a href="studentForm.php?student_number=<?php echo $row['student_number']; ?>" class="buttonEdit">Edit</a>
                        <a href="deleteStudent.php?student_number=<?php echo $row['student_number']; ?>" class="buttonDelete" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="6" class="norecords">No students found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>