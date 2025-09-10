#for transfering
<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfer money</title>
</head>

<body>
    <div class="transfer-container">
        <h2>Transfer Funds</h2>
        <form method="POST" action="{{ route('customers.transfer', $customer->id) }}">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group
">
                <label for="amount">Amount to Transfer</label>
                <input type="number" id="amount" name="amount" step="0.01" required>
            </div>
            <button type="submit">Transfer</button>
            <a href="{{ route('customers.show', $customer->id) }}">Cancel</a
                </form>
    </div>

</body>

</html>