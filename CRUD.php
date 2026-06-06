<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('session.php');
include('config.php');

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$message = "";
$selected_username = "";
$selected_fname = "";
$selected_mname = "";
$selected_lname = "";
$selected_password = "";

if (isset($_GET['select'])) {
    $selected_username = mysqli_real_escape_string($db, $_GET['select']);
    $sql_select = "SELECT * FROM tbl_students WHERE username='$selected_username'";
    $res_select = mysqli_query($db, $sql_select);

    if ($res_select && mysqli_num_rows($res_select) == 1) {
        $row_select = mysqli_fetch_assoc($res_select);
        $selected_username = $row_select['username'] ?? '';
        $selected_fname = $row_select['fname'] ?? '';
        $selected_mname = $row_select['mname'] ?? '';
        $selected_lname = $row_select['lname'] ?? '';
        $selected_password = $row_select['password'] ?? '';
    }
}

if (isset($_POST['create'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $fname = mysqli_real_escape_string($db, $_POST['fname']);
    $mname = mysqli_real_escape_string($db, $_POST['mname']);
    $lname = mysqli_real_escape_string($db, $_POST['lname']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    $sql = "INSERT INTO tbl_students (username, fname, mname, lname, password)
            VALUES ('$username', '$fname', '$mname', '$lname', '$password')";

    if (mysqli_query($db, $sql)) {
        $message = "Record created successfully.";
        $selected_username = $username;
        $selected_fname = $fname;
        $selected_mname = $mname;
        $selected_lname = $lname;
        $selected_password = $password;
    } else {
        $message = "Create failed: " . mysqli_error($db);
    }
}

if (isset($_POST['update'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $fname = mysqli_real_escape_string($db, $_POST['fname']);
    $mname = mysqli_real_escape_string($db, $_POST['mname']);
    $lname = mysqli_real_escape_string($db, $_POST['lname']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    $sql = "UPDATE tbl_students
            SET fname='$fname', mname='$mname', lname='$lname', password='$password'
            WHERE username='$username'";

    if (mysqli_query($db, $sql)) {
        $message = "Record updated successfully.";
        $selected_username = $username;
        $selected_fname = $fname;
        $selected_mname = $mname;
        $selected_lname = $lname;
        $selected_password = $password;
    } else {
        $message = "Update failed: " . mysqli_error($db);
    }
}

if (isset($_POST['delete'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);

    $sql = "DELETE FROM tbl_students WHERE username='$username'";

    if (mysqli_query($db, $sql)) {
        $message = "Record deleted successfully.";
        $selected_username = "";
        $selected_fname = "";
        $selected_mname = "";
        $selected_lname = "";
        $selected_password = "";
    } else {
        $message = "Delete failed: " . mysqli_error($db);
    }
}

$result = mysqli_query($db, "SELECT * FROM tbl_students");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome Page</title>
    <link rel="stylesheet" href="welcome.css">
</head>
<body>
    <div class="container">
        <h1>Welcome</h1>
        <h2><?php echo e($login_session); ?></h2>
        <p>You have successfully logged in.</p>

        <div class="logout-wrap">
            <a href="logout.php">Logout</a>
        </div>

        <hr>

        <h2>Simple CRUD</h2>

        <?php if (!empty($message)): ?>
            <p class="message"><?php echo e($message); ?></p>
        <?php endif; ?>

        <div class="form-box">
            <form method="post">
                <div class="form-group">
                    <label for="username"><strong>Username</strong></label>
                    <input type="text" id="username" name="username" value="<?php echo e($selected_username); ?>" required>
                </div>

                <div class="form-group">
                    <label for="fname"><strong>First Name</strong></label>
                    <input type="text" id="fname" name="fname" value="<?php echo e($selected_fname); ?>" required>
                </div>

                <div class="form-group">
                    <label for="mname"><strong>Middle Name</strong></label>
                    <input type="text" id="mname" name="mname" value="<?php echo e($selected_mname); ?>" required>
                </div>

                <div class="form-group">
                    <label for="lname"><strong>Last Name</strong></label>
                    <input type="text" id="lname" name="lname" value="<?php echo e($selected_lname); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password"><strong>Password</strong></label>
                    <input type="text" id="password" name="password" value="<?php echo e($selected_password); ?>" required>
                </div>

                <button type="submit" name="create" class="btn-submit">Create</button>
                <button type="submit" name="update" class="btn-submit btn-update">Update</button>
                <button type="submit" name="delete" class="btn-submit btn-delete">Delete</button>
            </form>
        </div>

        <h2>Student Records</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th style="font-size: 12px;">Select</th>
                    <th style="font-size: 12px;">Username</th>
                    <th style="font-size: 12px;">First Name</th>
                    <th style="font-size: 12px;">Middle Name</th>
                    <th style="font-size: 12px;">Last Name</th>
                    <th style="font-size: 12px;">Password</th>
                </tr>

                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <a href="welcome.php?select=<?php echo urlencode($row['username']); ?>" style="font-size: 12px;">Select</a>
                            </td>
                            <td style="font-size: 12px;"><?php echo e($row['username']); ?></td>
                            <td style="font-size: 12px;"><?php echo e($row['fname']); ?></td>
                            <td style="font-size: 12px;"><?php echo e($row['mname']); ?></td>
                            <td style="font-size: 12px;"><?php echo e($row['lname']); ?></td>
                            <td style="font-size: 12px;"><?php echo e($row['password']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No records found.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</body>
</html>
