<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Subscription Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            
        }
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 56px; /* height of navbar */
            left: 0;
            width: 220px;
            background-color: #f8f9fa;
            padding-top: 20px;
            overflow-y: auto;
        }
        .content {
            margin-top: 56px; /* height of navbar */
            margin-left: 220px; /* width of sidebar */
            padding: 20px;
            height: calc(100vh - 56px);
            overflow-y: auto;
        }
    </style>
</head>
