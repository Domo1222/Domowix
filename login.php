<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Domowix Pay - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #004643;
        }

        .login-container {
            background-color: white;
            border-radius: 2.5rem 2.5rem 0 0;
        }
    </style>
</head>

<body class="h-screen flex flex-col">

    <div class="flex-1 flex flex-col items-center justify-center text-white p-6">
        <h1 class="text-5xl font-extrabold italic tracking-tighter">Domowix</h1>
        <p class="text-teal-200 mt-2">Your Trusted Digital Wallet</p>
    </div>

    <div class="login-container p-10 h-3/5 shadow-2xl flex flex-col justify-between">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Welcome Back</h2>
            <p class="text-gray-500 mb-8">Please login to your account</p>

            <form action="auth.php" method="POST" class="space-y-6">
                <div class="relative">
                    <label class="text-xs font-bold text-teal-700 uppercase">Mobile Number</label>
                    <input type="text" name="mobile_number" placeholder="09xxxxxxxxx"
                        class="w-full border-b-2 border-gray-200 py-3 outline-none focus:border-teal-600 transition-colors text-lg"
                        required>
                </div>

                <div class="relative">
                    <label class="text-xs font-bold text-teal-700 uppercase">4-Digit MPIN</label>
                    <input type="password" name="mpin" maxlength="4" placeholder="****"
                        class="w-full border-b-2 border-gray-200 py-3 outline-none focus:border-teal-600 transition-colors text-lg tracking-widest"
                        required>
                </div>

                <button type="submit"
                    class="w-full bg-teal-700 text-white py-4 rounded-2xl font-bold text-lg shadow-lg hover:bg-teal-800 active:scale-95 transition-all mt-4">
                    LOGIN
                </button>
            </form>
        </div>

        <div class="text-center pb-6">
            <p class="text-gray-500">
                Wala pang account?
                <a href="register.php" class="text-teal-700 font-bold hover:underline">Mag-Register Dito</a>
            </p>
        </div>
    </div>

</body>

</html>