<?php 
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Admin - DKU</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .contact-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .contact-info {
            margin-top: 20px;
            text-align: left;
            line-height: 1.8;
        }
        .info-item {
            margin-bottom: 15px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .info-item b { color: #002147; }
        .btn-home {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #002147;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="contact-container">
    <img src="log.jpg" alt="DKU Logo" style="width: 80px; margin-bottom: 10px;">
    <h2>Contact Us</h2>
    <p>✅ <b>To Claim or Return Items:</b> If you have found an item or wish to claim a lost item, please visit our office at the address below.</p>
        <p>⚠️ <b>To Update Information:</b> If you have already returned an item to its owner or noticed incorrect information in a post,<br> please call the admin immediately to have the record updated or removed.</p>

    <div class="contact-info">
        <div class="info-item">
            <b>📍 Office:</b> Property Management Office
        </div>
        <div class="info-item">
            <b>🏢 Building:</b> Main Administration Building
        </div>
        <div class="info-item">
            <b>🚪 Room No:</b> Room 104, Ground Floor
        </div>
        <div class="info-item">
            <b>📞 Phone:</b> <a href="tel:+251912345678">+251 912 345 678</a>
        </div>
        <div class="info-item">
            <b>📧 Email:</b> support@dku.edu.et
        </div>
    </div>

    <a href="index.php" class="btn-home">Back to Home</a>
</div>
</body>
</html>