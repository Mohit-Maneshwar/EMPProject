<?php
// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "employee");

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Check if statecode is received via POST
if (isset($_POST['stateCode']) && !empty($_POST['stateCode'])) {
  $statecode = $_POST['stateCode'];

  // Fetch cities that match the selected state
  $query = "SELECT cityCode, cityName FROM city WHERE stateCode = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("s", $statecode);
  $stmt->execute();
  $result = $stmt->get_result();

  // Output city options
  echo '<option value="">Select City</option>';
  while ($row = $result->fetch_assoc()) {
    echo '<option value="' . $row['cityCode'] . '">' . $row['cityName'] . '</option>';
  }

  $stmt->close();
} else {
  echo '<option value="">No state selected</option>';
}

$conn->close();
?>