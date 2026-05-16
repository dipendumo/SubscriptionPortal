
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Portal Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#0d6efd;
            position:fixed;
            left:0;
            top:0;
            color:white;
            padding-top:20px;
        }

        .sidebar h3{
            text-align:center;
            margin-bottom:30px;
            font-weight:bold;
        }

        .sidebar a{
            color:white;
            display:block;
            padding:14px 25px;
            text-decoration:none;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        .main-content{
            margin-left:250px;
            padding:30px;
        }

        .dashboard-card{
            border:none;
            border-radius:15px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .dashboard-card:hover{
            transform:translateY(-5px);
        }

        .topbar{
            background:white;
            padding:15px 25px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
            margin-bottom:25px;
        }

        .table-section{
            background:white;
            border-radius:15px;
            padding:20px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <h3>Subscription Portal</h3>

        <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="#"><i class="bi bi-people"></i> Users</a>
        <a href="#"><i class="bi bi-credit-card"></i> Subscriptions</a>
        <a href="#"><i class="bi bi-cash-stack"></i> Payments</a>
        <a href="#"><i class="bi bi-bar-chart"></i> Reports</a>
        <a href="#"><i class="bi bi-gear"></i> Settings</a>
        <a href="#"><i class="bi bi-box-arrow-right"></i> Logout</a>

    </div>


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h4 class="mb-0">Dashboard Overview</h4>
                <small>Welcome back Admin</small>
            </div>

            <div>
                <button class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Subscription
                </button>
            </div>

        </div>


        <!-- Dashboard Cards -->
        <div class="row g-4 mb-4">

            <div class="col-md-3">
                <div class="card dashboard-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Total Users</h6>
                            <h2>1,250</h2>
                        </div>
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card dashboard-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Active Plans</h6>
                            <h2>320</h2>
                        </div>
                        <i class="bi bi-check-circle-fill fs-1 text-success"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card dashboard-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Total Revenue</h6>
                            <h2>$12K</h2>
                        </div>
                        <i class="bi bi-currency-dollar fs-1 text-warning"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card dashboard-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Pending Payments</h6>
                            <h2>15</h2>
                        </div>
                        <i class="bi bi-clock-fill fs-1 text-danger"></i>
                    </div>
                </div>
            </div>

        </div>


        <!-- Recent Users Table -->
        <div class="table-section">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Recent Subscriptions</h5>
                <button class="btn btn-outline-primary btn-sm">View All</button>
            </div>

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>#101</td>
                        <td>John Doe</td>
                        <td>Premium</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>$99</td>
                        <td>
                            <button class="btn btn-sm btn-primary">View</button>
                        </td>
                    </tr>

                    <tr>
                        <td>#102</td>
                        <td>Sarah Khan</td>
                        <td>Basic</td>
                        <td><span class="badge bg-warning">Pending</span></td>
                        <td>$49</td>
                        <td>
                            <button class="btn btn-sm btn-primary">View</button>
                        </td>
                    </tr>

                    <tr>
                        <td>#103</td>
                        <td>Alex Smith</td>
                        <td>Enterprise</td>
                        <td><span class="badge bg-danger">Expired</span></td>
                        <td>$199</td>
                        <td>
                            <button class="btn btn-sm btn-primary">View</button>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
