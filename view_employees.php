<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Employees</title>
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
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 30px auto;
            background: #b2d8b2;
            box-shadow: 0 4px 12px rgba(75, 83, 32, 0.1);
        }
        th, td {
            border: 1px solid #4b5320;
            padding: 12px 16px;
            text-align: center;
        }
        th {
            background: #4b5320;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #e6ffe6;
        }
        a.action-link {
            color: #4b5320;
            text-decoration: underline;
            margin: 0 4px;
        }
        a.action-link:hover {
            color: #35501a;
        }
    </style>
</head>
<body>
    <div class="nav">
        <a href="employee.php">Home</a>
        <a href="view_employees.php">View Employees</a>
        <a href="employee.php">Register Employee</a>
    </div>
    <h2>Employee List</h2>
    <?php
    include 'db_connect.php';
    $sql = "SELECT id, username, email, phonenumber FROM tableforresults";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo '<table>';
        echo '<tr><th>ID</th><th>Username</th><th>Email</th><th>Phonenumber</th><th>Actions</th></tr>';
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row['id'] . '</td>';
            echo '<td>' . htmlspecialchars($row['username']) . '</td>';
            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
            echo '<td>' . htmlspecialchars($row['phonenumber']) . '</td>';
            echo '<td>';
            echo '<a class="action-link" href="update_employee.php?id=' . $row['id'] . '">Update</a> | ';
            echo '<a class="action-link" href="delete_employee.php?id=' . $row['id'] . '" onclick="return confirm(\'Are you sure?\')">Delete</a>';
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p style="text-align:center;">No employees found.</p>';
    }
    $conn->close();
    ?>
</body>
</html>
