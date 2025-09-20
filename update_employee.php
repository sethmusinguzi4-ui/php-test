<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employee</title>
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
        form {
            background: #b2d8b2;
            border: 2px solid #4b5320;
            border-radius: 10px;
            padding: 30px 40px;
            max-width: 400px;
            margin: 40px auto;
            box-shadow: 0 4px 12px rgba(75, 83, 32, 0.1);
        }
        label {
            color: #4b5320;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px 0;
            border: 1px solid #4b5320;
            border-radius: 5px;
            background: #e6ffe6;
        }
        input[type="submit"] {
            background-color: #4b5320;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.2s;
        }
        input[type="submit"]:hover {
            background-color: #35501a;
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
    <h2>Update Employee</h2>
    <?php
    include 'db_connect.php';
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $phonenumber = $_POST['phonenumber'];
            $sql = "UPDATE tableforresults SET username=?, email=?, phonenumber=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $username, $email, $phonenumber, $id);
            if ($stmt->execute()) {
                echo "<div class='msg'>Employee updated successfully! <a href='view_employees.php'>Back to list</a></div>";
            } else {
                echo "<div class='msg'>Error: " . $stmt->error . "</div>";
            }
            $stmt->close();
        } else {
            $sql = "SELECT username, email, phonenumber FROM tableforresults WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->bind_result($username, $email, $phonenumber);
            $stmt->fetch();
            echo '<form method="post">';
            echo '<label>Username:</label><br><input type="text" name="username" value="' . htmlspecialchars($username) . '" required><br><br>';
            echo '<label>Email:</label><br><input type="email" name="email" value="' . htmlspecialchars($email) . '" required><br><br>';
            echo '<label>Phonenumber:</label><br><input type="text" name="phonenumber" value="' . htmlspecialchars($phonenumber) . '" required><br><br>';
            echo '<input type="submit" value="Update">';
            echo '</form>';
            $stmt->close();
        }
    } else {
        echo "<div class='msg'>No employee selected.</div>";
    }
    $conn->close();
    ?>
</body>
</html>
