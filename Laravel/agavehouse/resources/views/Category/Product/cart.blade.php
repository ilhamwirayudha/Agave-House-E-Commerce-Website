<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div class="max-w-6xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Shopping Cart</h2>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 uppercase text-gray-600">
                    <tr>
                        <th class="p-4">Product</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">Quantity</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t">
                        <td class="p-4 flex items-center gap-3">
                            <span class="w-4 h-4 bg-green-500 rounded-full inline-block"></span>
                            Agave Titanota 'White Ice'
                        </td>
                        <td class="p-4">Rp 850,000</td>
                        <td class="p-4 flex items-center gap-2">
                            <button class="bg-gray-200 px-2 rounded">-</button>
                            <span>1</span>
                            <button class="bg-gray-200 px-2 rounded">+</button>
                        </td>
                        <td class="p-4">Rp 850,000</td>
                        <td class="p-4 text-red-500 cursor-pointer">🗑️</td>
                    </tr>
                    <tr class="border-t">
                        <td class="p-4 flex items-center gap-3">
                            <span class="w-4 h-4 bg-green-500 rounded-full inline-block"></span>
                            Agave Titanota 'Black & Blue'
                        </td>
                        <td class="p-4">Rp 750,000</td>
                        <td class="p-4 flex items-center gap-2">
                            <button class="bg-gray-200 px-2 rounded">-</button>
                            <span>1</span>
                            <button class="bg-gray-200 px-2 rounded">+</button>
                        </td>
                        <td class="p-4">Rp 750,000</td>
                        <td class="p-4 text-red-500 cursor-pointer">🗑️</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mt-10">
            <!-- Customer Info -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="font-semibold text-lg mb-4">Customer Information</h3>
                <form class="space-y-4">
                    <div>
                        <label class="block mb-1 text-sm font-medium">Full Name</label>
                        <input type="text" class="w-full border border-gray-300 rounded px-3 py-2" />
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium">Email</label>
                        <input type="email" class="w-full border border-gray-300 rounded px-3 py-2" />
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium">Shipping Address</label>
                        <textarea rows="3" class="w-full border border-gray-300 rounded px-3 py-2"></textarea>
                    </div>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="font-semibold text-lg mb-4">Order Summary</h3>
                <div class="flex justify-between py-2 border-b text-sm">
                    <span>Subtotal</span>
                    <span>Rp 1,600,000</span>
                </div>
                <div class="flex justify-between py-2 border-b text-sm">
                    <span>Shipping</span>
                    <span>Rp 50,000</span>
                </div>
                <div class="flex justify-between py-2 border-b text-sm">
                    <span>Tax (10%)</span>
                    <span>Rp 160,000</span>
                </div>
                <div class="flex justify-between py-4 text-md font-bold text-green-700">
                    <span>Total</span>
                    <span>Rp 1,810,000</span>
                </div>
                <button class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-500 transition">
                    Checkout
                </button>
            </div>
        </div>
    </div>

</body>

</html>
