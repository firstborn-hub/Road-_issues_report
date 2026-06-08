<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications Center</title>
<link rel="stylesheet" href="notifications.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>🔔 Notifications Center</h1>
        <button id="clearBtn">Clear All</button>
    </div>

    <div class="notification unread">

        <div class="icon">🚧</div>

        <div class="content">
            <h3>New Road Issue Reported</h3>
            <p>Pothole reported at Ubungo Bus Terminal.</p>
            <span>2 minutes ago</span>
        </div>

    </div>

    <div class="notification">

        <div class="icon">👷</div>

        <div class="content">
            <h3>Issue Assigned</h3>
            <p>Streetlight issue assigned to maintenance officer.</p>
            <span>10 minutes ago</span>
        </div>

    </div>

    <div class="notification">

        <div class="icon">✅</div>

        <div class="content">
            <h3>Issue Resolved</h3>
            <p>Drainage issue at Kariakoo resolved successfully.</p>
            <span>1 hour ago</span>
        </div>

    </div>

    <div class="notification">

        <div class="icon">👤</div>

        <div class="content">
            <h3>New User Registered</h3>
            <p>A new citizen account has been created.</p>
            <span>Today</span>
        </div>

    </div>

</div>

<script src="notifications.js"></script>

</body>
</html>