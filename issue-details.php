<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Issue Details</title>
<link rel="stylesheet" href="issue-details.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Road Issue Details</h1>
        <span class="status">In Progress</span>
    </div>

    <div class="issue-image">
        <img src="road.jpg" alt="Road Issue">
    </div>

    <div class="details-grid">

        <div class="detail-card">
            <h3>Issue Title</h3>
            <p>Large Pothole on Main Road</p>
        </div>

        <div class="detail-card">
            <h3>Category</h3>
            <p>Pothole</p>
        </div>

        <div class="detail-card">
            <h3>Location</h3>
            <p>Ubungo Bus Terminal</p>
        </div>

        <div class="detail-card">
            <h3>Date Reported</h3>
            <p>03 June 2026</p>
        </div>

    </div>

    <div class="description">

        <h2>Description</h2>

        <p>
            A large pothole has developed in the middle
            of the road causing traffic congestion and
            posing risks to motorists and pedestrians.
        </p>

    </div>

    <div class="coordinates">

        <h2>GPS Coordinates</h2>

        <p>Latitude: -6.7924</p>
        <p>Longitude: 39.2083</p>

    </div>

    <div class="timeline">

        <h2>Issue Progress</h2>

        <div class="step active">
            Issue Reported
        </div>

        <div class="step active">
            Assigned to Officer
        </div>

        <div class="step active">
            Under Maintenance
        </div>

        <div class="step">
            Resolved
        </div>

    </div>

    <div class="comments">

        <h2>Officer Comments</h2>

        <textarea placeholder="Write comment..."></textarea>

        <button>Add Comment</button>

    </div>

    <div class="actions">

        <button class="resolve">
            Mark as Resolved
        </button>

        <button class="download">
            Download Report
        </button>

    </div>

</div>

</body>
</html>