<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SRIRMS Analytics</title>

<link rel="stylesheet" href="analytics-charts.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>

<div class="container">

    <h1>Road Issues Analytics</h1>

    <div class="cards">

        <div class="card">
            <h3>Total Reports</h3>
            <h2>1,248</h2>
        </div>

        <div class="card">
            <h3>Resolved</h3>
            <h2>932</h2>
        </div>

        <div class="card">
            <h3>Pending</h3>
            <h2>214</h2>
        </div>

        <div class="card">
            <h3>Critical</h3>
            <h2>102</h2>
        </div>

    </div>

    <div class="chart-container">
        <canvas id="pieChart"></canvas>
    </div>

    <div class="chart-container">
        <canvas id="barChart"></canvas>
    </div>

    <div class="chart-container">
        <canvas id="lineChart"></canvas>
    </div>

</div>

<script src="analytics-charts.js"></script>

</body>
</html>