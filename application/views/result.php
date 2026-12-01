<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $success ? 'Payment Successful' : 'Payment Failed' ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #e8f1fb 0%, #f6f8fc 100%);
            color: #1f2d3d;
        }
        .result-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(20, 50, 90, 0.12);
            padding: 36px 28px 28px;
            text-align: center;
            border-top: 6px solid <?= $success ? '#28a745' : '#dc3545' ?>;
        }
        .icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            color: #fff;
            background: <?= $success ? '#28a745' : '#dc3545' ?>;
            animation: pop .45s ease-out;
        }
        @keyframes pop {
            0%   { transform: scale(.4); opacity: 0; }
            70%  { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); }
        }
        h1 { margin: 0 0 8px; font-size: 24px; }
        .sub { margin: 0 0 22px; color: #6b7a8c; font-size: 14px; }
        .message {
            background: #f6f8fb;
            border-radius: 8px;
            padding: 14px 16px;
            font-size: 14px;
            line-height: 1.6;
            color: #33414f;
            word-break: break-word;
            text-align: left;
        }
        .actions { margin-top: 24px; display: flex; gap: 10px; flex-wrap: wrap; }
        .btn {
            flex: 1;
            min-width: 140px;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            border: 0;
            transition: background .2s;
        }
        .btn-primary { background: #3399cc; color: #fff; }
        .btn-primary:hover { background: #2a86b6; }
        .btn-light { background: #eef1f5; color: #33414f; }
        .btn-light:hover { background: #e2e7ee; }
        @media print {
            body { background: #fff; }
            .actions { display: none; }
            .result-card { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="result-card">
        <div class="icon"><?= $success ? '&#10003;' : '&#10005;' ?></div>

        <h1><b><?= $success ? 'Payment Successful' : 'Payment Failed' ?></b></h1>
        <p class="sub">
            <?= $success
                ? 'Thank you! Your payment has been received.'
                : 'Something went wrong. No payment was confirmed.' ?>
        </p>

        <div class="message"><?= $message ?></div>

        <div class="actions">
            <?php if ($success): ?>
                <a class="btn btn-primary" href="<?= base_url('home/dashboard') ?>">Back to Home</a>
                <!-- <button class="btn btn-light" onclick="window.print()">Print Receipt</button> -->
            <?php else: ?>
                <a class="btn btn-primary" href="<?= site_url('payment') ?>">Try Again</a>
                <a class="btn btn-light" href="<?= base_url('home/dashboard') ?>">Back to Home</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>