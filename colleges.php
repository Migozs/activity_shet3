<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colleges</title>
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
            <h2>Colleges</h2>
            <a href="createCollegeForm.php" class="buttonAdd">+ Add College</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>College Code</th>
                    <th>College Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include_once 'conn.php';
                $result = $conn->query("SELECT * FROM college ORDER BY college_code");
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $row['college_code']; ?></td>
                    <td><?php echo $row['college_name']; ?></td>
                    <td class="actioncell">
                        <a href="collegeForm.php?college_code=<?php echo $row['college_code']; ?>" class="buttonEdit">Edit</a>
                        <a href="deleteCollege.php?college_code=<?php echo $row['college_code']; ?>" class="buttonDelete" onclick="return confirm('Are you sure you want to delete this college?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="3" class="norecords">No colleges found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>