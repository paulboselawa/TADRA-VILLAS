<?php
// filepath: /Applications/MAMP/htdocs/tadra-website/execute_schema.php
try {
    $dbPath = __DIR__ . '/schema.db';
    $schemaPath = __DIR__ . '/schema.sql';
    
    echo "<h2>Executing schema.sql to create database tables</h2>";
    
    // Check if schema.sql exists
    if (!file_exists($schemaPath)) {
        echo "<p style='color: red;'>❌ schema.sql file not found!</p>";
        echo "<p>Please make sure schema.sql exists in your project directory.</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✓ Found schema.sql file</p>";
    
    // Connect to database
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read schema.sql file
    $schemaSql = file_get_contents($schemaPath);
    echo "<p style='color: green;'>✓ Read schema.sql content</p>";
    
    // Show what's in the schema file
    echo "<h3>Schema Content:</h3>";
    echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
    echo htmlspecialchars($schemaSql);
    echo "</pre>";
    
    // Split into individual statements
    $statements = array_filter(array_map('trim', explode(';', $schemaSql)));
    
    echo "<h3>Executing SQL Statements:</h3>";
    
    foreach ($statements as $index => $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue; // Skip empty statements and comments
        }
        
        try {
            $pdo->exec($statement);
            echo "<p style='color: green;'>✓ Statement " . ($index + 1) . " executed successfully</p>";
            echo "<details><summary>View SQL</summary><pre>" . htmlspecialchars($statement) . "</pre></details>";
        } catch (PDOException $e) {
            echo "<p style='color: orange;'>⚠ Statement " . ($index + 1) . " - " . $e->getMessage() . "</p>";
            echo "<details><summary>View SQL</summary><pre>" . htmlspecialchars($statement) . "</pre></details>";
        }
    }
    
    // Check what tables were created
    echo "<h3>Tables in Database:</h3>";
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "<p style='color: orange;'>⚠ No tables found</p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li><strong>$table</strong>";
            
            // Show table structure
            try {
                $stmt = $pdo->query("PRAGMA table_info($table)");
                $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo " (" . count($columns) . " columns)";
                
                // Count records
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
                $count = $stmt->fetch()['count'];
                echo " - $count records";
                
            } catch (Exception $e) {
                echo " - Error reading table info";
            }
            echo "</li>";
        }
        echo "</ul>";
    }
    
    // Test reservations table specifically
    if (in_array('reservations', $tables)) {
        echo "<h3>Testing Reservations Table:</h3>";
        
        try {
            // Show table structure
            $stmt = $pdo->query("PRAGMA table_info(reservations)");
            $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
            echo "<tr><th>Column</th><th>Type</th><th>Not Null</th><th>Default</th></tr>";
            foreach ($columns as $column) {
                echo "<tr>";
                echo "<td><strong>{$column['name']}</strong></td>";
                echo "<td>{$column['type']}</td>";
                echo "<td>" . ($column['notnull'] ? 'YES' : 'NO') . "</td>";
                echo "<td>" . ($column['dflt_value'] ?: 'NULL') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Test insert
            $testSQL = "INSERT INTO reservations (
                booking_reference, guest_name, email, phone, check_in, check_out, 
                room_type, num_adults, total_price, status
            ) VALUES (
                'TEST_SCHEMA', 'Test User', 'test@schema.com', '1234567890', 
                '2024-01-01', '2024-01-02', 'standard', 2, 150.00, 'pending_payment'
            )";
            
            $pdo->exec($testSQL);
            echo "<p style='color: green;'>✓ Test reservation insert successful</p>";
            
            // Clean up
            $pdo->exec("DELETE FROM reservations WHERE booking_reference = 'TEST_SCHEMA'");
            echo "<p style='color: green;'>✓ Test data cleaned up</p>";
            
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Reservations table test failed: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Reservations table was not created!</p>";
    }
    
    echo "<h3 style='color: green;'>✅ Schema execution completed!</h3>";
    echo "<p><a href='reservations.php'>← Go to Reservations</a> | <a href='test_database.php'>Test Database →</a></p>";
    
} catch (PDOException $e) {
    echo "<h3 style='color: red;'>❌ Database error: " . $e->getMessage() . "</h3>";
} catch (Exception $e) {
    echo "<h3 style='color: red;'>❌ Error: " . $e->getMessage() . "</h3>";
}
?>