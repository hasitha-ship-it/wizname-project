<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Request</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f4f7;
            color: #51545e;
        }
        .email-wrapper {
            width: 100%;
            background-color: #f4f4f7;
            padding: 40px 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: #ffa41f;
            padding: 40px 30px;
            text-align: center;
        }
        .email-header img {
            max-width: 180px;
            height: auto;
            margin-bottom: 10px;
        }
        .email-body {
            padding: 40px 30px;
        }
        .email-body h1 {
            color: #333333;
            font-size: 24px;
            margin: 0 0 20px;
            font-weight: 600;
        }
        .email-body p {
            font-size: 16px;
            line-height: 1.6;
            margin: 0 0 20px;
            color: #51545e;
        }
        .btn-container {
            text-align: center;
            margin: 30px 0;
        }
        .btn-reset {
            display: inline-block;
            padding: 14px 40px;
            background: #ffa41f;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5);
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e8e8e8;
        }
        .email-footer p {
            margin: 5px 0;
            font-size: 13px;
            color: #999999;
        }
        .email-footer a {
            color: #667eea;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .email-body {
                padding: 30px 20px;
            }
            .email-header {
                padding: 30px 20px;
            }
            .btn-reset {
                display: block;
                padding: 14px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">
            <!-- Header with Logo -->
            <div class="email-header">
                <img src="{{ asset('images/wizname-logo.png') }}" alt="WizName Logo">
            </div>

            <!-- Email Body -->
            <div class="email-body">
                <h1>Password Reset Request</h1>
                
                <p>Hello,</p>
                
                <p>You are receiving this email because we received a password reset request for your account.</p>
                
                <div class="btn-container">
                    <a href="{{ $resetUrl }}" class="btn-reset">Reset Password</a>
                </div>
                
                <div class="info-box">
                    <p><strong>⏱️ Important:</strong> This password reset link will expire in 20 minutes.</p>
                </div>
                
                <!-- <p>If you did not request a password reset, no further action is required. Your account remains secure.</p>
                
                <p style="margin-top: 30px; font-size: 14px; color: #999;">
                    If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:
                </p>
                <p style="font-size: 12px; color: #999; word-break: break-all;">
                    {{ $resetUrl }}
                </p> -->
            </div>

            <!-- Footer -->
            <div class="email-footer">
                <p><strong>WizName</strong></p>
                <p>© {{ date('Y') }} WizName. All rights reserved.</p>
                <p>Need help? Contact us at <a href="mailto:support@wizname.com">support@wizname.com</a></p>
            </div>
        </div>
    </div>
</body>
</html>
