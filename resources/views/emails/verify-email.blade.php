<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #333;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .greeting {
            color: #666;
            font-size: 16px;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .verify-button {
            display: inline-block;
            background-color: #007bff;
            color: #ffffff;
            padding: 12px 30px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            margin: 20px 0;
        }
        .verify-button:hover {
            background-color: #0056b3;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .footer {
            border-top: 1px solid #eee;
            margin-top: 30px;
            padding-top: 20px;
            font-size: 14px;
            color: #999;
        }
        .footer-text {
            margin-bottom: 10px;
        }
        .link-text {
            color: #666;
            font-size: 14px;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name') }}</h1>
            <p style="color: #999; margin: 0;">Email Verification Required</p>
        </div>

        <p class="greeting">Hi {{ $user->name }},</p>

        <p class="greeting">
            Thank you for signing up! To complete your registration, please verify your email address by clicking the button below.
        </p>

        <div class="button-container">
            <a href="{{ $verificationUrl }}" class="verify-button">Verify Email Address</a>
        </div>

        <p class="greeting">
            Or, copy and paste this link in your browser:
        </p>

        <p class="link-text">{{ $verificationUrl }}</p>

        <p class="greeting">
            This verification link expires in 24 hours.
        </p>

        <div class="footer">
            <p class="footer-text">
                If you did not create an account, no further action is required.
            </p>
            <p class="footer-text">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
