<!DOCTYPE html>
<html>
<head>
    <title>Stripe Payment - Designer Choices</title>
</head>
<body>
    <h2>Checkout</h2>

    @if (session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('charge') }}" method="POST">
        @csrf
        <input type="hidden" name="amount" value="100"> <!-- amount in USD -->
        <script
            src="https://checkout.stripe.com/checkout.js"
            class="stripe-button"
            data-key="{{ env('STRIPE_KEY') }}"
            data-amount="10000"
            data-name="Designer Choices"
            data-description="Eco Store Payment"
            data-currency="usd">
        </script>
    </form>
</body>
</html>
