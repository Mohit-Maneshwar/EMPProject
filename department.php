<?php
$conn = new mysqli("localhost", "root", "", "employee");

// Auto-generate deptCode
$result = $conn->query("SELECT deptCode FROM department ORDER BY deptCode DESC LIMIT 1");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $lastCode = intval(substr($row['deptCode'], 4)); // Extract numeric part
    $newCode = 'dept' . str_pad($lastCode + 1, 3, '0', STR_PAD_LEFT);
} else {
    $newCode = 'dept001';
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $deptName = $_POST['deptName'];
    if (!empty($deptName)) {
        $stmt = $conn->prepare("INSERT INTO department VALUES (?, ?)");
        $stmt->bind_param("ss", $newCode, $deptName);
        $stmt->execute();
        header("Location: department.php"); // Refresh to show updated list
        exit;
    } else {
        echo "<p style='color:red;'>Department Name is required.</p>";
    }
}
?>
<center>
<h2>Department Data Entry Screen</h2>
</center>
<form method="post">
    <table border=1 align=center width=50%>
        <tr>
            <th><label>Department Code:</label></th>
            <td><input type="text" name="deptCode" value="<?php echo $newCode; ?>" readonly></td>
        </tr>
        <tr>
            <th><label>Department Name:</label></th>
            <td><input type="text" name="deptName" required></td>
        </tr>
        <tr>
            <th colspan=2><button type="submit">Save</button></th>
        </tr>
    </table>
</form>
<center>
<h3>List of Departments</h3>
</center>
<table border="1" align=center width=50%>
    <tr><th>Department Code</th><th>Department Name</th></tr>
    <?php
    $result = $conn->query("SELECT * FROM department ORDER BY deptCode");
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['deptCode']}</td><td>{$row['deptName']}</td></tr>";
    }
    ?>
</table>
