<?php
$conn = new mysqli("localhost", "root", "", "employee");

// Auto-generate statCode
$result = $conn->query("SELECT stateCode FROM state1 ORDER BY stateCode DESC LIMIT 1");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $lastCode = intval(substr($row['stateCode'], 5)); // Extract numeric part
    $newCode = 'state' . str_pad($lastCode + 1, 3, '0', STR_PAD_LEFT);
} else {
    $newCode = 'state001';
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stateName = $_POST['stateName'];
    if (!empty($stateName)) {
        $stmt = $conn->prepare("INSERT INTO state1 VALUES (?, ?)");
        $stmt->bind_param("ss", $newCode, $stateName);
        $stmt->execute();
        header("Location: state.php"); // Refresh to show updated list
        exit;
    } else {
        echo "<p style='color:red;'>state Name is required.</p>";
    }
}
?>
<center>
<h2>State Data Entry Screen</h2>
</center>
<form method="post">
    <table border=1 align=center width=50%>
        <tr>
            <th><label>State Code:</label></th>
            <td><input type="text" name="stateCode" value="<?php echo $newCode; ?>" readonly></td>
        </tr>
        <tr>
            <th><label>State Name:</label></th>
            <td><input type="text" name="stateName" required></td>
        </tr>
        <tr>
            <th colspan=2><button type="submit">Save</button></th>
        </tr>
    </table>
</form>
<center>
<h3>List of states</h3>
</center>
<table border="1" align=center width=50%>
    <tr><th>State Code</th><th>State Name</th></tr>
    <?php
    $result = $conn->query("SELECT * FROM state1 ORDER BY stateCode");
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['stateCode']}</td><td>{$row['stateName']}</td></tr>";
    }
    ?>
</table>
