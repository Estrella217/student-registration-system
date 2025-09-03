<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f8ff; color: #333; }
        .container { width: 400px; margin: 50px auto; background: #fff; padding: 20px;
                     border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #0056b3; }
        label { font-weight: bold; }
        input { width: 100%; padding: 8px; margin: 8px 0; border: 1px solid #ccc;
                border-radius: 5px; }
        button { width: 100%; padding: 10px; background: #0056b3; color: #fff;
                 border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #004494; }
        a { display: block; text-align: center; margin-top: 10px; color: #0056b3; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register Student</h2>
        <form action="process.php" method="POST">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Department:</label>
            <input type="text" name="department" required>

            <label>Matric Number:</label>
            <input type="text" name="matric_number" required>

            <button type="submit">Register</button>
        </form>
        <a href="view.php">View Registered Students</a>
    </div>
</body>
</html>