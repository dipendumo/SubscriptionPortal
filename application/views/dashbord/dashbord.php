<?php 
$userdata=$this->session->userdata();
//echo"<pre>";print_r($userdata);die();?>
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
    <!-- <div class="sidebar">

        <h3>Subscription Portal</h3>

        <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="#"><i class="bi bi-people"></i> Users</a>
        <a href="#"><i class="bi bi-credit-card"></i> Subscriptions</a>
        <a href="#"><i class="bi bi-cash-stack"></i> Payments</a>
        <a href="#"><i class="bi bi-bar-chart"></i> Reports</a>
        <a href="#"><i class="bi bi-gear"></i> Settings</a>
        <a href="#"><i class="bi bi-box-arrow-right"></i> Logout</a>

    </div> -->








<div class="container-fluid py-4">

    <!-- Welcome Section -->
    <div class="row mb-4">

        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-primary text-white">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <div>
                        <h2>Welcome <?= $userdata['username'];?> 👋</h2>
                        <p class="mb-0">Manage your subscriptions and payments easily.</p>
                    </div>

                    <div>
                        <button class="btn btn-light text-primary fw-bold">
                            Upgrade Plan
                        </button>
                    </div>

                </div>

            </div>
        </div>

    </div>


    <!-- Stats Cards -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6>Current Plan</h6>
                <h3>Premium</h3>
                <span class="badge bg-success">Active</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6>Next Billing Date</h6>
                <h3>25 May 2026</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6>Total Payments</h6>
                <h3>$499</h3>
            </div>
        </div>

    </div>


    <!-- Subscription Details -->
    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 p-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>My Subscription</h5>
                    <span class="badge bg-success">Running</span>
                </div>

                <table class="table align-middle">

                    <tr>
                        <th>Plan Name</th>
                        <td>Premium Monthly</td>
                    </tr>

                    <tr>
                        <th>Start Date</th>
                        <td>01 May 2026</td>
                    </tr>

                    <tr>
                        <th>Expiry Date</th>
                        <td>01 June 2026</td>
                    </tr>

                    <tr>
                        <th>Payment Status</th>
                        <td><span class="badge bg-success">Paid</span></td>
                    </tr>

                </table>

                <button class="btn btn-danger mt-3">
                    Cancel Subscription
                </button>

            </div>

        </div>


        <!-- Quick Actions -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="mb-3">Quick Actions</h5>

                <div class="d-grid gap-3">
                    <button class="btn btn-primary">Renew Subscription</button>
                    <button class="btn btn-outline-primary">Download Invoice</button>
                    <button class="btn btn-outline-dark">Update Profile</button>
                </div>

            </div>


            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="mb-3">Support</h5>
                <p>Email: support@example.com</p>
                <p>Phone: +880 123456789</p>
            </div>

        </div>

    </div>

</div>
</body>
</html>