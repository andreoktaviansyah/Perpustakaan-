<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Cakrawala Ilmu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="icon" href="{{ asset('img/logo.png') }}">

    <style>
        body {
            font-family: 'Inter', sans-serif;

            background: linear-gradient(135deg,
                    rgba(15, 157, 138, 0.15) 0%,
                    rgba(15, 157, 138, 0.10) 40%,
                    rgba(15, 157, 138, 0.06) 70%,
                    #ffffff 100%);

            background-attachment: fixed;
        }

        .startup-shadow {
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.07), 0 5px 15px -3px rgba(0, 0, 0, 0.04);
        }

        .input-focus {
            transition: all 0.2s ease-in-out;
        }

        .input-focus:focus-within {
            border-color: #0f9d8a;
            box-shadow: 0 0 0 3px rgba(15, 157, 138, 0.08);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 antialiased text-gray-800">

    <div
        class="w-full max-w-[900px] h-[560px] bg-white/90 backdrop-blur-sm rounded-[28px] overflow-hidden startup-shadow flex border border-white/50">

        <div class="w-full lg:w-[55%] p-10 flex flex-col justify-center">
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Selamat Datang Kembali</h2>
                <p class="text-gray-400 text-sm font-medium px-4 leading-relaxed">Masuk untuk mengelola koleksi buku
                    perpustakaan Anda.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 mx-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                    <i class="ri-checkbox-circle-line text-xl"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 mx-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3">
                    <i class="ri-error-warning-line text-xl"></i>
                    <span class="text-sm font-medium">{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-4 px-6" id="loginForm">
                @csrf
                <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                    <i class="ri-mail-line text-gray-400 text-lg"></i>
                    <input type="email" name="email" id="emailInput" placeholder="Email Address" required autofocus
                        class="w-full py-3.5 pl-3 bg-transparent outline-none text-gray-700 text-sm font-medium">
                </div>
                <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                    <i class="ri-lock-2-line text-gray-400 text-lg"></i>
                    <input id="password" type="password" name="password" placeholder="Password" required
                        class="w-full py-3.5 pl-3 bg-transparent outline-none text-gray-700 text-sm font-medium">
                    <button type="button" id="togglePassword" class="text-gray-400 hover:text-[#0f9d8a]"><i
                            class="ri-eye-off-line" id="eyeIcon"></i></button>
                </div>
                
                <!-- Remember Me -->
                <div class="flex items-center justify-between px-1">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" name="remember" 
                            class="w-4 h-4 text-[#0f9d8a] border-gray-300 rounded focus:ring-[#0f9d8a] focus:ring-2 cursor-pointer">
                        <span class="text-sm text-gray-600 font-medium group-hover:text-[#0f9d8a] transition-colors">Ingat Saya</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-[#0f9d8a] font-semibold hover:underline">Lupa Password?</a>
                </div>

                <button type="submit" id="loginBtn" class="w-full py-3.5 rounded-xl text-white font-bold text-sm 
                    bg-[#0f9d8a] hover:bg-[#0c7f70]
                    shadow-md hover:-translate-y-0.5 
                    transition-all duration-300 uppercase tracking-widest
                    disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                    <span id="btnText">Login</span>
                    <i class="ri-loader-4-line animate-spin hidden" id="btnLoader"></i>
                </button>
            </form>

            <p class="text-center text-base text-gray-400 mt-6 font-medium px-6">
                Belum memiliki akun? <a href="/register" class="text-[#0f9d8a] font-bold hover:underline ml-1">Daftar
                    Sekarang</a>
            </p>

            <a href="/"
                class="mt-4 flex items-center justify-center gap-2 text-gray-500 hover:text-[#0f9d8a] transition-colors group px-6">
                <i class="ri-arrow-left-line text-lg group-hover:-translate-x-1 transition-transform"></i>
                <span class="text-sm font-semibold">Kembali ke Beranda</span>
            </a>
        </div>

        <div class="hidden lg:block lg:w-[45%] relative">
            <img src="{{ asset('img/gambar login.jpg') }}" alt="Library background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-[#0f9d8a]/10"></div>
        </div>

    </div>

    <script>
        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        togglePassword.addEventListener('click', () => {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            eyeIcon.classList.toggle('ri-eye-line');
            eyeIcon.classList.toggle('ri-eye-off-line');
        });

        // Loading State on Submit
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const btnText = document.getElementById('btnText');
        const btnLoader = document.getElementById('btnLoader');

        loginForm.addEventListener('submit', function(e) {
            // Show loading state
            loginBtn.disabled = true;
            btnText.classList.add('hidden');
            btnLoader.classList.remove('hidden');
        });

        // Enter key to submit
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                loginForm.submit();
            }
        });
    </script>
</body>

</html>