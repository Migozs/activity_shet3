<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programs</title>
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
            <h2>Programs</h2>
            <a href="createProgramForm.php" class="buttonAdd">+ Add Program</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Program Code</th>
                    <th>Program Name</th>
                    <th>College</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include_once 'conn.php';
                $result = $conn->query("SELECT p.*, c.college_name FROM program p
                                        LEFT JOIN college c ON p.college_code = c.college_code 
                                        ORDER BY p.program_code");
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $row['program_code']; ?></td>
                    <td><?php echo $row['program_name']; ?></td>
                    <td><?php echo $row['college_name']; ?></td>
                    <td class="actioncell">
                        <a href="programForm.php?program_code=<?php echo $row['program_code']; ?>" class="buttonEdit">Edit</a>
                        <a href="deleteProgram.php?program_code=<?php echo $row['program_code']; ?>" class="buttonDelete" onclick="return confirm('Are you sure you want to delete this program?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="4" class="norecords">No programs found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>