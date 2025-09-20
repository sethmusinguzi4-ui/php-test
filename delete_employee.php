<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Employee</title>
    <style>
        body {
            background-color: #e6ffe6;
            font-family: Arial, sans-serif;
        }
        .nav {
            display: flex;
            justify-content: center;
            gap: 30px;
            background: #4b5320;
            padding: 16px 0;
            margin-bottom: 30px;
            border-radius: 0 0 10px 10px;
        }
        .nav a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            transition: color 0.2s;
        }
        .nav a:hover {
            color: #b2d8b2;
        }
        h2 {
            color: #4b5320;
            text-align: center;
        }
        .msg {
            text-align: center;
            color: #4b5320;
            font-weight: bold;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="nav">
        <a href="employee.php">Home</a>
        <a href="view_employees.php">View Employees</a>
        <a href="employee.php">Register Employee</a>
    </div>
    <h2>Delete Employee</h2>
    <?php
    include 'db_connect.php';
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "DELETE FROM tableforresults WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "<div class='msg'>Employee deleted successfully! <a href='view_employees.php'>Back to list</a></div>";
        } else {
            echo "<div class='msg'>Error: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='msg'>No employee selected.</div>";
    }
    $conn->close();
    ?>
</body>
</html>
