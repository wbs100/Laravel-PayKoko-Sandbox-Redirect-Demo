<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Review | PayKoko</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fade-in {
            animation: fadeInUp 0.7s ease-in-out forwards;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-gray-800 to-black text-gray-200">

    <div class="fade-in bg-white/10 backdrop-blur-xl shadow-2xl rounded-2xl p-8 w-full max-w-2xl border border-gray-700">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white tracking-wide">Review Your Order</h1>
            <p class="text-gray-400 text-sm mt-2">Please confirm your details before continuing to PayKoko</p>
        </div>

        {{-- Customer Details --}}
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-blue-400 mb-3 border-b border-gray-700 pb-1">Customer Information</h2>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <p><span class="text-gray-400">First Name:</span> {{ $formData['_firstName'] }}</p>
                <p><span class="text-gray-400">Last Name:</span> {{ $formData['_lastName'] }}</p>
                <p><span class="text-gray-400">Email:</span> {{ $formData['_email'] }}</p>
                <p><span class="text-gray-400">Mobile:</span> {{ $formData['_mobileNo'] }}</p>
            </div>
        </div>

        {{-- Order Details --}}
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-blue-400 mb-3 border-b border-gray-700 pb-1">Order Details</h2>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <p><span class="text-gray-400">Order ID:</span> {{ $formData['_orderId'] }}</p>
                <p><span class="text-gray-400">Reference:</span> {{ $formData['_reference'] }}</p>
                <p><span class="text-gray-400">Description:</span> {{ $formData['_description'] }}</p>
                <p><span class="text-gray-400">Currency:</span> {{ $formData['_currency'] }}</p>
            </div>
            <div class="text-center mt-4">
                <p class="text-xl font-semibold text-white">Total:
                    <span class="text-blue-400">Rs. {{ number_format($formData['_amount'], 2) }}</span>
                </p>
            </div>
        </div>

        {{-- 💳 Gateway Credentials --}}
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-green-400 mb-3 border-b border-gray-700 pb-1">Gateway Credentials for Payment</h2>
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between bg-white/5 px-4 py-2 rounded-lg border border-gray-700">
                    <span class="text-gray-300">Mobile - 765283630</span>
                    <button onclick="copyText('765283630')" class="text-xs bg-gray-700 hover:bg-gray-600 text-white px-2 py-1 rounded transition">Copy</button>
                </div>
                <div class="flex items-center justify-between bg-white/5 px-4 py-2 rounded-lg border border-gray-700">
                    <span class="text-gray-300">Password - Madhu@123</span>
                    <button onclick="copyText('Madhu@123')" class="text-xs bg-gray-700 hover:bg-gray-600 text-white px-2 py-1 rounded transition">Copy</button>
                </div>
            </div>
            <p class="text-gray-500 text-xs mt-2 italic">Use these credentials in the PayKoko sandbox login screen.</p>
        </div>

        {{-- Payment Form --}}
        <form action="{{ $url }}" method="POST" id="paykoko_form">
            @foreach ($formData as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach

            <div class="text-center mt-6 space-y-4">
                <button id="submit_paykoko_form"
                    type="submit"
                    class="w-full bg-gradient-to-r from-indigo-500 via-blue-600 to-cyan-500 text-white py-3 rounded-xl font-semibold text-lg hover:scale-105 hover:shadow-[0_0_15px_rgba(37,99,235,0.6)] transition duration-300">
                    💳 Pay Now with PayKoko
                </button>

                <a href="https://dragonsof.com/"
                   target="_blank"
                   class="inline-block w-full text-center bg-gradient-to-r from-purple-600 via-pink-600 to-red-500 hover:from-purple-500 hover:to-red-400 py-3 rounded-xl text-white font-medium tracking-wide shadow-lg hover:shadow-[0_0_15px_rgba(236,72,153,0.6)] transition duration-300">
                    🧠 Visit Developer (Dragonsof)
                </a>

                <a href="{{ $formData['_cancelUrl'] }}"
                   class="block mt-2 text-gray-400 text-xs hover:text-gray-300">
                    Cancel and Return
                </a>
            </div>
        </form>
    </div>

    <script>
        function copyText(text) {
            navigator.clipboard.writeText(text);
            alert("Copied: " + text);
        }
    </script>

</body>
</html>
