<?php
$conn = mysqli_connect("localhost", "root", "", "employee");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Fetch lists for filters
$departments = mysqli_query($conn, "SELECT deptCode, deptName FROM department ORDER BY deptName");
$designations = mysqli_query($conn, "SELECT desigCode, desigName FROM designation ORDER BY desigName");
$states = mysqli_query($conn, "SELECT stateCode, stateName FROM state1 ORDER BY stateName");
$cities = mysqli_query($conn, "SELECT cityCode, cityName FROM city ORDER BY cityName");
$locations = mysqli_query($conn, "SELECT locationCode, locationName FROM location1 ORDER BY locationName");

$report = isset($_GET['report']) ? $_GET['report'] : 'employees';

$params = [];
$where = "";
// Build WHERE based on report type and GET parameters
if ($report === 'department' && !empty($_GET['deptCode'])) {
  $where = "WHERE e.deptCode='" . mysqli_real_escape_string($conn, $_GET['deptCode']) . "'";
  $params['title'] = 'Department: ' . $_GET['deptCode'];
} elseif ($report === 'designation' && !empty($_GET['desigCode'])) {
  $where = "WHERE e.desigCode='" . mysqli_real_escape_string($conn, $_GET['desigCode']) . "'";
  $params['title'] = 'Designation: ' . $_GET['desigCode'];
} elseif ($report === 'location' && !empty($_GET['locationCode'])) {
  $where = "WHERE e.locationCode='" . mysqli_real_escape_string($conn, $_GET['locationCode']) . "'";
  $params['title'] = 'Location: ' . $_GET['locationCode'];
} elseif ($report === 'state' && !empty($_GET['stateCode'])) {
  $where = "WHERE e.stateCode='" . mysqli_real_escape_string($conn, $_GET['stateCode']) . "'";
  $params['title'] = 'State: ' . $_GET['stateCode'];
} elseif ($report === 'city' && !empty($_GET['cityCode'])) {
  $where = "WHERE e.cityCode='" . mysqli_real_escape_string($conn, $_GET['cityCode']) . "'";
  $params['title'] = 'City: ' . $_GET['cityCode'];
} elseif ($report === 'deptdesig' && !empty($_GET['deptCode']) && !empty($_GET['desigCode'])) {
  $where = "WHERE e.deptCode='" . mysqli_real_escape_string($conn, $_GET['deptCode']) . "' AND e.desigCode='" . mysqli_real_escape_string($conn, $_GET['desigCode']) . "'";
  $params['title'] = 'Department & Designation';
} else {
  $params['title'] = 'All Employees';
}

$sql = "SELECT e.empNo, e.empName, d.deptName, g.desigName, s.stateName, c.cityName, e.locationCode, e.address, e.mobileNo, e.emailID, e.dob, e.doj, e.basicSalary, e.retirementDate
        FROM emp e
        LEFT JOIN department d ON e.deptCode=d.deptCode
        LEFT JOIN designation g ON e.desigCode=g.desigCode
        LEFT JOIN state1 s ON e.stateCode=s.stateCode
        LEFT JOIN city c ON e.cityCode=c.cityCode
        " . $where . "
        ORDER BY e.empNo";

$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reports</title>
  <style>
    body{font-family:Arial, sans-serif; padding:20px;}
    .menu{display:flex; gap:10px; margin-bottom:20px}
    .menu a{padding:8px 12px; background:#333; color:#fff; text-decoration:none; border-radius:4px}
    .menu a.active{background:#007bff}
    .filters{margin-bottom:20px}
    table{width:100%; border-collapse:collapse}
    th,td{border:1px solid #ccc; padding:8px; text-align:left}
    th{background:#eee}
  </style>
</head>
<body>
  <h1>Reports</h1>
  <div class="menu">
    <a href="?report=employees" class="<?php if($report=='employees') echo 'active'; ?>">Employees</a>
    <a href="?report=department" class="<?php if($report=='department') echo 'active'; ?>">Department Wise</a>
    <a href="?report=designation" class="<?php if($report=='designation') echo 'active'; ?>">Designation Wise</a>
    <a href="?report=location" class="<?php if($report=='location') echo 'active'; ?>">Location Wise</a>
    <a href="?report=state" class="<?php if($report=='state') echo 'active'; ?>">State Wise</a>
    <a href="?report=city" class="<?php if($report=='city') echo 'active'; ?>">City Wise</a>
    <a href="?report=deptdesig" class="<?php if($report=='deptdesig') echo 'active'; ?>">Department & Designation</a>
  </div>

  <div class="filters">
    <?php if ($report === 'department') { ?>
      <form method="get">
        <input type="hidden" name="report" value="department">
        <label>Select Department: <select name="deptCode">
          <option value="">-- choose --</option>
          <?php while ($r = mysqli_fetch_assoc($departments)) echo '<option value="'.htmlspecialchars($r['deptCode']).'">'.htmlspecialchars($r['deptName']).'</option>'; ?>
        </select></label>
        <button type="submit">Show</button>
      </form>
    <?php } elseif ($report === 'designation') { ?>
      <form method="get">
        <input type="hidden" name="report" value="designation">
        <label>Select Designation: <select name="desigCode">
          <option value="">-- choose --</option>
          <?php while ($r = mysqli_fetch_assoc($designations)) echo '<option value="'.htmlspecialchars($r['desigCode']).'">'.htmlspecialchars($r['desigName']).'</option>'; ?>
        </select></label>
        <button type="submit">Show</button>
      </form>
    <?php } elseif ($report === 'location') { ?>
      <form method="get">
        <input type="hidden" name="report" value="location">
        <label>Select Location: <select name="locationCode">
          <option value="">-- choose --</option>
          <?php while ($r = mysqli_fetch_assoc($locations)) echo '<option value="'.htmlspecialchars($r['locationCode']).'">'.htmlspecialchars($r['locationName']).'</option>'; ?>
        </select></label>
        <button type="submit">Show</button>
      </form>
    <?php } elseif ($report === 'state') { ?>
      <form method="get">
        <input type="hidden" name="report" value="state">
        <label>Select State: <select name="stateCode">
          <option value="">-- choose --</option>
          <?php while ($r = mysqli_fetch_assoc($states)) echo '<option value="'.htmlspecialchars($r['stateCode']).'">'.htmlspecialchars($r['stateName']).'</option>'; ?>
        </select></label>
        <button type="submit">Show</button>
      </form>
    <?php } elseif ($report === 'city') { ?>
      <form method="get">
        <input type="hidden" name="report" value="city">
        <label>Select State: <select id="rstate">
          <option value="">-- choose --</option>
          <?php mysqli_data_seek($states,0); while ($r = mysqli_fetch_assoc($states)) echo '<option value="'.htmlspecialchars($r['stateCode']).'">'.htmlspecialchars($r['stateName']).'</option>'; ?>
        </select></label>
        <label>Select City: <select name="cityCode" id="rcity">
          <option value="">-- choose --</option>
          <?php mysqli_data_seek($cities,0); while ($r = mysqli_fetch_assoc($cities)) echo '<option value="'.htmlspecialchars($r['cityCode']).'">'.htmlspecialchars($r['cityName']).'</option>'; ?>
        </select></label>
        <button type="submit">Show</button>
      </form>
      <script>
        document.getElementById('rstate').addEventListener('change', function(){
          var s = this.value;
          var fd = new FormData(); fd.append('stateCode', s);
          fetch('getCities.php',{method:'POST', body:fd}).then(r=>r.text()).then(html=>{document.getElementById('rcity').innerHTML = html;});
        });
      </script>
    <?php } elseif ($report === 'deptdesig') { ?>
      <form method="get">
        <input type="hidden" name="report" value="deptdesig">
        <label>Department: <select name="deptCode">
          <option value="">-- choose --</option>
          <?php mysqli_data_seek($departments,0); while ($r = mysqli_fetch_assoc($departments)) echo '<option value="'.htmlspecialchars($r['deptCode']).'">'.htmlspecialchars($r['deptName']).'</option>'; ?>
        </select></label>
        <label>Designation: <select name="desigCode">
          <option value="">-- choose --</option>
          <?php mysqli_data_seek($designations,0); while ($r = mysqli_fetch_assoc($designations)) echo '<option value="'.htmlspecialchars($r['desigCode']).'">'.htmlspecialchars($r['desigName']).'</option>'; ?>
        </select></label>
        <button type="submit">Show</button>
      </form>
    <?php } else { ?>
      <!-- Employees: no filters -->
    <?php } ?>
  </div>

  <h2><?php echo htmlspecialchars($params['title']); ?></h2>

  <?php if ($result && mysqli_num_rows($result) > 0) { ?>
    <table>
      <thead>
        <tr>
          <th>Emp No</th>
          <th>Name</th>
          <th>Dept</th>
          <th>Designation</th>
          <th>State</th>
          <th>City</th>
          <th>Location</th>
          <th>Mobile</th>
          <th>Email</th>
          <th>DOB</th>
          <th>DOJ</th>
          <th>Salary</th>
          <th>Retirement</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo htmlspecialchars($row['empNo']); ?></td>
          <td><?php echo htmlspecialchars($row['empName']); ?></td>
          <td><?php echo htmlspecialchars($row['deptName']); ?></td>
          <td><?php echo htmlspecialchars($row['desigName']); ?></td>
          <td><?php echo htmlspecialchars($row['stateName']); ?></td>
          <td><?php echo htmlspecialchars($row['cityName']); ?></td>
          <td><?php echo htmlspecialchars($row['locationCode']); ?></td>
          <td><?php echo htmlspecialchars($row['mobileNo']); ?></td>
          <td><?php echo htmlspecialchars($row['emailID']); ?></td>
          <td><?php echo htmlspecialchars($row['dob']); ?></td>
          <td><?php echo htmlspecialchars($row['doj']); ?></td>
          <td><?php echo htmlspecialchars($row['basicSalary']); ?></td>
          <td><?php echo htmlspecialchars($row['retirementDate']); ?></td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  <?php } else { ?>
    <p>No records found for this selection.</p>
  <?php } ?>

</body>
</html>

<?php mysqli_close($conn); ?>
