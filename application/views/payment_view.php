<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Payment Form</title>
  <link href="https://jsdelivr.net" rel="stylesheet" />
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h4 class="mb-3">Payment Details</h4>

            <form class="needs-validation" novalidate>
              <div class="mb-3">
                <label for="cardName" class="form-label">Name on card</label>
                <input type="text" class="form-control" id="cardName" placeholder="Full name as displayed on card" required />
                <div class="invalid-feedback">Name on card is required.</div>
              </div>

              <div class="mb-3">
                <label for="cardNumber" class="form-label">Card number</label>
                <input type="text" class="form-control" id="cardNumber" inputmode="numeric" pattern="[0-9\s]{13,19}" placeholder="1234 5678 9012 3456" required />
                <div class="invalid-feedback">Enter a valid card number.</div>
              </div>

              <div class="row g-3 mb-4">
                <div class="col-6">
                  <label for="cardExpiry" class="form-label">Expiration (MM/YY)</label>
                  <input type="text" class="form-control" id="cardExpiry" pattern="(0[1-9]|1[0-2])\/[0-9]{2}" placeholder="MM/YY" required />
                  <div class="invalid-feedback">Use MM/YY format.</div>
                </div>
                <div class="col-6">
                  <label for="cardCvv" class="form-label">CVV</label>
                  <input type="text" class="form-control" id="cardCvv" inputmode="numeric" pattern="[0-9]{3,4}" placeholder="123" required />
                  <div class="invalid-feedback">Security code required.</div>
                </div>
              </div>

              <button class="btn btn-primary w-100 py-2" type="submit">Pay ₹1,499.00</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

 
</body>
</html>
