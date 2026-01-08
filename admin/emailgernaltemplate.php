
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>~projectName~</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f6f9f7;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 650px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .header {
            background-color: #0a4c3f;
            color: #fff;
            text-align: center;
            padding: 25px;
        }
        .header img {
            width: 150px;
            height: auto;
        }
        .content {
            padding: 30px;
            color: #333;
            text-align: center;
        }
        .content h2 {
            color: #0a4c3f;
            margin-bottom: 15px;
        }
        .content p {
            font-size: 16px;
            line-height: 1.6;
        }
        .emailbutton {
            display: inline-block;
            margin-top: 25px;
            background-color: #0a4c3f;
            color: #fff !important;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .footer {
            background-color: #e8f5e9;
            color: #333;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }
        .footer a {
            color: #0a4c3f;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="~systemlogo~" alt="Logo">
        </div>

       <!-- Content -->
        <div class="content">
                ~emailBody~
            <a href="~root_url~" class="emailbutton" style="color: white;">Login</a>
        </div>


        <!-- Footer -->
        <div class="footer">
            <!-- <p>Need help? Contact us at <a href="mailto:~supportEmail~">~supportEmail~</a></p> -->
            <p>&copy; <?=date('Y')?> ~projectName~. All Rights Reserved.</p>
        </div>
    </div>
</body>
</html>
