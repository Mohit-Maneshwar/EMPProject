<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
      :root{
        --primary: #0062cc;
        --accent: #00b4d8;
        --muted: #6c757d;
        --bg-grad: linear-gradient(135deg,#e6f7ff 0%, #f0f9ff 40%, #fff 100%);
      }
      body{font-family: 'Segoe UI', Roboto, Arial, sans-serif; color:#222}
      .navbar{background:linear-gradient(90deg,#073b4c,#118ab2)}
      .navbar .nav-link{color:#fff}
      .hero{background: radial-gradient(circle at 10% 20%, rgba(0,180,216,0.08), transparent 10%), linear-gradient(180deg,#ffffff 0%, #e9f7ff 100%); padding:80px 0; position:relative; overflow:hidden}
      .blob{position:absolute; right:-120px; top:-80px; width:420px; height:420px; background:linear-gradient(135deg,#00b4d8,#007bff); opacity:0.08; border-radius:40%; filter:blur(40px); transform:rotate(25deg)}
      .hero .lead{font-size:1.1rem}
      .section{padding:60px 0}
      .feature-card{border-radius:12px; box-shadow:0 6px 20px rgba(8,50,70,0.06); padding:24px}
      .cta{background:linear-gradient(90deg,#007bff,#00b4d8); color:#fff; padding:18px; border-radius:10px}
      footer{background:#031923; color:#9fb7c9; padding:30px 0}
      .grad-text{background: linear-gradient(90deg,#007bff,#00b4d8); -webkit-background-clip:text; background-clip:text; color:transparent}
      .stat {background:linear-gradient(90deg,#f7feff,#f0f9ff); border-radius:12px; padding:20px; text-align:center}
      .testimonial {min-height:120px}
      .faq dt{font-weight:600}
      @media (max-width:768px){ .hero{padding:40px 0} }
    </style>
  </head>
  <body data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="80" tabindex="0">

    <nav id="mainNav" class="navbar navbar-expand-lg sticky-top">
      <div class="container">
        <a class="navbar-brand text-white fw-bold" href="#">Employee Management System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
          <ul class="navbar-nav ms-auto align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#masters" role="button" data-bs-toggle="dropdown">Masters</a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="department.php">Department</a></li>
                <li><a class="dropdown-item" href="designation.php">Designation</a></li>
                <li><a class="dropdown-item" href="state.php">State</a></li>
                <li><a class="dropdown-item" href="city.php">City</a></li>
                <li><a class="dropdown-item" href="location.php">Location</a></li>
                <li><a class="dropdown-item" href="employee.php">Employee</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="report.php" role="button" data-bs-toggle="dropdown">Reports</a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="report.php?report=employees">Employees</a></li>
                <li><a class="dropdown-item" href="report.php?report=department">Department Wise</a></li>
                <li><a class="dropdown-item" href="report.php?report=designation">Designation Wise</a></li>
                <li><a class="dropdown-item" href="report.php?report=location">Location Wise</a></li>
                <li><a class="dropdown-item" href="report.php?report=state">State Wise</a></li>
                <li><a class="dropdown-item" href="report.php?report=city">City Wise</a></li>
                <li><a class="dropdown-item" href="report.php?report=deptdesig">Dept & Desig</a></li>
              </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="#how">How it Works</a></li>
            <li class="nav-item"><a class="nav-link" href="#stats">Stats</a></li>
            <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Home / Hero -->
    <section id="home" class="hero text-dark">
      <div class="container">
        <div class="blob" aria-hidden="true"></div>
        <div class="row align-items-center">
          <div class="col-lg-6">
            <h1 class="display-5 fw-bold">Employee Management System</h1>
            <p class="lead">Centralize employee records, manage departments and designations, track locations and generate insightful reports — all from one simple interface.</p>
            <div class="d-flex gap-2 mt-4">
              <a href="employee.php" class="btn btn-primary btn-lg"><i class="bi bi-person-plus-fill me-2"></i>Add Employee</a>
              <a href="report.php" class="btn btn-outline-primary btn-lg"><i class="bi bi-file-earmark-text me-2"></i>View Reports</a>
            </div>
          </div>
          <div class="col-lg-6 text-center d-none d-lg-block">
            <img src="https://plus.unsplash.com/premium_photo-1683120730432-b5ea74bd9047?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8b2ZmaWNlfGVufDB8fDB8fHww" alt="office" class="img-fluid rounded shadow-lg">
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section id="features" class="section">
      <div class="container">
        <div class="row mb-4">
          <div class="col-md-8">
            <h2>Powerful features for HR teams</h2>
            <p class="text-muted">A small, fast and human-friendly employee database management system built for growing teams.</p>
          </div>
        </div>

        <div class="row g-4">
          <div class="col-md-4">
            <div class="feature-card">
              <div class="d-flex align-items-start gap-3 mb-2"><span class="badge bg-primary rounded-pill p-2"><i class="bi bi-people-fill text-white"></i></span><h5 class="mb-0">Employee Records</h5></div>
              <p class="text-muted">Create, update and manage employee profiles with retirement calculations and history.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="feature-card">
              <div class="d-flex align-items-start gap-3 mb-2"><span class="badge bg-success rounded-pill p-2"><i class="bi bi-briefcase-fill text-white"></i></span><h5 class="mb-0">Departments & Designations</h5></div>
              <p class="text-muted">Organize staff with department and designation masters for clear reporting.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="feature-card">
              <div class="d-flex align-items-start gap-3 mb-2"><span class="badge bg-info rounded-pill p-2"><i class="bi bi-geo-alt-fill text-white"></i></span><h5 class="mb-0">Locations & Regions</h5></div>
              <p class="text-muted">Track employees by state, city and location for location-wise reports and operations.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- How it works -->
    <section id="how" class="section bg-white">
      <div class="container">
        <div class="row mb-4">
          <div class="col-md-8">
            <h2>How it works</h2>
            <p class="text-muted">Simple workflow that helps you manage the employee lifecycle from onboarding to retirement.</p>
          </div>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="feature-card text-center">
              <div class="mb-3 display-6 text-primary"><i class="bi bi-pencil-square"></i></div>
              <h5>Step 1 - Add Masters</h5>
              <p class="text-muted">Define departments, designations, states and cities to keep your data consistent.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="feature-card text-center">
              <div class="mb-3 display-6 text-success"><i class="bi bi-person-plus"></i></div>
              <h5>Step 2 - Add Employees</h5>
              <p class="text-muted">Create employee profiles with address, location and salary details.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="feature-card text-center">
              <div class="mb-3 display-6 text-info"><i class="bi bi-bar-chart-line"></i></div>
              <h5>Step 3 - Reports & Exports</h5>
              <p class="text-muted">Generate department/designation/location reports and export for audits.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats -->
    <section id="stats" class="section">
      <div class="container">
        <div class="row text-center g-3">
          <div class="col-md-3">
            <div class="stat">
              <div class="h2">1,250</div>
              <div class="text-muted">Employees</div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="stat">
              <div class="h2">24</div>
              <div class="text-muted">Departments</div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="stat">
              <div class="h2">48</div>
              <div class="text-muted">Designations</div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="stat">
              <div class="h2">12</div>
              <div class="text-muted">Locations</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Masters -->
    <section id="masters" class="section bg-light">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <h3>Masters</h3>
            <p class="text-muted">Quick access to master data. Add or edit departments, designations, states, cities and locations.</p>
            <div class="d-flex gap-2 flex-wrap">
              <a class="btn btn-outline-secondary" href="department.php">Departments</a>
              <a class="btn btn-outline-secondary" href="designation.php">Designations</a>
              <a class="btn btn-outline-secondary" href="state.php">States</a>
              <a class="btn btn-outline-secondary" href="city.php">Cities</a>
              <a class="btn btn-outline-secondary" href="location.php">Locations</a>
            </div>
          </div>
          <div class="col-lg-6 text-center">
            <img src="https://images.unsplash.com/photo-1556157382-97eda2d62296?q=80&w=900&auto=format&fit=crop&ixlib=rb-4.0.3&s=5a9b3c8f1f3a8a5a0f6b8b0d6f5a8b9d" class="img-fluid rounded shadow-sm d-none d-md-block" alt="masters">
          </div>
        </div>
      </div>
    </section>

    <!-- Reports -->
    <section id="reports" class="section">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <h3>Reports</h3>
            <p class="text-muted">Generate quick reports by department, designation, state, city or location. Exportable for payroll and audits.</p>
          </div>
        </div>
        <div class="row mt-3">
          <div class="col-12 d-flex gap-2 flex-wrap">
            <a class="btn btn-primary" href="report.php?report=employees">All Employees</a>
            <a class="btn btn-outline-primary" href="report.php?report=department">Department Wise</a>
            <a class="btn btn-outline-primary" href="report.php?report=designation">Designation Wise</a>
            <a class="btn btn-outline-primary" href="report.php?report=location">Location Wise</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="section bg-light">
      <div class="container">
        <div class="row mb-4">
          <div class="col-md-8">
            <h3>What our users say</h3>
            <p class="text-muted">Short testimonials from teams using the system.</p>
          </div>
        </div>
        <div class="row">
          <div class="col-md-8">
            <div id="testiCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <div class="testimonial p-4 bg-white rounded shadow-sm">
                    <p class="mb-2">"EDBMS made our HR processes so much simpler. Adding employees is fast and reports are clear."</p>
                    <div class="text-muted">— HR Manager, Acme Co.</div>
                  </div>
                </div>
                <div class="carousel-item">
                  <div class="testimonial p-4 bg-white rounded shadow-sm">
                    <p class="mb-2">"We no longer waste time collating data for payroll. Export works great."</p>
                    <div class="text-muted">— Accounts Lead, Beta Ltd.</div>
                  </div>
                </div>
                <div class="carousel-item">
                  <div class="testimonial p-4 bg-white rounded shadow-sm">
                    <p class="mb-2">"Easy to setup and maintain. Small teams will find this perfect."</p>
                    <div class="text-muted">— Office Admin, Gamma Inc.</div>
                  </div>
                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#testiCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#testiCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="section">
      <div class="container">
        <div class="row mb-3">
          <div class="col-md-8"><h3>FAQ</h3><p class="text-muted">Common questions answered.</p></div>
        </div>
        <div class="row">
          <div class="col-md-8">
            <dl class="faq">
              <dt>Can I export reports?</dt>
              <dd class="text-muted">Yes — export functionality is available on the report pages (CSV/PDF planned).</dd>
              <dt>How are codes generated?</dt>
              <dd class="text-muted">Codes (Employee, Location etc.) are auto-generated. You can edit master data where needed.</dd>
              <dt>Is there user authentication?</dt>
              <dd class="text-muted">Not in the current demo. We can add basic authentication and roles if you want.</dd>
            </dl>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact / Footer -->
    <footer id="contact">
      <div class="container text-white">
        <div class="row">
          <div class="col-md-6">
            <h4 class="text-white">Employee Management System</h4>
            <p class="text-muted">Built for internal HR teams. Simple, reliable and fast.</p>
          </div>
          <div class="col-md-6 text-md-end">
            <p class="mb-1">Need help? Contact <a href="mailto:admin@example.com" class="text-white">admin@example.com</a></p>
            <p class="small text-muted">© <?php echo date('Y'); ?> EDBMS</p>
          </div>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      // Smooth scrolling for anchor links
      document.querySelectorAll('a.nav-link').forEach(a=>{
        a.addEventListener('click', function(e){
          var href = this.getAttribute('href');
          if (href && href.startsWith('#')) {
            e.preventDefault();
            document.querySelector(href).scrollIntoView({behavior:'smooth', block:'start'});
          }
        });
      });
    </script>
  </body>
</html>