<?php
$conn = new mysqli("localhost", "root", "", "employee");

// Auto-generate desigCode
$result = $conn->query("SELECT desigCode FROM designation ORDER BY desigCode DESC LIMIT 1");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $lastCode = intval(substr($row['desigCode'], 5)); // Extract numeric part
    $newCode = 'desig' . str_pad($lastCode + 1, 3, '0', STR_PAD_LEFT);
} else {
    $newCode = 'desig001';
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $desigName = $_POST['desigName'];
    if (!empty($desigName)) {
        $stmt = $conn->prepare("INSERT INTO designation VALUES (?, ?)");
        $stmt->bind_param("ss", $newCode, $desigName);
        $stmt->execute();
        header("Location: designation.php"); // Refresh to show updated list
        exit;
    } else {
        echo "<p style='color:red;'>Designation Name is required.</p>";
    }
}
?>
<center>
<h2>Designation Data Entry Screen</h2>
</center>
<form method="post">
    <table border=1 align=center width=50%>
        <tr>
            <th><label>Designation Code:</label></th>
            <td><input type="text" name="desigCode" value="<?php echo $newCode; ?>" readonly></td>
        </tr>
        <tr>
            <th><label>Designation Name:</label></th>
            <td><input type="text" name="desigName" required></td>
        </tr>
        <tr>
            <th colspan=2><button type="submit">Save</button></th>
        </tr>
    </table>
</form>
<center>
<h3>List of Designations</h3>
</center>
<table border="1" align=center width=50%>
    <tr><th>Designation Code</th><th>Designation Name</th></tr>
    <?php
    $result = $conn->query("SELECT * FROM designation ORDER BY desigCode");
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['desigCode']}</td><td>{$row['desigName']}</td></tr>";
    }
    ?>
</table>
