<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout</title>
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
        .checkout-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(20, 50, 90, 0.12);
            overflow: hidden;
        }
        .card-header {
            background: #3399cc;
            color: #fff;
            padding: 20px 24px;
        }
        .card-header .store { font-size: 14px; opacity: .85; }
        .card-header .title { font-size: 20px; font-weight: 600; margin-top: 2px; }
        .card-body { padding: 24px; }
        .row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eef1f5;
            font-size: 14px;
        }
        .row span:first-child { color: #6b7a8c; }
        .row span:last-child { font-weight: 500; word-break: break-all; text-align: right; }
        .total {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin: 20px 0 22px;
        }
        .total .label { font-size: 15px; color: #6b7a8c; }
        .total .amount { font-size: 32px; font-weight: 700; color: #1f2d3d; }
        #pay-btn {
            width: 100%;
            padding: 14px;
            border: 0;
            border-radius: 8px;
            background: #3399cc;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s, transform .1s;
        }
        #pay-btn:hover { background: #2a86b6; }
        #pay-btn:active { transform: scale(.98); }
        #pay-btn:disabled { background: #a9cde0; cursor: not-allowed; }
        .secure {
            margin-top: 16px;
            text-align: center;
            font-size: 12px;
            color: #8a97a6;
        }
        #verify-form { display: none; }
    </style>
</head>
<body>
    <div class="checkout-card">
        <div class="card-header">
            <div class="store"><?= html_escape($name) ?></div>
            <div class="title">Secure Checkout</div>
        </div>

        <div class="card-body">
            <div class="row">
                <span>Description</span>
                <span><?= html_escape($desc) ?></span>
            </div>
            <div class="row">
                <span>Order ID</span>
                <span><?= html_escape($order_id) ?></span>
            </div>

            <div class="total">
                <span class="label">Total payable</span>
                <span class="amount">₹<?= number_format($amount / 100, 2) ?></span>
            </div>

            <button id="pay-btn">Pay Now</button>

            <div class="secure">🔒 Payments are processed securely by Razorpay</div>
        </div>
    </div>

    <form id="verify-form" action="<?= site_url('payment/verify') ?>" method="post">
        <?php if ($this->config->item('csrf_protection') === TRUE): ?>
            <input type="hidden"
                   name="<?= $this->security->get_csrf_token_name() ?>"
                   value="<?= $this->security->get_csrf_hash() ?>">
        <?php endif; ?>
        <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
        <input type="hidden" name="razorpay_order_id"   id="rzp_order_id">
        <input type="hidden" name="razorpay_signature"  id="rzp_signature">
    </form>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var payBtn = document.getElementById('pay-btn');

        var options = {
            key: "<?= html_escape($key_id) ?>",
            amount: "<?= (int) $amount ?>",
            currency: "<?= html_escape($currency) ?>",
            name: "<?= html_escape($name) ?>",
            description: "<?= html_escape($desc) ?>",
            order_id: "<?= html_escape($order_id) ?>",
            handler: function (response) {
                payBtn.disabled = true;
                payBtn.textContent = 'Verifying payment...';
                document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
                document.getElementById('rzp_order_id').value   = response.razorpay_order_id;
                document.getElementById('rzp_signature').value  = response.razorpay_signature;
                document.getElementById('verify-form').submit();
            },
            modal: {
                // Re-enable the button if the customer closes the popup
                ondismiss: function () {
                    payBtn.disabled = false;
                    payBtn.textContent = 'Pay Now';
                }
            },
            theme: { color: "#3399cc" }
        };
        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function (r) { alert(r.error.description); });
        payBtn.onclick = function (e) { rzp.open(); e.preventDefault(); };
    </script>
</body>
</html>