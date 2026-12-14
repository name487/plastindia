<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verified – {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #f1f8e9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 48px 40px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            box-shadow: 0 8px 32px rgba(46, 125, 50, 0.12);
        }
        .icon-wrap {
            width: 80px;
            height: 80px;
            background: #e8f5e9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }
        .icon-wrap svg {
            width: 44px;
            height: 44px;
            color: #2E7D32;
        }
        .brand {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #2E7D32;
            margin-bottom: 12px;
        }
        h1 {
            font-size: 26px;
            font-weight: 700;
            color: #1b1b1b;
            margin-bottom: 12px;
        }
        p {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 8px;
        }
        .name {
            font-weight: 600;
            color: #2E7D32;
        }
        .divider {
            height: 1px;
            background: #f0f0f0;
            margin: 28px 0;
        }
        .steps {
            text-align: left;
            background: #f9fbe7;
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 28px;
        }
        .steps p {
            font-size: 14px;
            color: #555;
            margin-bottom: 0;
        }
        .steps strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #2E7D32;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 8px;
        }
        .step-num {
            min-width: 22px;
            height: 22px;
            background: #2E7D32;
            color: #fff;
            border-radius: 50%;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }
        .footer-note {
            font-size: 13px;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-wrap">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
            </svg>
        </div>

        <div class="brand">{{ config('app.name') }}</div>
        <h1>Email Verified!</h1>
        <p>Hi <span class="name">{{ $user->name }}</span>, your account has been activated successfully.</p>
        <p>You can now open the app and sign in with your credentials.</p>

        <div class="divider"></div>

        <div class="steps">
            <strong>Next Steps</strong>
            <div class="step-item">
                <div class="step-num">1</div>
                <p>Open the <strong>{{ config('app.name') }}</strong> app on your phone.</p>
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                <p>Tap <strong>Sign In</strong> and enter your registered email and password.</p>
            </div>
            <div class="step-item">
                <div class="step-num">3</div>
                <p>Start browsing and placing orders!</p>
            </div>
        </div>

        <p class="footer-note">This page can be safely closed.</p>
    </div>
</body>
</html>
