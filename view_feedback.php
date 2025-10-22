<?php
session_start();
if ($_SESSION['role'] != 'faculty') {
    header("Location: login.php");
    exit();
}
include("db_connect.php");

$sql = "SELECT AVG(teaching) AS avg_teach, AVG(infrastructure) AS avg_infra FROM feedback";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Results</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 80%; margin: auto; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2 align="center">Feedback Summary</h2>
    <p align="center">
        <b>Average Teaching Rating:</b> <?php echo round($row['avg_teach'], 2); ?>/5<br>
        <b>Average Infrastructure Rating:</b> <?php echo round($row['avg_infra'], 2); ?>/5
    </p>

    <h3 align="center">All Feedback Entries</h3>
    <table>
        <tr>
            <th>Name</th><th>Email</th><th>Teaching</th><th>Infrastructure</th><th>Comments</th>
        </tr>
        <?php
        $sql2 = "SELECT * FROM feedback";
        $result2 = $conn->query($sql2);
        while($r = $result2->fetch_assoc()) {
            echo "<tr>
                    <td>{$r['name']}</td>
                    <td>{$r['email']}</td>
                    <td>{$r['teaching']}</td>
                    <td>{$r['infrastructure']}</td>
                    <td>{$r['comments']}</td>
                  </tr>";
        }
        ?>
    </table>
    <p align="center"><a href='login.php'>Logout</a></p>
</body>
</html>
