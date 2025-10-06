<?php
// ================== DATABASE CONNECTION ==================
$conn = mysqli_connect("localhost", "root", "", "employee");
if (!$conn)
  die("Connection failed: " . mysqli_connect_error());

// ================== FUNCTION: AUTO GENERATE CODE ==================
function generateCode($conn, $table, $column, $prefix)
{
  $result = mysqli_query($conn, "SELECT $column FROM $table ORDER BY $column DESC LIMIT 1");
  if ($result && mysqli_num_rows($result) > 0) {
    $lastCode = mysqli_fetch_assoc($result)[$column];
    $number = (int) substr($lastCode, strlen($prefix)) + 1;
    return $prefix . str_pad($number, 3, "0", STR_PAD_LEFT);
  }
  return $prefix . "001";
}

// Auto-generate employee & location codes
$newempNo = generateCode($conn, "emp", "empNo", "EMP");
$newlocationCode = generateCode($conn, "location1", "locationCode", "Loc");

// ================== DELETE EMPLOYEE ==================
if (isset($_GET['delete'])) {
  $empNo = $_GET['delete'];
  if (mysqli_query($conn, "DELETE FROM emp WHERE empNo='$empNo'")) {
    echo "<script>alert('Employee deleted successfully!'); window.location='employee.php';</script>";
  } else {
    echo "<script>alert('Error deleting record!');</script>";
  }
}

// ================== UPDATE EMPLOYEE ==================
if (isset($_POST['update'])) {
  // Update existing employee
  $empNo = $_POST['empNo'];
  $empName = $_POST['empName'];
  $deptCode = $_POST['deptCode'];
  $desigCode = $_POST['desigCode'];
  $stateCode = $_POST['stateCode'];
  $cityCode = $_POST['cityCode'];
  $locationCode = $_POST['locationCode'];
  $address = $_POST['address'];
  $mobile = $_POST['mobileNo'];
  $emailID = $_POST['emailID'];
  $dob = $_POST['dob'];
  $doj = $_POST['doj'];
  $salary = $_POST['basicSalary'];
  $retire = date('Y-m-d', strtotime($dob . ' +60 years'));

  // Basic FK checks
  $err = null;
  $checkQueries = [
    ['table' => 'department', 'col' => 'deptCode', 'val' => $deptCode],
    ['table' => 'designation', 'col' => 'desigCode', 'val' => $desigCode],
    ['table' => 'state1', 'col' => 'stateCode', 'val' => $stateCode],
    ['table' => 'city', 'col' => 'cityCode', 'val' => $cityCode],
    ['table' => 'location1', 'col' => 'locationCode', 'val' => $locationCode],
  ];
  foreach ($checkQueries as $cq) {
    $res = mysqli_query($conn, "SELECT 1 FROM {$cq['table']} WHERE {$cq['col']}='" . mysqli_real_escape_string($conn, $cq['val']) . "' LIMIT 1");
    if (!$res || mysqli_num_rows($res) == 0) {
      $err = "Referenced {$cq['table']} record not found: " . htmlspecialchars($cq['val']);
      break;
    }
  }

  if ($err) {
    echo "<script>alert('Cannot update employee: " . addslashes($err) . "');</script>";
  } else {
    $stmt = mysqli_prepare($conn, "UPDATE emp SET empName=?, deptCode=?, desigCode=?, stateCode=?, cityCode=?, locationCode=?, address=?, mobileNo=?, emailID=?, dob=?, doj=?, basicSalary=?, retirementDate=? WHERE empNo=?");
    mysqli_stmt_bind_param($stmt, "ssssssssssssss", $empName, $deptCode, $desigCode, $stateCode, $cityCode, $locationCode, $address, $mobile, $emailID, $dob, $doj, $salary, $retire, $empNo);
    if (mysqli_stmt_execute($stmt)) {
      echo "<script>alert('Employee updated successfully!'); window.location='employee.php';</script>";
    } else {
      echo "<script>alert('Error updating employee: " . addslashes(mysqli_error($conn)) . "');</script>";
    }
    mysqli_stmt_close($stmt);
  }
}

// ================== SAVE EMPLOYEE ==================
if (isset($_POST['save'])) {
  $empNo = $_POST['empNo'];
  $empName = $_POST['empName'];
  $deptCode = $_POST['deptCode'];
  $desigCode = $_POST['desigCode'];
  $stateCode = $_POST['stateCode'];
  $cityCode = $_POST['cityCode'];
  $locationCode = $_POST['locationCode'];
  $address = $_POST['address'];
  $mobile = $_POST['mobileNo'];
  $emailID = $_POST['emailID'];
  $dob = $_POST['dob'];
  $doj = $_POST['doj'];
  $salary = $_POST['basicSalary'];
  $retire = date('Y-m-d', strtotime($dob . ' +60 years'));

  // Basic server-side FK existence checks to avoid MySQL FK errors
  $err = null;
  $checkQueries = [
    ['table' => 'department', 'col' => 'deptCode', 'val' => $deptCode],
    ['table' => 'designation', 'col' => 'desigCode', 'val' => $desigCode],
    ['table' => 'state1', 'col' => 'stateCode', 'val' => $stateCode],
    ['table' => 'city', 'col' => 'cityCode', 'val' => $cityCode],
    ['table' => 'location1', 'col' => 'locationCode', 'val' => $locationCode],
  ];
  foreach ($checkQueries as $cq) {
    $res = mysqli_query($conn, "SELECT 1 FROM {$cq['table']} WHERE {$cq['col']}='" . mysqli_real_escape_string($conn, $cq['val']) . "' LIMIT 1");
    if (!$res || mysqli_num_rows($res) == 0) {
      $err = "Referenced {$cq['table']} record not found: " . htmlspecialchars($cq['val']);
      break;
    }
  }

  if ($err) {
    echo "<script>alert('Cannot save employee: " . addslashes($err) . "');</script>";
  } else {
    $stmt = mysqli_prepare($conn, "INSERT INTO emp 
      (empNo, empName, deptCode, desigCode, stateCode, cityCode, locationCode, address, mobileNo, emailID, dob, doj, basicSalary, retirementDate)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
      $stmt,
      "ssssssssssssss",
      $empNo,
      $empName,
      $deptCode,
      $desigCode,
      $stateCode,
      $cityCode,
      $locationCode,
      $address,
      $mobile,
      $emailID,
      $dob,
      $doj,
      $salary,
      $retire
    );

    if (mysqli_stmt_execute($stmt)) {
      echo "<script>alert('Employee saved successfully!'); window.location='employee.php';</script>";
    } else {
      echo "<script>alert('Error saving employee: " . addslashes(mysqli_error($conn)) . "');</script>";
    }
    mysqli_stmt_close($stmt);
  }
}

// ================== DROPDOWNS DATA ==================
// Load options into arrays so we can mark selected values when editing
$departments_res = mysqli_query($conn, "SELECT * FROM department ORDER BY deptCode");
$departments = [];
while ($r = mysqli_fetch_assoc($departments_res)) $departments[] = $r;

$designations_res = mysqli_query($conn, "SELECT * FROM designation ORDER BY desigCode");
$designations = [];
while ($r = mysqli_fetch_assoc($designations_res)) $designations[] = $r;

$states_res = mysqli_query($conn, "SELECT * FROM state1 ORDER BY stateName");
$states = [];
while ($r = mysqli_fetch_assoc($states_res)) $states[] = $r;

// Fetch locations for dropdown
$locations_res = mysqli_query($conn, "SELECT locationCode, locationName FROM location1 ORDER BY locationCode");
$locations = [];
while ($r = mysqli_fetch_assoc($locations_res)) $locations[] = $r;

// If edit requested, load the employee to prefill the form
$editing = false;
$editEmp = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
  $editCode = mysqli_real_escape_string($conn, $_GET['edit']);
  $er = mysqli_query($conn, "SELECT * FROM emp WHERE empNo='$editCode' LIMIT 1");
  if ($er && mysqli_num_rows($er) > 0) {
    $editing = true;
    $editEmp = mysqli_fetch_assoc($er);
    // Also fetch cities for the employee state so we can populate the city dropdown
    $cities = [];
    if (!empty($editEmp['stateCode'])) {
      $cr = mysqli_query($conn, "SELECT cityCode, cityName FROM city WHERE stateCode='" . mysqli_real_escape_string($conn, $editEmp['stateCode']) . "' ORDER BY cityName");
      while ($c = mysqli_fetch_assoc($cr)) $cities[] = $c;
    }
  }
}

// Employee list with joins
$employees = mysqli_query($conn, "
  SELECT e.*, d.deptName, g.desigName, s.stateName, c.cityName 
  FROM emp e
  JOIN department d ON e.deptCode=d.deptCode
  JOIN designation g ON e.desigCode=g.desigCode
  JOIN state1 s     ON e.stateCode=s.stateCode
  JOIN city c       ON e.cityCode=c.cityCode
  ORDER BY empNo ASC
");
?>


<!DOCTYPE html>
<html>

<head>
  <title>Employee Data Entry</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f8;
    }

    .container {
      max-width: 1400px;
      margin: 20px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 3px 10px #ccc;
    }

    h2 {
      text-align: center;
      color: #007bff;
    }

    form {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
    }

    .form-group {
      flex: 1 1 30%;
      min-width: 220px;
    }

    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }

    input,
    select {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      background: #007bff;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background: #0056b3;
    }

    table {
      width: 100%;
      margin-top: 30px;
      border-collapse: collapse;
    }

    th,
    td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: left;
      font-size: 14px;
    }

    th {
      background: #007bff;
      color: #fff;
    }

    tr:nth-child(even) {
      background: #f9f9f9;
    }

    .delete-link {
      color: red;
      text-decoration: none;
      font-weight: bold;
    }

    .edit-link {
      color: green;
      text-decoration: none;
      font-weight: bold;
    }

    input {
      border: solid 1px;
      width: 50%;
      margin: 2px 3px;
    }
  </style>
  <script>
    // Load cities dynamically when state changes
    document.addEventListener("DOMContentLoaded", () => {
      document.getElementById("stateCode").addEventListener("change", e => {
        fetch("getcities.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: "stateCode=" + encodeURIComponent(e.target.value)
        })
          .then(res => res.text())
          .then(data => document.getElementById("cityCode").innerHTML = data);
      });
    });
  </script>
</head>

<body>
  <div class="container">
    <h2>Employee Data Entry</h2>
    <form method="post" action="employee.php">
      <div class="form-group"><label>Employee Code</label>
        <input type="text" name="empNo" value="<?php echo $editing ? htmlspecialchars($editEmp['empNo']) : htmlspecialchars($newempNo); ?>" readonly>
      </div>
      <div class="form-group"><label>Name</label><input type="text" name="empName" required></div>
      <div class="form-group"><label>Department</label>
        <select name="deptCode" required>
          <option value="">Select</option>
          <?php foreach ($departments as $d) {
            $sel = ($editing && isset($editEmp['deptCode']) && $editEmp['deptCode']==$d['deptCode']) ? ' selected' : '';
            echo "<option value='".htmlspecialchars($d['deptCode'])."' $sel>".htmlspecialchars($d['deptName'])."</option>";
          } ?>
        </select>
      </div>
      <div class="form-group"><label>Designation</label>
        <select name="desigCode" required>
          <option value="">Select</option>
          <?php foreach ($designations as $g) {
            $sel = ($editing && isset($editEmp['desigCode']) && $editEmp['desigCode']==$g['desigCode']) ? ' selected' : '';
            echo "<option value='".htmlspecialchars($g['desigCode'])."' $sel>".htmlspecialchars($g['desigName'])."</option>";
          } ?>
        </select>
      </div>
      <div class="form-group"><label>State</label>
        <select name="stateCode" id="stateCode" required>
          <option value="">Select</option>
          <?php foreach ($states as $s) {
            $sel = ($editing && isset($editEmp['stateCode']) && $editEmp['stateCode']==$s['stateCode']) ? ' selected' : '';
            echo "<option value='".htmlspecialchars($s['stateCode'])."' $sel>".htmlspecialchars($s['stateName'])."</option>";
          } ?>
        </select>
      </div>
      <div class="form-group"><label>City</label>
        <select name="cityCode" id="cityCode" required>
          <option value="">Select City</option>
          <?php if (!empty($editing) && !empty($cities)) {
            foreach ($cities as $c) {
              $sel = ($editing && isset($editEmp['cityCode']) && $editEmp['cityCode']==$c['cityCode']) ? ' selected' : '';
              echo "<option value='".htmlspecialchars($c['cityCode'])."' $sel>".htmlspecialchars($c['cityName'])."</option>";
            }
          } ?>
        </select>
      </div>
      <div class="form-group"><label>Location</label>
        <select name="locationCode" id="locationCode" required>
          <option value="">Select</option>
          <?php foreach ($locations as $loc) {
            $sel = ($editing && isset($editEmp['locationCode']) && $editEmp['locationCode']==$loc['locationCode']) ? ' selected' : '';
            echo "<option value='".htmlspecialchars($loc['locationCode'])."' $sel>".htmlspecialchars($loc['locationCode'])." - ".htmlspecialchars($loc['locationName'])."</option>";
          } ?>
        </select>
      </div>
      <div class="form-group"><label>Address</label><input type="text" name="address" required></div>
      <div class="form-group"><label>Mobile</label><input type="text" name="mobileNo" required></div>
      <div class="form-group"><label>Email ID</label><input type="email" name="emailID" required></div>
      <div class="form-group"><label>DOB</label><input type="date" name="dob" required></div>
      <div class="form-group"><label>Joining Date</label><input type="date" name="doj" required></div>
      <div class="form-group"><label>Basic Salary</label><input type="number" name="basicSalary" required></div>
      <div style="flex:1 1 100%; text-align:center;">
        <?php if ($editing) { ?>
          <button type="submit" name="update">Update</button>
          <a href="employee.php" style="margin-left:10px;">Cancel</a>
        <?php } else { ?>
          <button type="submit" name="save">Save</button>
        <?php } ?>
      </div>
    </form>

    <h2>Employee List</h2>
    <table>
      <tr>
        <th>Empno</th>
        <th>Name</th>
        <th>Dept</th>
        <th>Designation</th>
        <th>State</th>
        <th>City</th>
        <th>Location</th>
        <th>Address</th>
        <th>Mobile</th>
        <th>Email ID</th>
        <th>DOB</th>
        <th>DOJ</th>
        <th>Salary</th>
        <th>Retirement</th>
        <th>Action</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($employees)) { ?>
        <tr>
          <td><?= $row['empNo'] ?></td>
          <td><?= $row['empName'] ?></td>
          <td><?= $row['deptName'] ?></td>
          <td><?= $row['desigName'] ?></td>
          <td><?= $row['stateName'] ?></td>
          <td><?= $row['cityName'] ?></td>
          <td><?= $row['locationCode'] ?></td>
          <td><?= $row['address'] ?></td>
          <td><?= $row['mobileNo'] ?></td>
          <td><?= $row['emailID'] ?></td>
          <td><?= $row['dob'] ?></td>
          <td><?= $row['doj'] ?></td>
          <td><?= $row['basicSalary'] ?></td>
          <td><?= $row['retirementDate'] ?></td>
          <td>
            <a href="employee.php?edit=<?= $row['empNo'] ?>" class="edit-link">Edit</a>
            &nbsp;|&nbsp;
            <a href="employee.php?delete=<?= $row['empNo'] ?>" class="delete-link"
              onclick="return confirm('Delete this employee?')">Delete</a>
          </td>
        </tr>
      <?php } ?>
    </table>
  </div>
</body>

</html>