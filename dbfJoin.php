<?php
/* 
File:dbfJoin.php
Purpose: Demonstrate JOIN operations on prjCRUD
Course: CSC235 - Project: CRUD
Author: Bryce Beeskow (Beeskowb@csp.edu)
Date Created: 11/14/2025
Revisions: 
    11/14/2025 - Initial creation
    11/15/2025   - finalize
*/

echo '<link rel="stylesheet" href="style.css">';
$dbHost = 'localhost';
$dbUser = 'root';   
$dbPass = 'mysql';     
$dbName = 'prjcrud';   

try {
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("DB Connect failed: " . $e->getMessage());
}

function showJoin($pdo, $title, $sql) {
    echo "<h2>" . htmlspecialchars($title) . "</h2>";
    echo "<pre>" . htmlspecialchars($sql) . "</pre>";

    $stmt = $pdo->query($sql);
    echo "<table><tr>";
    for ($i = 0; $i < $stmt->columnCount(); $i++) {
        $col = $stmt->getColumnMeta($i);
        echo "<th>" . htmlspecialchars($col['name']) . "</th>";
    }
    echo "</tr>";

    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        echo "<tr>";
        foreach ($row as $val) {
            // show explicit NULL as 'NULL' to make NULLs visible
            echo "<td>" . ($val === null ? '<em>NULL</em>' : htmlspecialchars($val)) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

// 1) INNER JOIN
$sql1 = "
SELECT m.name AS manufacturer, p.name AS product, d.name AS department
FROM product p
JOIN manufacturer m ON p.manufacturerID = m.manufacturerID
JOIN department d ON p.productID = d.productID
";
showJoin($pdo, "INNER JOIN (All Data - product -> manufacturer -> department)", $sql1);

// 2) LEFT OUTER JOIN
$sql2 = "
SELECT p.productID, p.name AS product, m.manufacturerID, m.name AS manufacturer
FROM product p
LEFT JOIN manufacturer m ON p.manufacturerID = m.manufacturerID
";
showJoin($pdo, "LEFT OUTER JOIN (Products with or without Manufacturer)", $sql2);

// 3) RIGHT OUTER JOIN
$sql3 = "
SELECT m.manufacturerID, m.name AS manufacturer, p.productID, p.name AS product
FROM product p
RIGHT JOIN manufacturer m ON p.manufacturerID = m.manufacturerID
";
showJoin($pdo, "RIGHT OUTER JOIN (Manufacturers with or without Products)", $sql3);
?>

<h3>Explanation of JOINs</h3>
<p><strong>INNER JOIN:</strong> Returns the rows with matching values in both tables. This is useful when you only need related data, such as products that have a manufacturer.</p>
<p><strong>LEFT OUTER JOIN:</strong> Returns all records from the left table and matching records from the right table, or NULL when there’s no match. It is useful to find items missing related data.</p>
<p><strong>RIGHT OUTER JOIN:</strong> Returns all records from the right table and matching records from the left. It is useful to find records on the right side without relationships.</p>