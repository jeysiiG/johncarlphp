<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


if (isset($_POST['submit'])) {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $lastname = $conn->real_escape_string($_POST['lastname']);
    $firstname = $conn->real_escape_string($_POST['firstname']);
    $middlename = $conn->real_escape_string($_POST['middlename']);
    $course = $conn->real_escape_string($_POST['course']);
    $section = $conn->real_escape_string($_POST['section']);

    $first = floatval($_POST['first']);
    $second = floatval($_POST['second']);
    $third = floatval($_POST['third']);
    $fourth = floatval($_POST['fourth']);


    $first_sem = ($first + $second) / 2;
    $second_sem = ($third + $fourth) / 2;
    $final_avg = ($first_sem + $second_sem) / 2;

  
    if ($final_avg < 75) $remarks = "5.0 (Failed)";
    elseif ($final_avg < 78) $remarks = "3.0";
    elseif ($final_avg < 81) $remarks = "2.75";
    elseif ($final_avg < 84) $remarks = "2.5";
    elseif ($final_avg < 87) $remarks = "2.25";
    elseif ($final_avg < 90) $remarks = "2.0";
    elseif ($final_avg < 93) $remarks = "1.75";
    elseif ($final_avg < 96) $remarks = "1.5";
    elseif ($final_avg < 99) $remarks = "1.25";
    else $remarks = "1.0";

   
    $stmt = $conn->prepare("
        INSERT INTO students 
        (student_id, lastname, firstname, middlename, course, section,
         first_grading, second_grading, third_grading, fourth_grading,
         first_sem_avg, second_sem_avg, final_avg, remarks)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssssddddddds", 
        $student_id, $lastname, $firstname, $middlename, $course, $section,
        $first, $second, $third, $fourth, $first_sem, $second_sem, $final_avg, $remarks
    );

    if ($stmt->execute()) {
        echo "<script>alert('Student record added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}


if (isset($_GET['delete'])) {
    $del_id = $conn->real_escape_string($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id='$del_id'");
    echo "<script>alert('Record deleted successfully');window.location='index.php';</script>";
}


$result = $conn->query("SELECT * FROM students ORDER BY lastname ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Grading System</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      background-image: url('wp.jpg'); 
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 30px;
    }
    .container {
      max-width: 950px;
      width: 100%;
      background color:transparent;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 0 20px black;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: black;
    }
    form {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }
    label {
      font-weight: bold;
    }
    input[type="text"], input[type="number"] {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .submit-btn {
      grid-column: 1 / 3;
      background: #007bff;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }
    .submit-btn:hover {
      background: #0056b3;
    }
    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 25px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #007bff;
      color: white;
    }
    tr:nth-child(even) { background: #f9f9f9; }
    .delete-btn {
      background: red;
      color: white;
      padding: 5px 10px;
      border: none;
      border-radius: 3px;
      cursor: pointer;
    }
    .delete-btn:hover { background: darkred; }
    .remarks { font-weight: bold; }

    @media (max-width: 600px) {
      .container {
        width: 95%;
        padding: 15px;
      }
      form {
        grid-template-columns: 1fr;
      }
      .submit-btn {
        grid-column: 1;
      }
      table {
        font-size: 12px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2> Student Grading System</h2>

    <form method="post">
      <label>Student ID:</label>
      <input type="text" name="student_id" required>

      <label>Last Name:</label>
      <input type="text" name="lastname" required>

      <label>First Name:</label>
      <input type="text" name="firstname" required>

      <label>Middle Name:</label>
      <input type="text" name="middlename">

      <label>Course:</label>
      <input type="text" name="course" required>

      <label>Section:</label>
      <input type="text" name="section" required>

      <label>1st Grading:</label>
      <input type="number" step="0.01" name="first" required>

      <label>2nd Grading:</label>
      <input type="number" step="0.01" name="second" required>

      <label>3rd Grading:</label>
      <input type="number" step="0.01" name="third" required>

      <label>4th Grading:</label>
      <input type="number" step="0.01" name="fourth" required>

      <input type="submit" name="submit" value="Add Student" class="submit-btn">
    </form>

    <h3 style="text-align:center; margin-top:30px;">Student Records</h3>

    <table>
      <tr>
        <th>Student ID</th><th>Name</th><th>Course</th><th>Section</th>
        <th>1st</th><th>2nd</th><th>1st Sem</th>
        <th>3rd</th><th>4th</th><th>2nd Sem</th>
        <th>Final Avg</th><th>Remarks</th><th>Action</th>
      </tr>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?=htmlspecialchars($row['student_id'])?></td>
            <td><?=htmlspecialchars($row['lastname'])?>, <?=htmlspecialchars($row['firstname'])?> <?=htmlspecialchars($row['middlename'])?></td>
            <td><?=htmlspecialchars($row['course'])?></td>
            <td><?=htmlspecialchars($row['section'])?></td>
            <td><?=number_format($row['first_grading'],2)?></td>
            <td><?=number_format($row['second_grading'],2)?></td>
            <td><?=number_format($row['first_sem_avg'],2)?></td>
            <td><?=number_format($row['third_grading'],2)?></td>
            <td><?=number_format($row['fourth_grading'],2)?></td>
            <td><?=number_format($row['second_sem_avg'],2)?></td>
            <td><strong><?=number_format($row['final_avg'],2)?></strong></td>
            <td class="remarks"><?=htmlspecialchars($row['remarks'])?></td>
            <td><a href="?delete=<?=$row['id']?>" onclick="return confirm('Delete this record?')"><button class="delete-btn">Delete</button></a></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="13">No records found.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>
