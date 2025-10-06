<?php
// Run each table creation script in order so foreign keys work.
// This file assumes the database `employee` already exists.

$scripts = [
    'create_department_table.php',
    'create_designation_table.php',
    'create_state_table.php',
    'create_city_table.php',
    'create_location_table.php',
    'create_emp_table.php'
];

foreach ($scripts as $s) {
    echo "Running $s ...<br>";
    include __DIR__ . DIRECTORY_SEPARATOR . $s;
}

echo "<br>All done.\n";
?>
