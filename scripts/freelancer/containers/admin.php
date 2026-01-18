<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --bs-primary: #007bff; /* Standard Blue */
            --bs-light: #f8f9fa; /* Off-white background */
            --blue-dark: #0056b3;
        }

        body {
            background-color: var(--bs-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-height: 100vh;
            margin-left: -15rem;
            transition: margin .25s ease-out;
            background-color: var(--blue-dark);
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        #sidebar-wrapper .sidebar-heading {
            padding: 1.25rem 1.5rem;
            font-size: 1.2rem;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        #sidebar-wrapper .list-group-item {
            color: #ccc;
            background-color: var(--blue-dark);
            border: none;
            padding: 1rem 1.5rem;
            transition: background-color 0.2s, color 0.2s;
        }

        #sidebar-wrapper .list-group-item:hover,
        #sidebar-wrapper .list-group-item.active {
            color: var(--bs-white);
            background-color: var(--bs-primary);
        }

        /* Content Wrapper */
        #page-content-wrapper {
            min-width: 100vw;
        }

        /* Toggle Sidebar State */
        .toggled #sidebar-wrapper {
            margin-left: 0;
        }
        
        @media (min-width: 768px) {
            #sidebar-wrapper {
                margin-left: 0;
            }

            #page-content-wrapper {
                min-width: 0;
                width: 100%;
            }

            .toggled #sidebar-wrapper {
                margin-left: -15rem;
            }
        }

        /* Metric Cards */
        .metric-card {
            border: none;
            border-radius: 0.5rem;
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
        .metric-icon {
            font-size: 2.5rem;
            opacity: 0.7;
        }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    <div id="sidebar-wrapper">
        <div class="sidebar-heading">Admin Panel</div>
        <div class="list-group list-group-flush">
            <a href="#" class="list-group-item list-group-item-action active">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-users me-2"></i> Users
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-project-diagram me-2"></i> Projects
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-dollar-sign me-2"></i> Transactions
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-cog me-2"></i> Settings
            </a>
        </div>
    </div>
    <div id="page-content-wrapper">

        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-primary" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Admin User
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="#">Profile</a>
                                <a class="dropdown-item" href="#">Activity Log</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="#">Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container-fluid p-4">
            <h1 class="mb-4 text-primary">Dashboard Overview</h1>
            
            <div class="row g-4 mb-5">
                
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-white metric-card p-3 shadow-sm border-start border-primary border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted fw-bold">Total Users</div>
                                <div class="fs-3 fw-bolder" id="totalUsers">15,480</div>
                            </div>
                            <i class="fas fa-user-plus metric-icon text-primary"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-white metric-card p-3 shadow-sm border-start border-success border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted fw-bold">Active Projects</div>
                                <div class="fs-3 fw-bolder" id="activeProjects">1,250</div>
                            </div>
                            <i class="fas fa-tasks metric-icon text-success"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-white metric-card p-3 shadow-sm border-start border-warning border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted fw-bold">Pending Deposits</div>
                                <div class="fs-3 fw-bolder" id="pendingDeposits">$45,300</div>
                            </div>
                            <i class="fas fa-hourglass-half metric-icon text-warning"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-white metric-card p-3 shadow-sm border-start border-info border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted fw-bold">New Signups (24h)</div>
                                <div class="fs-3 fw-bolder" id="newSignups">35</div>
                            </div>
                            <i class="fas fa-chart-line metric-icon text-info"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                
                <div class="col-lg-8">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white fw-bold border-bottom-0">System Activity Over Time</div>
                        <div class="card-body">
                            <div style="height: 300px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                                Line Chart Placeholder (e.g., Monthly Revenue/Signups)
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white fw-bold border-bottom-0">User Type Breakdown</div>
                        <div class="card-body">
                            <div style="height: 300px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                                Pie Chart Placeholder (Freelancer vs Client)
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-bold">
                            Recent Platform Activities
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Type</th>
                                            <th scope="col">User</th>
                                            <th scope="col">Amount</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#87654</td>
                                            <td>Deposit</td>
                                            <td>Jane Doe (C)</td>
                                            <td>$500.00</td>
                                            <td>2025-12-06</td>
                                            <td><span class="badge bg-success">Completed</span></td>
                                        </tr>
                                        <tr>
                                            <td>#87653</td>
                                            <td>Withdrawal</td>
                                            <td>John Smith (F)</td>
                                            <td>$150.00</td>
                                            <td>2025-12-06</td>
                                            <td><span class="badge bg-warning text-dark">Pending Review</span></td>
                                        </tr>
                                        <tr>
                                            <td>#87652</td>
                                            <td>New Project</td>
                                            <td>GlobalTech</td>
                                            <td>N/A</td>
                                            <td>2025-12-05</td>
                                            <td><span class="badge bg-info text-dark">New</span></td>
                                        </tr>
                                        <tr>
                                            <td>#87651</td>
                                            <td>Dispute</td>
                                            <td>FreelancerXYZ</td>
                                            <td>$1200.00</td>
                                            <td>2025-12-05</td>
                                            <td><span class="badge bg-danger">Open</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-white text-end">
                            <a href="#" class="text-primary">View All Activities <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var sidebarToggle = document.getElementById('sidebarToggle');
        var wrapper = document.getElementById('wrapper');

        sidebarToggle.addEventListener('click', function() {
            wrapper.classList.toggle('toggled');
        });

        // Hide sidebar by default on small screens
        if (window.innerWidth < 768) {
            wrapper.classList.add('toggled');
        }
    });
</script>

</body>
</html>