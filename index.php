<?php
require 'connect.php';

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Student Management System</h1>

    <div class="card">

        <h2>
            <?php echo $editStudent ? "Edit Student" : "Add Student"; ?>
        </h2>

        <form method="POST" action="index.php">

            <?php if ($editStudent) { ?>

                <input type="hidden" name="id"
                value="<?php echo htmlspecialchars($editStudent['id']); ?>">

            <?php } ?>

            <label>Full Name:</label>

            <input type="text" name="full_name"
            value="<?php echo htmlspecialchars($editStudent['full_name'] ?? ''); ?>"
            required>

            <label>Email:</label>

            <input type="email" name="email"
            value="<?php echo htmlspecialchars($editStudent['email'] ?? ''); ?>"
            required>

            <label>Course:</label>

            <select name="course" required>

                <option value="">Select Course</option>

                <?php foreach (['BCA', 'BBS', 'BIT'] as $c) { ?>

                    <option value="<?php echo $c; ?>"
                    <?php if (($editStudent['course'] ?? '') == $c)
                    echo 'selected'; ?>>

                        <?php echo $c; ?>

                    </option>

                <?php } ?>

            </select>

            <label>Study Year:</label>

            <select name="study_year" required>

                <option value="">Select Year</option>

                <?php foreach ([1, 2, 3, 4] as $y) { ?>

                    <option value="<?php echo $y; ?>"
                    <?php if (($editStudent['study_year'] ?? '') == $y)
                    echo 'selected'; ?>>

                        <?php echo $y; ?>

                    </option>

                <?php } ?>

            </select>

            <?php if ($editStudent) { ?>

                <button type="submit" name="update">
                    Update Student
                </button>

                <a href="index.php">Cancel</a>

            <?php } else { ?>

                <button type="submit" name="add">
                    Add Student
                </button>

            <?php } ?>

        </form>

    </div>

    <div class="card">

        <h2>Student Records</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Year</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($students as $student) { ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($student['id']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($student['full_name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($student['email']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($student['course']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($student['study_year']); ?>
                </td>

                <td>

                    <a href="index.php?edit=<?php echo (int)$student['id']; ?>">
                        Edit
                    </a>

                    |

                    <a href="index.php?delete=<?php echo (int)$student['id']; ?>"
                    onclick="return confirm('Are you sure?')">
                        Delete
                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
