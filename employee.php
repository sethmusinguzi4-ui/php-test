<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
    <title>Employees</title>
    <style>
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
        body {
            background-color: #e6ffe6; /* light green */
            font-family: Arial, sans-serif;
        }
        h2 {
            color: #4b5320; /* army green */
        }
        form {
            background: #b2d8b2; /* lighter green */
            border: 2px solid #4b5320; /* army green */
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
        input[type="email"],
        input[type="password"] {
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
    </style>
</head>
<body>
</head>
<body>
    <div class="nav">
        <a href="employee.php">Home</a>
        <a href="view_employees.php">View Employees</a>
        <a href="employee.php">Register Employee</a>
    </div>
    <h2>Employee Registration Form</h2>
    <form action="insert_employee.php" method="post">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        <label for="phonenumber">Phonenumber:</label><br>
        <input type="text" id="phonenumber" name="phonenumber" required><br><br>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $phonenumber = $_POST['phonenumber'];
        $password = $_POST['password'];

        // TODO: Add your database connection and insertion code here
        // Example:
        // $conn = new mysqli('localhost', 'root', '', 'your_database');
        // if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
        // $sql = "INSERT INTO employees (username, email, phonenumber, password) VALUES (?, ?, ?, ?)";
        // $stmt = $conn->prepare($sql);
        // $stmt->bind_param("ssss", $username, $email, $phonenumber, $password);
        // $stmt->execute();
        // echo "Employee registered successfully!";
        // $stmt->close();
        // $conn->close();
    }
    ?>
</body>
</html>