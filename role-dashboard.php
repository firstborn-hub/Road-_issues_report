<!DOCTYPE html>
<html>
<head>
<title>Role Selection Demo</title>
<link rel="stylesheet" href="roles.css">
</head>

<body>

<div class="container">

<h1>SRIRMS Access Control</h1>

<div class="roles">

<div class="role-card">
<h2>Citizen</h2>
<p>Report and track road issues.</p>
<button onclick="citizenAccess()">
Access Dashboard
</button>
</div>

<div class="role-card">
<h2>Officer</h2>
<p>Manage and update road issues.</p>
<button onclick="officerAccess()">
Access Dashboard
</button>
</div>

<div class="role-card">
<h2>Administrator</h2>
<p>Manage system resources.</p>
<button onclick="adminAccess()">
Access Dashboard
</button>
</div>

</div>

</div>

<script src="roles.js"></script>

</body>
</html>