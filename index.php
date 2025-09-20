<?php
// ========================================
// Database Connection Settings
// ========================================
$host   = "localhost";
$user   = "root";     // XAMPP default user
$pass   = "";         // XAMPP default password is empty
$dbname = "assignment1_db";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check if connection works
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// ========================================
// SQL Query
// ========================================
// Select all players, show top by runs
$sql = "SELECT * FROM players ORDER BY runs DESC LIMIT 20";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assignment 1 - Cricket Players</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: auto;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #2c3e50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        /* highlight big run-scorers */
        tr.highlight {
            background: #d4edda;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>🏏 Top Cricket Players</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Country</th>
            <th>Age</th>
            <th>Matches</th>
            <th>Runs</th>
            <th>Average</th>
            <th>Role</th>
            <th>Debut Date</th>
        </tr>

        <?php
        // Check if we have data
        if ($result->num_rows > 0) {
            // Loop through each player row
            while ($row = $result->fetch_assoc()) {

                // If player has 10k+ runs → highlight row
                $highlight = ($row['runs'] >= 10000) ? "class='highlight'" : "";

                echo "<tr $highlight>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['country'] . "</td>";
                echo "<td>" . $row['age'] . "</td>";
                echo "<td>" . $row['matches'] . "</td>";
                echo "<td>" . $row['runs'] . "</td>";
                echo "<td>" . $row['average'] . "</td>";
                echo "<td>" . $row['role'] . "</td>";
                echo "<td>" . $row['debut_date'] . "</td>";
                echo "</tr>";
            }
        } else {
            // If no records are found
            echo "<tr><td colspan='9'>⚠ No players found</td></tr>";
        }
        ?>
    </table>

</body>
</html>

<?php
// Close database connection
$conn->close();
?>
