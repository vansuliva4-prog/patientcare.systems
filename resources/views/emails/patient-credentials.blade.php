<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Patient Account Credentials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .header {
            background-color: #4a7aff;
            color: white;
            padding: 15px;
            border-radius: 5px 5px 0 0;
            margin: -20px -20px 20px;
            text-align: center;
        }
        .credentials {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #4a7aff;
            margin-bottom: 20px;
        }
        .credentials p {
            margin: 5px 0;
        }
        .footer {
            font-size: 12px;
            color: #777;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Patient Care System</h2>
        </div>
        
        <p>To whom it may concern</p>
        
        <p>A patient account has been created for <strong>{{ $patientName }}</strong>. Please find the account credentials below:</p>
        
        <div class="credentials">
            <p><strong>Email:</strong> {{ $email }}</p>
            <p><strong>Password:</strong> {{ $password }}</p>
        </div>
        
        <p>The patient can use these credentials to log in to the Patient Care System and view their medical information.</p>
        
        <p>Please keep this information secure and share it only with the patient.</p>
        
        <p>Thank you,<br>Patient Care Team</p>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>

        <a href=""></a>
    </div>
</body>
</html>
