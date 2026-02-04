<?php
// 1. Database Configuration
$servername = "localhost";
$username   = "root"; 
$password   = "";     
$dbname     = "sss"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Line 16 (the ALTER TABLE) was removed to fix the "Multiple primary key" error.

$message = "";

// 2. Process the Form
if (isset($_POST['submit'])) {
    $n1 = (int)$_POST['num1'];
    $n2 = (int)$_POST['num2'];
    $sum = $n1 + $n2;

    // Standard INSERT into your 'add1' table
    $stmt = $conn->prepare("INSERT INTO add1 (num1, num2, result) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $n1, $n2, $sum);

    if ($stmt->execute()) {
        $message = "Success! $n1 + $n2 = $sum";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SSS Calculator</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-box { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; display: inline-block; }
        table {
            background-image: url('https://img.freepik.com/free-photo/closeup-scarlet-macaw-from-side-view-scarlet-macaw-closeup-head_488145-3540.jpg?semt=ais_hybrid&w=740&q=80');
            background-size: cover;
            background-position: center;
            border-collapse: collapse;
            width: 100%;
        }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        td { background-color: rgba(255, 255, 255, 0.8); }
        th { background-color: #444; color: white; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2>Add Numbers</h2>
        <form method="POST">
            <input type="number" name="num1" placeholder="Num 1" required> +
            <input type="number" name="num2" placeholder="Num 2" required>
            <button type="submit" name="submit">Calculate & Save</button>
        </form>
        <p style="color: green;"><b><?php echo $message; ?></b></p>
    </div>

    <h3>History from Table: add1</h3>
    <?php
    $result_set = $conn->query("SELECT * FROM add1 ORDER BY id DESC");
    if ($result_set && $result_set->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Number 1</th>
                    <th>Number 2</th>
                    <th>Result</th>
                </tr>";
        while($row = $result_set->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['num1']}</td>
                    <td>{$row['num2']}</td>
                    <td>{$row['result']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No data found.";
    }
    ?>

</body>
</html>
<?php $conn->close(); ?>