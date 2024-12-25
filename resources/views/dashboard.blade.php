<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            padding-top: 56px;
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #6a0dad;
            position: fixed;
            top: 0;
            left: 16%;
            right: 0;
            bottom:93%;
            z-index: 1;
            background-color: #007bff;
            color: white;
        }
        .navbar a {
            color: #ffffff;
        }
        .navbar a:hover {
            color: #f8f9fa;
        }
        .nav-item {
            margin: 10px;
        }
        /* Sidebar */
        .sidebar {
            top: 0;
            left: 0;
            width: 250px;
            background-color: #343a40;
            color: #cfd2d6;
            position: fixed;
            height: 100%;
            overflow-y: auto;
            padding-top: 20px;
            transition: width 0.3s ease;
        }
        .admin-image img {
            width: 60%;
            height: auto;
            border: 2px solid #6a0dad;
            transition: transform 0.3s ease;
        }
        .admin-image img:hover {
            transform: scale(1.1);
        }
        .nav {
            display: flex;
            flex-direction: column;
            margin-top: 30px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: #cfd2d6;
            text-decoration: none;
            transition: background-color 0.3s, color 0.3s;
        }
        .nav-link:hover {
            background-color: #495057;
            color: #ffffff;
        }
        .sb-nav-link-icon {
            margin-right: 10px;
        }
        .nav-link.active {
            background-color: #007bff;
            color: #ffffff;
        }
        /* Main content styling */
        .content {
            margin-left: 260px;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }
        .sm {
            margin-top: 5%;
            margin-bottom: 6%;
        }
        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            color: #fff;
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }
        .card h5 {
            font-weight: bold;
            color: #ffffff;
        }
        .card .metric {
            font-size: 24px;
            font-weight: bold;
        }
        /* Card Colors */
        .card-total-surveys {
            background-color: #4e73df;
        }
        .card-responses {
            background-color: #1cc88a;
        }
        .card-total-users {
            background-color: #36b9cc;
        }
        .card-active-surveys {
            background-color: #f6c23e;
        }
        /* Graph styling */
        #surveyGraph {
            max-width: 100%;
            height: auto;
            margin-top: 30px;
        }
        /* Search input styling */
        .input-group input {
            border-radius: 5px 0 0 5px;
        }
        .input-group button {
            border-radius: 0 5px 5px 0;
                }
        .sidebar.collapsed {
            width: 80px; /* Adjust the width when collapsed */
        }
        .sidebar.collapsed .nav-link {
            justify-content: center; /* Center the icons */
        }
        .sidebar.collapsed .nav-link i {
            margin: 0; /* Remove margin when collapsed */
        }
        .sidebar.collapsed .nav-link span {
            display: none; /* Hide text when collapsed */
        }

    </style>
</head>
<body>
<header>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
            <h4>Dashboard</h4>
            <a class="navbar-brand" href="#"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                    <div class="input-group">
                        <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." />
                        <button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button>
                    </div>
                </form>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#" title="Filter" id="filterIcon">Filter <i class="fas fa-filter"></i></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Notification 1</a></li>
                            <li><a class="dropdown-item" href="#">Notification 2</a></li>
                            <li><a class="dropdown-item" href="#">Notification 3</a></li>
                            <li><hr class="dropdown-divider" /></li>
                            <li><a class="dropdown-item" href="#">View All Notifications</a></li>
                        </ul>
                    </li>
                    
                </ul>
            </div>
</nav>
</header>
    <!-- Sidebar -->
<div class="sidebar"> 
        <!-- Sidebar Toggle Button -->
    <button id="sidebarToggle" class="btn btn-light" style="position: absolute; top: 1px; right: -1px; z-index: 10;">
        <i class="fas fa-bars"></i>
    </button>
 <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="admin-image text-center mt-4">
                <img src="imgg.jpg" alt="Admin Image" class="rounded-circle">
                <p class="text-white mt-2">Admin Name</p>
            </div><hr>
            <div class="sb-sidenav-menu mt-3">
                <div class="nav">
                    <a class="nav-link" href="#"><i class="fas fa-tachometer-alt sb-nav-link-icon"></i><span>Admin</span></a>
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSurveys" aria-expanded="false">
                        <i class="fas fa-pencil-alt sb-nav-link-icon"></i><span> Surveys </span><i class="fas fa-angle-down sb-sidenav-collapse-arrow"></i>
                    </a>
                    <div class="collapse" id="collapseSurveys" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="{{ route('surveys.create') }}"><i class="fas fa-plus sb-nav-link-icon"></i><span> Create Survey</span></a>
                            <a class="nav-link" href="{{ route('list.surveys.index') }}"><i class="fas fa-list sb-nav-link-icon"></i><span> List Surveys</span></a>
                            <a class="nav-link" href="{{ route('surveys.published') }}"><i class="fas fa-check sb-nav-link-icon"></i> <span>Published Surveys</span></a>
                            <a class="nav-link" href="{{ route('surveys.draft') }}"><i class="fas fa-file-alt sb-nav-link-icon"></i><span> Draft Surveys</span></a>
                        </nav>
                    </div>
                    <a class="nav-link" href="{{ route('users.index') }}"><i class="fas fa-users sb-nav-link-icon"></i><span> Users</span></a>
                    <a class="nav-link" href="{{ route('reports.index') }}"><i class="fas fa-chart-line sb-nav-link-icon"></i><span> Reports</span></a>
                </div>
            </div>
</nav>
</div>
    <!-- Main Content -->
  <div class="content">
     <div class="container-fluid sm">
          <!--  <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>-->
          <div class="row">
              <div class="col-lg-3 col-md-6 mb-4">
                 <div class="card card-total-surveys">
                     <div class="card-body">
                        <h5 class="card-title">Total Surveys</h5>
               <div class="metric">120</div>
            </div>
       </div>
  </div>
   <div class="col-lg-3 col-md-6 mb-4">
               <div class="card card-responses">
                    <div class="card-body">
                            <h5 class="card-title">Total Responses</h5>
                    <div class="metric">600</div>
             </div>
        </div>
     </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card card-total-users">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <div class="metric">300</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card card-active-surveys">
                        <div class="card-body">
                            <h5 class="card-title">Active Surveys</h5>
                            <div class="metric">45</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Placeholder for Graph -->
            <canvas id="surveyGraph" width="400" height="150"></canvas>
    </div>
</div>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Sample chart.js graph
        const ctx = document.getElementById('surveyGraph').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['January', 'February', 'March', 'April', 'May', 'June','july','septeber','october','november'],
                datasets: [{
                    label: 'Survey Responses',
                    data: [2, 1, 3, 0, 2, 1,2,1,2,1,2,0],
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 2,
                    fill: true,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)'
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    // Sidebar toggle functionality
    const sidebar = document.querySelector('.sidebar');
    const toggleButton = document.getElementById('sidebarToggle');
    toggleButton.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        document.querySelector('.content').style.marginLeft = sidebar.classList.contains('collapsed') ? '60px' : '260px';
    });
    </script>
</body>
</html>



