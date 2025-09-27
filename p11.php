<?php
    $conn = new mysqli("localhost", "root", "");
    if ($conn->connect_error)
    {
        die("Connection failed");
    }

    $conn->query("CREATE DATABASE IF NOT EXISTS student_db");
    $conn->select_db("student_db");

    $conn->query("CREATE TABLE IF NOT EXISTS students 
    (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        age INT NOT NULL,
        course VARCHAR(100) NOT NULL
    )");

    $msg = "";
    if (isset($_POST['add'])) 
    {
        $name = $conn->real_escape_string($_POST['name']);
        $age = intval($_POST['age']);
        $course = $conn->real_escape_string($_POST['course']);
        if ($conn->query("INSERT INTO students (name, age, course) VALUES ('$name', $age, '$course')")) 
        {
            $msg = "<span style='font-size:20px;'>&#x2705;</span> Student Added!";
        }
        else
        {
            $msg = "<span style='font-size:20px;'>&#x274C;</span> Error adding student!";
        }
    }

    if (isset($_GET['delete']))
    {
        $id = intval($_GET['delete']);
        if ($conn->query("DELETE FROM students WHERE id=$id"))
        {
            $msg = "<span style='font-size:20px;'>&#x274C;</span> Student deleted!";
        }
        else
        {
            $msg = "<span style='font-size:20px;'>&#x274C;</span> Error deleting student!";
        }
    }

    $search = "";
    if (!empty($_GET['search']))
    {
        $search = $conn->real_escape_string($_GET['search']);
        $sql = "SELECT * FROM students WHERE name LIKE '%$search%'";
    }
    else
    {
        $sql = "SELECT * FROM students";
    }
    $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Student Data Portal</title>
        <style>
            body 
            {
                background: #fff5f5;
                font-family: cursive;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
            }
            .container 
            {
                background: #c62828;
                color: white;
                width: 420px;
                padding: 28px;
                border-radius: 16px;
                box-shadow: 0 0 10px #8886;
            }
            h2 
            {
                text-align: center;
            }
            input, button 
            {
                width: 95%;
                padding: 10px;
                margin: 7px 0;
                border-radius: 6px;
                border: none;
                font-size: 16px;
                font-family: cursive;
            }
            button 
            {
                width: 99.5%;
                background: #19ffff;
                font-weight: bold;
                cursor: pointer;
            }
            .msg 
            {
                background: #fff;
                padding: 7px;
                color: #c62828;
                border-radius: 8px;
                font-weight: bold;
                margin: 10px 0;
                text-align: center;
            }
            ul 
            {
                list-style: none;
                padding: 0;
            }
            li 
            {
                background: #fff;
                color: #222;
                margin: 7px 0;
                padding: 8px 5px;
                border-radius: 7px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .delete-btn 
            {
                background: #b71c1c;
                color: #fff;
                border: none;
                border-radius: 6px;
                padding: 5px 13px;
                margin-left: 15px;
                font-size: 14px;
                cursor: pointer;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>Student Data Portal</h2>
            <?php 
                if($msg) echo "<div class='msg'>".$msg."</div>"; 
            ?>
            <form method="post">
                <input type="text" name="name" placeholder="Name" required>
                <input type="number" name="age" placeholder="Age" required min="1">
                <input type="text" name="course" placeholder="Course" required>
                <button type="submit" name="add">Add Student</button>
            </form>
            <form method="get">
                <input type="text" name="search" placeholder="Search by Name" value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>
            <ul>
                <?php
                    if ($result && $result->num_rows > 0) 
                    {
                        while($row = $result->fetch_assoc()) 
                        {
                            echo "<li><span><b>".
                                htmlspecialchars($row['name'])."</b> | Age: ".
                                htmlspecialchars($row['age'])." | Course: ".
                                htmlspecialchars($row['course'])."</span>
                                <a href='?delete=".$row['id']."' class='delete-btn' onclick='return confirm(\"Delete student?\")'>Delete</a></li>";
                        }
                    }
                    else
                    {
                        echo "<li>No students found</li>";
                    }
                ?>
            </ul>
        </div>
    </body>
</html>