<?php
$conn = new mysqli("localhost", "root", "", "test");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the table exists BEFORE we try to use it
$conn->query("CREATE TABLE IF NOT EXISTS prime_results (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    input_number INT(11) NOT NULL,
    is_prime VARCHAR(10) NOT NULL,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$message = "";

if (isset($_POST['submit'])) {
    $num = (int)$_POST['num'];
    
    // Prime logic
    function checkPrime($n) {
        if ($n <= 1) return false;
        if ($n == 2) return true;
        if ($n % 2 == 0) return false;
        for ($i = 3; $i <= sqrt($n); $i += 2) {
            if ($n % $i == 0) return false;
        }
        return true;
    }

    $resultStatus = checkPrime($num) ? "Yes" : "No";

    // Saving to DB
    $stmt = $conn->prepare("INSERT INTO prime_results (input_number, is_prime) VALUES (?, ?)");
    $stmt->bind_param("is", $num, $resultStatus);

    if ($stmt->execute()) {
        $message = "Success: $num saved as " . ($resultStatus == "Yes" ? "Prime" : "Not Prime");
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prime Logger</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 50%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <form method="POST">
        <input type="number" name="num" placeholder="Enter a number" required>
        <button type="submit" name="submit">Check & Save</button>
    </form>
    
    <p><strong><?php echo $message; ?></strong></p>

    <?php
    $res = $conn->query("SELECT * FROM prime_results ORDER BY id DESC");
    if ($res->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Num</th><th>Prime?</th></tr>";
        while($row = $res->fetch_assoc()) {
            echo "<tr><td>{$row['id']}</td><td>{$row['input_number']}</td><td>{$row['is_prime']}</td></tr>";
        }
        echo "</table>";
    }
    ?>
</body>
</html>