{{-- filepath: c:\Users\Sam\Desktop\PatientCare-Updated-main - Final\resources\views\emails\password-reset.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f4f4f4; }
        .container { max-width: 600px; margin: 20px auto; background: white; }
        .header { background: #007bff; color: white; padding: 30px 20px; text-align: center; }
        .content { padding: 30px; }
        .credentials-box { 
            background: #f8f9fa; 
            border-left: 4px solid #007bff; 
            padding: 20px; 
            margin: 20px 0; 
            border-radius: 5px;
        }
        .credential-item { 
            margin: 15px 0; 
            padding: 10px;
            background: white;
            border-radius: 3px;
        }
        .credential-label { 
            color: #6c757d; 
            font-size: 12px; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-bottom: 5px;
        }
        .credential-value { 
            font-size: 16px; 
            font-weight: bold; 
            color: #007bff;
            font-family: 'Courier New', monospace;
            background: #e9ecef;
            padding: 8px 12px;
            border-radius: 3px;
            display: inline-block;
        }
        .alert-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer { 
            text-align: center; 
            color: #6c757d; 
            font-size: 12px; 
            padding: 20px;
            background: #f8f9fa;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0;">🔐 Password Reset Notification</h2>
        </div>
        
        <div class="content">
            <p>Dear <strong>{{ $patientName }}</strong>,</p>
            
            <p>Your password has been reset by our admission staff. Below are your updated login credentials for the PatientCare System:</p>
            
            <div class="credentials-box">
                <div class="credential-item">
                    <div class="credential-label">Login Email (Username)</div>
                    <div class="credential-value">{{ $loginEmail }}</div>
                </div>
                
                <div class="credential-item">
                    <div class="credential-label">New Password</div>
                    <div class="credential-value">{{ $newPassword }}</div>
                </div>
            </div>
            
            <div class="alert-box">
                <strong>⚠️ Important Security Notice:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Please log in and change this password immediately</li>
                    <li>Do not share your credentials with anyone</li>
                    <li>If you did not request this reset, contact support immediately</li>
                </ul>
            </div>
            
            <p style="margin-top: 30px;">If you have any questions or concerns, please don't hesitate to contact our support team.</p>
            
            <p style="margin-top: 30px;">
                Best regards,<br>
                <strong>PatientCare System Team</strong>
            </p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} PatientCare System. All rights reserved.</p>
            <p style="color: #999; font-size: 11px;">This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>