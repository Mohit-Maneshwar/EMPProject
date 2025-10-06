<?php
$conn = new mysqli("localhost", "root", "", "employee");

// Auto-generate statCode
$result = $conn->query("SELECT cityCode FROM city ORDER BY cityCode DESC LIMIT 1");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $lastCode = intval(substr($row['cityCode'], 4)); // Extract numeric part
    $newCode = 'city' . str_pad($lastCode + 1, 3, '0', STR_PAD_LEFT);
} else {
    $newCode = 'city001';
}

// Fetch states
$states = $conn->query("SELECT stateCode, stateName FROM state1");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stateCode = $_POST['stateCode'];
    $cityCode = $_POST['cityCode'];
    $cityName = $_POST['cityName'];
    if (!empty($cityName)) {
         $stmt = $conn->prepare("INSERT INTO city (stateCode, cityCode, cityName) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $stateCode, $newCode, $cityName);
        $stmt->execute();
        header("Location: city.php"); // Refresh to show updated list
        exit;
    } else {
        echo "<p style='color:red;'>state Name is required.</p>";
    }
}
?>
<center>
<h2>City Data Entry Screen</h2>
</center>
<form method="post" action="city.php">
    <table border=1 align=center width=50%>
        <tr>
            <th><label>Select State</label></th>
            <td>
                <select name="stateCode" required>
                    <?php while ($row = $states->fetch_assoc()) {
                        echo "<option value='{$row['stateCode']}'>{$row['stateName']}</option>";
                    } ?>
                </select>
            </td>
        </tr>

        <tr>
            <th><label>City Code</label></th>
            <td><input type="text" name="cityCode" value="<?php echo $newCode; ?>" readonly></td>
        </tr>
        <tr>
            <th><label>City Name</label></th>
            <td><input type="text" name="cityName" required></td>
        </tr>
        <tr>
            <th colspan=2><button type="submit">Save</button></th>
        </tr>
    </table>
</form>
<center>
<h3>List of states</h3>
</center>
<?php
// Display all cities
$cities = $conn->query("SELECT * FROM city");
if ($cities->num_rows > 0) {
    echo "<table border=1 align=center width=50%><tr><th>State Code</th><th>City Code</th><th>City Name</th></tr>";
    while ($city = $cities->fetch_assoc()) {
        echo "<tr><td>{$city['stateCode']}</td><td>{$city['cityCode']}</td><td>{$city['cityName']}</td></tr>";
    }
    echo "</table>";
}
?>
