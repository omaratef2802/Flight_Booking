<?php
$pageTitle = 'Complete Your Booking | FlightGo';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Complete your FlightGo booking using our demo checkout. No real payment is processed.">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/payment.css">
  <link rel="stylesheet" href="../css/flightgo-refresh.css">
  <link rel="stylesheet" href="../css/payment-checkout.css">
</head>
<body>
<header class="site-header">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="index.html" aria-label="FlightGo home">
        <img src="../assets/flightgo-logo.svg" alt="FlightGo">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fa-solid fa-bars"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarMenu">
        <div class="navbar-nav mx-auto">
          <a class="nav-link" href="index.html">Home</a>
          <a class="nav-link" href="destination.html">Destinations</a>
          <a class="nav-link" href="offers.html">Offers</a>
          <a class="nav-link" href="profile.html">Profile</a>
          <a class="nav-link" href="contact.html">Contact</a>
        </div>
        <div class="nav-actions">
          <button id="auth-btn" type="button" class="login-btn">Login</button>
          <button id="theme-toggle" type="button" aria-label="Switch to dark mode"><i class="fa-solid fa-moon"></i></button>
        </div>
      </div>
    </div>
  </nav>
</header>

<main class="checkout-page">
  <div class="checkout-container">
    <div class="checkout-heading">
      <div>
        <span class="checkout-eyebrow"><i class="fa-solid fa-lock"></i> DEMO SECURE CHECKOUT</span>
        <h1>Complete your booking</h1>
        <p>Review your passenger details and choose how you want to complete this demo payment.</p>
      </div>
      <div class="checkout-steps" aria-label="Booking progress">
        <span class="step done"><i class="fa-solid fa-check"></i> Flight</span>
        <span class="step active"><i class="fa-regular fa-credit-card"></i> Payment</span>
        <span class="step"><i class="fa-regular fa-circle-check"></i> Confirmation</span>
      </div>
    </div>

    <div class="checkout-layout">
      <div class="checkout-main">
        <section class="checkout-card passenger-infor">
          <div class="section-heading">
            <span class="section-icon"><i class="fa-regular fa-user"></i></span>
            <div>
              <h2>Passenger information</h2>
              <p>Make sure these details match the passenger's travel document.</p>
            </div>
          </div>

          <form class="form" id="passenger-form" novalidate>
            <div class="passenger-grid">
              <div class="field">
                <label for="first_name">First name <span>*</span></label>
                <input type="text" id="first_name" placeholder="Enter first name" autocomplete="given-name" required minlength="2">
              </div>
              <div class="field">
                <label for="last_name">Last name <span>*</span></label>
                <input type="text" id="last_name" placeholder="Enter last name" autocomplete="family-name" required minlength="2">
              </div>
              <div class="field">
                <label for="email">Email address <span>*</span></label>
                <input type="email" id="email" placeholder="name@example.com" autocomplete="email" required>
              </div>
              <div class="field">
                <label for="phone">Phone number <span>*</span></label>
                <input type="tel" id="phone" placeholder="+20 100 000 0000" autocomplete="tel" required minlength="8">
              </div>
              <div class="field field-full">
                <label for="nationality">Nationality <span>*</span></label>
                <input type="text" id="nationality" placeholder="Enter nationality" autocomplete="country-name" required minlength="2">
              </div>
            </div>
          </form>
        </section>

        <section class="checkout-card payment_method">
          <div class="section-heading">
            <span class="section-icon"><i class="fa-regular fa-credit-card"></i></span>
            <div>
              <h2>Payment method</h2>
              <p>Select a method for the simulated transaction.</p>
            </div>
          </div>

          <div class="cards payment-options">
            <div class="card-one payment-option">
              <input type="radio" id="card" name="payment" value="card">
              <label for="card"><i class="fa-regular fa-credit-card"></i><span>Credit / Debit Card</span><small>Demo card details</small></label>
            </div>
            <div class="card-two payment-option">
              <input type="radio" id="bank" name="payment" value="bank">
              <label for="bank"><i class="fa-solid fa-building-columns"></i><span>Bank transfer</span><small>Simulated only</small></label>
            </div>
            <div class="card-three payment-option">
              <input type="radio" id="wallet" name="payment" value="wallet">
              <label for="wallet"><i class="fa-solid fa-wallet"></i><span>Digital wallet</span><small>Simulated only</small></label>
            </div>
          </div>

          <div class="payment-fields">
            <div class="demo-payment-note">
              <i class="fa-solid fa-shield-halved"></i>
              <div>
                <strong>Demo payment — no real money is taken</strong>
                <p>This project does not use a payment gateway. Use fictional card information only. Card details stay in your browser and are never sent to the server or stored.</p>
              </div>
            </div>

            <div class="card-details" id="card-details" hidden>
              <div class="card-details-heading">
                <h3>Card details</h3>
                <span><i class="fa-brands fa-cc-visa"></i> <i class="fa-brands fa-cc-mastercard"></i></span>
              </div>
              <div class="demo-card-warning"><i class="fa-solid fa-circle-info"></i><span>For demonstration only. Do not enter a real credit or debit card.</span></div>
              <div class="field">
                <label for="cardholder-name">Name on card <span>*</span></label>
                <input id="cardholder-name" type="text" placeholder="Cardholder name" autocomplete="off" maxlength="60" required>
              </div>
              <div class="field">
                <label for="card-number">Card number <span>*</span></label>
                <div class="input-with-icon">
                  <i class="fa-regular fa-credit-card"></i>
                  <input id="card-number" type="text" inputmode="numeric" placeholder="1234 5678 9012 3456" autocomplete="off" maxlength="19" required>
                </div>
              </div>
              <div class="card-bottom">
                <div class="field">
                  <label for="card-expiry">Expiry date <span>*</span></label>
                  <input id="card-expiry" type="text" inputmode="numeric" placeholder="MM/YY" autocomplete="off" maxlength="5" required>
                </div>
                <div class="field">
                  <label for="card-cvv">Security code <span>*</span></label>
                  <input id="card-cvv" type="password" inputmode="numeric" placeholder="CVV" autocomplete="off" maxlength="4" required>
                </div>
              </div>
              <small class="card-data-note"><i class="fa-solid fa-lock"></i> Card information is used only for front-end validation. It is not submitted to PHP/API.</small>
            </div>
          </div>
        </section>
      </div>

      <aside class="order-summary checkout-card">
        <div class="summary-title">
          <div>
            <span class="checkout-eyebrow">YOUR TRIP</span>
            <h2>Booking summary</h2>
          </div>
          <i class="fa-solid fa-plane-departure"></i>
        </div>
        <div class="summary-details">
          <div class="summary-loading"><i class="fa-solid fa-circle-notch fa-spin"></i> Loading flight details...</div>
        </div>
        <div class="pricing-details"></div>
        <div class="demo-total-note"><i class="fa-solid fa-circle-info"></i> The displayed amount is recorded as paid in this demo only. No bank or card is charged.</div>
        <div class="payment-alert" role="status" aria-live="polite"></div>
        <button class="confirm-btn" type="button" disabled><i class="fa-solid fa-lock"></i> Confirm demo payment</button>
        <p class="terms">By continuing, you confirm that the passenger information is correct. This is a simulated transaction.</p>
        <div class="checkout-trust"><i class="fa-solid fa-shield-halved"></i> Demo environment · No payment gateway</div>
      </aside>
    </div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="module" src="../js/payment.js"></script>
<script src="../js/navbar.js"></script>
</body>
</html>
