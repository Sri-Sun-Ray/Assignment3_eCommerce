<?php
// This setup file should create the OnlineShop.db file and populate it with tables and sample data.

$dbFile = './database/OnlineShop.db';

// Ensure the directory exists
if (!is_dir('./database')) {
    mkdir('./database');
}

// Connect to SQLite
try {
    $dbh = new PDO("sqlite:$dbFile");
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbh->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
    // Enable foreign keys
    $dbh->exec('PRAGMA foreign_keys = ON');

    echo "Connected to database successfully.<br>";

    // Drop tables if they exist (for a fresh start)
    $dbh->exec("DROP TABLE IF EXISTS OrderProducts");
    $dbh->exec("DROP TABLE IF EXISTS Products");
    $dbh->exec("DROP TABLE IF EXISTS Orders");
    $dbh->exec("DROP TABLE IF EXISTS Customers");
    $dbh->exec("DROP TABLE IF EXISTS Brands");

    echo "Existing tables dropped.<br>";

    // Create Brands Table
    $dbh->exec("CREATE TABLE Brands (
        BrandID INTEGER PRIMARY KEY AUTOINCREMENT,
        BrandName TEXT NOT NULL
    )");
    echo "Brands table created.<br>";

    // Create Customers Table
    $dbh->exec("CREATE TABLE Customers (
        CustomerID INTEGER PRIMARY KEY AUTOINCREMENT,
        UserName TEXT UNIQUE NOT NULL,
        FirstName TEXT NOT NULL,
        LastName TEXT NOT NULL,
        Address TEXT NOT NULL,
        City TEXT NOT NULL
    )");
    echo "Customers table created.<br>";

    // Create Products Table
    $dbh->exec("CREATE TABLE Products (
        ProductID INTEGER PRIMARY KEY AUTOINCREMENT,
        Description TEXT NOT NULL,
        Price REAL NOT NULL,
        BrandID INTEGER NOT NULL,
        FOREIGN KEY (BrandID) REFERENCES Brands(BrandID)
    )");
    echo "Products table created.<br>";

    // Create Orders Table
    $dbh->exec("CREATE TABLE Orders (
        OrderID INTEGER PRIMARY KEY AUTOINCREMENT,
        CustomerID INTEGER NOT NULL,
        TimeStamp INTEGER NOT NULL,
        FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
    )");
    echo "Orders table created.<br>";

    // Create OrderProducts Table
    $dbh->exec("CREATE TABLE OrderProducts (
        OrderID INTEGER NOT NULL,
        ProductID INTEGER NOT NULL,
        Quantity INTEGER NOT NULL DEFAULT 1,
        PRIMARY KEY (OrderID, ProductID),
        FOREIGN KEY (OrderID) REFERENCES Orders(OrderID),
        FOREIGN KEY (ProductID) REFERENCES Products(ProductID)
    )");
    echo "OrderProducts table created.<br>";

    // ---- Insert Sample Data ----

    // Brands
    $dbh->exec("INSERT INTO Brands (BrandName) VALUES ('Apple')");
    $dbh->exec("INSERT INTO Brands (BrandName) VALUES ('Samsung')");
    $dbh->exec("INSERT INTO Brands (BrandName) VALUES ('Sony')");
    $dbh->exec("INSERT INTO Brands (BrandName) VALUES ('Dell')");
    
    echo "Sample Brands inserted.<br>";

    // Customers
    $dbh->exec("INSERT INTO Customers (UserName, FirstName, LastName, Address, City) VALUES ('jdoe', 'John', 'Doe', '123 Main St', 'New York')");
    $dbh->exec("INSERT INTO Customers (UserName, FirstName, LastName, Address, City) VALUES ('asmith', 'Alice', 'Smith', '456 Oak Ave', 'Los Angeles')");
    
    echo "Sample Customers inserted.<br>";

    // Products
    // Assuming BrandIDs 1-4 correspond to the inserts above
    $dbh->exec("INSERT INTO Products (Description, Price, BrandID) VALUES ('iPhone 13', 999.99, 1)");
    $dbh->exec("INSERT INTO Products (Description, Price, BrandID) VALUES ('MacBook Pro', 1999.99, 1)");
    $dbh->exec("INSERT INTO Products (Description, Price, BrandID) VALUES ('Galaxy S21', 899.99, 2)");
    $dbh->exec("INSERT INTO Products (Description, Price, BrandID) VALUES ('PlayStation 5', 499.99, 3)");
    $dbh->exec("INSERT INTO Products (Description, Price, BrandID) VALUES ('XPS 13', 1299.99, 4)");
    
    echo "Sample Products inserted.<br>";

    // Orders
    // Order for Customer 1
    $dbh->exec("INSERT INTO Orders (CustomerID, TimeStamp) VALUES (1, " . time() . ")");
    $lastOrderID = $dbh->lastInsertId();
    
    // OrderProducts for Order 1
    $dbh->exec("INSERT INTO OrderProducts (OrderID, ProductID, Quantity) VALUES ($lastOrderID, 1, 1)");
    $dbh->exec("INSERT INTO OrderProducts (OrderID, ProductID, Quantity) VALUES ($lastOrderID, 4, 1)");
    
    echo "Sample Orders inserted.<br>";

    echo "<h1>Database Setup Complete!</h1>";
    echo "<a href='Homepage.php'>Go to Homepage</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
