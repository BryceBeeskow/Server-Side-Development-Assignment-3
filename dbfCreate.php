<?php
/* 
File:dbfCreate.php
Purpose: Create and populate a sample database for CRUD project.
Course: CSC235 - Project: CRUD
Author: Bryce Beeskow (Beeskowb@csp.edu)
Date Created: 11/13/2025
Revisions: 
    11/13/2025 - Initial creation
    11/14/2025 - update info
    11/15/2025   - finalize
*/
echo '<link rel="stylesheet" href="style.css">';

$dbHost = 'localhost';
$dbUser = 'root';        
$dbPass = 'mysql';    
$dbName = 'prjcrud';

//createPdo - connect to server

function createPdo($host, $user, $pass, $dbName = null) {
    $dsn = "mysql:host={$host}" . ($dbName ? ";dbname={$dbName}" : "") . ";charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

//createDatabase - drop if exists, create, create tables
function createDatabase($pdoServer, $dbName) {
    // Drop and re-create database
    $pdoServer->exec("DROP DATABASE IF EXISTS `$dbName`");
    $pdoServer->exec("CREATE DATABASE `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

    // Connect to the new DB
    $pdo = createPdo($GLOBALS['dbHost'], $GLOBALS['dbUser'], $GLOBALS['dbPass'], $dbName);

    // Create tables:
    // manufacturer 
    $pdo->exec("
        CREATE TABLE manufacturer (
            manufacturerID INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            country VARCHAR(100) DEFAULT NULL
        ) ENGINE=InnoDB;
    ");

    // product
    $pdo->exec("
        CREATE TABLE product (
            productID INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) DEFAULT 0.00,
            manufacturerID INT DEFAULT NULL,
            FOREIGN KEY (manufacturerID) REFERENCES manufacturer(manufacturerID) ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB;
    ");

    // department
    $pdo->exec("
        CREATE TABLE department (
            departmentID INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            productID INT DEFAULT NULL,
            FOREIGN KEY (productID) REFERENCES product(productID) ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB;
    ");

    return $pdo;
}

//populateTables 
function populateTable($pdo) {
    // manufacturers
    $pdo->exec("
        INSERT INTO manufacturer (name, country) VALUES
          ('TechCorp','USA'),
          ('GadgetWorks','Germany'),
          ('NullMaker', NULL)
    ");

    // products 
    $pdo->exec("
        INSERT INTO product (name, price, manufacturerID) VALUES
          ('Laptop', 899.99, 1),
          ('Tablet', 499.50, 2),
          ('MysteryProduct', 0.00, NULL)
    ");

    // departments
    $pdo->exec("
        INSERT INTO department (name, productID) VALUES
          ('Electronics', 1),
          ('Computers', 2),
          ('Clearance', NULL)
    ");
}

// displayTable
function displayTable($pdo, $table) {
    echo "<h3>Data from {$table}</h3>";
    $stmt = $pdo->query("SELECT * FROM {$table}");
    echo "<table><tr>";
    for ($i = 0; $i < $stmt->columnCount(); $i++) {
        $meta = $stmt->getColumnMeta($i);
        echo "<th>" . htmlspecialchars($meta['name']) . "</th>";
    }
    echo "</tr>";
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        echo "<tr>";
        foreach ($row as $cell) {
            echo "<td>" . htmlspecialchars($cell) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

//main
echo "<h1>CSC235 - CRUD Project: Create Database</h1>";

// connect to server (no db)
$pdoServer = createPdo($dbHost, $dbUser, $dbPass);

// create db & tables
$pdo = createDatabase($pdoServer, $dbName);
echo "<p>Database <strong>{$dbName}</strong> created and tables added.</p>";

// populate
populateTable($pdo);
echo "<p>Sample data inserted.</p>";

// display contents of each table
displayTable($pdo, 'manufacturer');
displayTable($pdo, 'product');
displayTable($pdo, 'department');

?>