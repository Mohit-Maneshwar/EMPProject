<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "employee");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ================== AUTO GENERATE LOCATION CODE ==================
$locResult = mysqli_query($conn, "SELECT locationCode FROM location1 ORDER BY locationCode DESC LIMIT 1");
if ($locResult && mysqli_num_rows($locResult) > 0) {
    $lastCode = mysqli_fetch_assoc($locResult);
    $num = (int)substr($lastCode['locationCode'], 3) + 1;
    $newlocationCode = "Loc" . str_pad($num, 3, "0", STR_PAD_LEFT);
} else {
    $newlocationCode = "Loc001";
}

// ================== DELETE LOCATION ==================
if (isset($_GET['delete'])) {
    $deleteCode = $_GET['delete'];
    // Use the correct table name (location1) to match the rest of the codebase
    mysqli_query($conn, "DELETE FROM location1 WHERE locationCode='$deleteCode'");
    echo "<script>alert('Location Deleted Successfully!'); window.location='location.php';</script>";
}

// ================== SAVE LOCATION ==================
if (isset($_POST['save'])) {
    $locationCode = trim($_POST['locationCode']);
    $locationName = trim($_POST['locationName']);
    $stateCode = trim($_POST['stateCode']);
    $cityCode = trim($_POST['cityCode']);

    if (!empty($locationName) && !empty($stateCode) && !empty($cityCode)) {
        $locationName = htmlspecialchars($locationName, ENT_QUOTES, 'UTF-8');
    // Use the correct table name `location1` (matches the rest of the project)
    $stmt = $conn->prepare("INSERT INTO location1 (locationCode, locationName, stateCode, cityCode) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $locationCode, $locationName, $stateCode, $cityCode);
        if ($stmt->execute()) {
            echo "<script>alert('Location Saved Successfully!'); window.location='location.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "<script>alert('All fields are required!');</script>";
    }
}

// ================== FETCH STATES ==================
$stateResult = mysqli_query($conn, "SELECT stateCode, stateName FROM state1 ORDER BY stateName");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Location Entry</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #eef2f7;
        }
        .container {
            width: 450px;
            margin: 30px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            padding: 25px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }
        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #555;
            font-size: 13px;
        }
        input[type=text], select {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            outline: none;
            transition: all 0.3s;
        }
        input[type=text]:focus, select:focus {
            border-color: #007BFF;
            box-shadow: 0 0 6px rgba(0,123,255,0.3);
        }
        button.save-btn {
            width: 100%;
            padding: 10px;
            background: linear-gradient(45deg, #007BFF, #0056b3);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        button.save-btn:hover {
            background: linear-gradient(45deg, #0056b3, #003d80);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 13px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #007BFF;
            color: #fff;
            font-weight: 500;
        }
        tr:nth-child(even) {
            background: #f9faff;
        }
        tr:hover {
            background: #e0f0ff;
        }
        .delete-btn {
            padding: 4px 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            transition: 0.3s;
        }
        .delete-btn:hover {
            background: #a71d2a;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
        $("#stateCode").change(function(){
            var stateCode = $(this).val();
            $.ajax({
                url: "getCities.php",
                type: "POST",
                data: {stateCode: stateCode},
                success: function(data){
                    $("#cityCode").html(data);
                }
            });
        });
    });
    </script>
</head>
<body>
<div class="container">
    <h2>Location Entry</h2>
    <form method="POST">
        <label>Location Code</label>
        <input type="text" name="locationCode" value="<?php echo $newlocationCode; ?>" readonly>

        <label>Location Name</label>
        <input type="text" name="locationName" required>

        <label>Select State</label>
        <select name="stateCode" id="stateCode" required>
            <option value="">-- Select State --</option>
            <?php while($row = mysqli_fetch_assoc($stateResult)) { ?>
                <option value="<?php echo $row['stateCode']; ?>"><?php echo $row['stateName']; ?></option>
            <?php } ?>
        </select>

        <label>Select City</label>
        <select name="cityCode" id="cityCode" required>
            <option value="">-- Select City --</option>
        </select>

        <button type="submit" name="save" class="save-btn">Save Location</button>
    </form>

    <h2 style="margin-top: 30px;">Location Records</h2>
    <table>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>State</th>
            <th>City</th>
            <th>Action</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT l.locationCode, l.locationName, s.stateName, c.cityName 
                                        FROM location1 l 
                                        JOIN state1 s ON l.stateCode = s.stateCode 
                                        JOIN city c ON l.cityCode = c.cityCode 
                                        ORDER BY l.locationCode");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['locationCode']}</td>
                    <td>{$row['locationName']}</td>
                    <td>{$row['stateName']}</td>
                    <td>{$row['cityName']}</td>
                    <td>
                        <a href='location.php?delete={$row['locationCode']}' 
                           onclick=\"return confirm('Are you sure you want to delete this location?');\">
                           <button type='button' class='delete-btn'>Delete</button>
                        </a>
                    </td>
                </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>