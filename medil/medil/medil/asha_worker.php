<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Video Call - Nearby Asha Workers</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .worker-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 15px;
            margin-bottom: 20px;
            background-color: #ffffff;
        }
        .worker-card h5 {
            margin: 0;
            color: #343a40;
        }
        .worker-card p {
            margin: 5px 0;
            color: #6c757d;
        }
        .video-call-btn {
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .video-call-btn:hover {
            background-color: #218838;
        }
        .container {
            margin-top: 50px;
        }
    </style>
</head>
<body>
<?php //include("navbr.php");?>
<div class="container">
    <h1 class="text-primary mb-4">Emergency Video Call</h1>
    <p class="text-muted mb-4">Select a nearby Asha worker to start an emergency video call.</p>

    <div class="worker-card">
        <h5>Worker Name: Seema Patil</h5>
        <p>Location: Village A</p>
        <p>Contact: +91 9876543210</p>
        <button class="openVideoChat video-call-btn" onclick="startCall('Seema Patil')">Start Video Call</button>
    </div>

    <div class="worker-card">
        <h5>Worker Name: Anjali Kulkarni</h5>
        <p>Location: Village B</p>
        <p>Contact: +91 9876543222</p>
        <button class="openVideoChat video-call-btn" onclick="startCall('Anjali Kulkarni')">Start Video Call</button>
    </div>

    <div class="worker-card">
        <h5>Worker Name: Meena Sharma</h5>
        <p>Location: Village C</p>
        <p>Contact: +91 9876543233</p>
        <button class="openVideoChat video-call-btn" onclick="startCall('Meena Sharma')">Start Video Call</button>
    </div>
</div>
<a id="videoChatLink" class="nav-link" href="/medical/videochat2.html" style="display: none;">Video Calling</a>

<script>
    function startCall(workerName) {
        alert('Starting video call with ' + workerName + '. This is a placeholder.');
        // Implement actual video call logic here using WebRTC or an API like Twilio
    }

    const buttons = document.querySelectorAll('.openVideoChat');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
        // Simulate a click on the hidden link
        document.getElementById('videoChatLink').click();
      });
    });

</script>
<?php include("footer.php");?>
</body>
</html>
