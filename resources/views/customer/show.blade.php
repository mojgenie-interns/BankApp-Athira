//show customers
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js">
    </script>

</head>

<body class="bg-gray-100 p-6">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">Customer Details</h2>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Name:</label>
            <p class="text-gray-900">{{ $customer->name }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Email:</label>
            <p class="text-gray-900">{{ $customer->email }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Account Number:</label>
            <p class="text-gray-900">{{ $customer->account_number }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Balance:</label>
            <p class="text-gray-900">${{ number_format($customer->balance, 2) }}</p>
        </div>
        <a href="{{ route('customers.index') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Back to Customers</a>
    </div>
</body>

</html>