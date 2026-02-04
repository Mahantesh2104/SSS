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

$message = "";

// 2. Process the Prime Check Form
if (isset($_POST['submit_prime'])) {
    $n = (int)$_POST['num'];
    
    // Logic to check if the number is Prime
    $isPrime = true;
    if ($n < 2) {
        $isPrime = false;
    } else {
        for ($i = 2; $i <= sqrt($n); $i++) {
            if ($n % $i == 0) {
                $isPrime = false;
                break;
            }
        }
    }
    
    $status = $isPrime ? "Prime" : "Not Prime";

    // Standard INSERT into your 'prime' table
    $stmt = $conn->prepare("INSERT INTO prime (num, result) VALUES (?, ?)");
    $stmt->bind_param("is", $n, $status); // "is" means integer and string

    if ($stmt->execute()) {
        $message = "Success! $n is $status";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prime Checker</title>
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
        th { background-color: #0056b3; color: white; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2>Prime Checker</h2>
        <form method="POST">
            <input type="number" name="num" placeholder="Enter a number" required>
            <button type="submit" name="submit_prime">Check & Save</button>
        </form>
        <p style="color: blue;"><b><?php echo $message; ?></b></p>
    </div>

    <h3>History from Table: prime</h3>
    <?php
    $result_set = $conn->query("SELECT * FROM prime ORDER BY id DESC");
    if ($result_set && $result_set->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Number</th>
                    <th>Result Status</th>
                </tr>";
        while($row = $result_set->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['num']}</td>
                    <td>{$row['result']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No data found in prime table.";
    }
    ?>

</body>
</html>
<?php $conn->close(); ?>