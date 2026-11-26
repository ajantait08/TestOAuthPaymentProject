<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Checkout</title>
</head>
<body>
    <h2>Pay ₹<?= $amount / 100 ?></h2>
    <button id="pay-btn">Pay Now</button>

    <form id="verify-form" action="<?= site_url('verify') ?>" method="post">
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
        var options = {
            key: "<?= html_escape($key_id) ?>",
            amount: "<?= (int) $amount ?>",
            currency: "<?= html_escape($currency) ?>",
            name: "<?= html_escape($name) ?>",
            description: "<?= html_escape($desc) ?>",
            order_id: "<?= html_escape($order_id) ?>",
            handler: function (response) {
                document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
                document.getElementById('rzp_order_id').value   = response.razorpay_order_id;
                document.getElementById('rzp_signature').value  = response.razorpay_signature;
                document.getElementById('verify-form').submit();
            },
            theme: { color: "#3399cc" }
        };
        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function (r) { alert(r.error.description); });
        document.getElementById('pay-btn').onclick = function (e) { rzp.open(); e.preventDefault(); };
    </script>
</body>
</html>