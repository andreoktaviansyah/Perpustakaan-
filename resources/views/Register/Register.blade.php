<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register | Perpustakaan Cakrawala Ilmu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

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

        .fade-up {
            animation: fadeUp 0.8s ease forwards;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 antialiased text-gray-800">

    <div
        class="w-full max-w-[900px] h-[580px] bg-white/90 backdrop-blur-sm rounded-[28px] overflow-hidden startup-shadow flex border border-white/50 fade-up relative">

        <div class="w-full lg:w-[55%] p-10 flex flex-col justify-center bg-white/50 relative">

            <div id="formContainer">
                <div class="mb-6 text-center">
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-1">Selamat Datang</h2>
                    <p class="text-gray-400 font-medium text-sm px-6">Buat akun baru untuk mulai menjelajah koleksi
                        kami.</p>
                </div>

                @if ($errors->any())
                    <div
                        class="mb-4 text-xs text-red-600 text-center font-semibold bg-red-50 p-2 rounded-lg border border-red-100 mx-6">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form id="registerForm" action="/register" method="POST" class="space-y-3 px-8">
                    @csrf
                    <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                        <i class="ri-user-line text-gray-400"></i>
                        <input type="text" name="name" id="nameInput" placeholder="Username" required value="{{ old('name') }}" autofocus
                            class="w-full py-3 pl-3 bg-transparent outline-none text-gray-700 text-sm placeholder:text-gray-400 font-medium">
                    </div>
                    <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                        <i class="ri-mail-line text-gray-400"></i>
                        <input type="email" name="email" id="emailInput" placeholder="Email" required value="{{ old('email') }}"
                            class="w-full py-3 pl-3 bg-transparent outline-none text-gray-700 text-sm placeholder:text-gray-400 font-medium">
                    </div>
                    <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                        <i class="ri-lock-line text-gray-400"></i>
                        <input id="password" type="password" name="password" placeholder="Password (min. 8 karakter)" required
                            class="w-full py-3 pl-3 bg-transparent outline-none text-gray-700 text-sm placeholder:text-gray-400 font-medium">
                        <i id="togglePassword"
                            class="ri-eye-off-line text-gray-400 cursor-pointer hover:text-[#0f9d8a] transition"></i>
                    </div>
                    
                    <!-- Password Strength Indicator -->
                    <div class="px-1">
                        <div class="flex gap-1 mb-1">
                            <div id="strength1" class="h-1 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                            <div id="strength2" class="h-1 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                            <div id="strength3" class="h-1 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                            <div id="strength4" class="h-1 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                        </div>
                        <p id="strengthText" class="text-xs text-gray-400 font-medium"></p>
                    </div>

                    <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                        <i class="ri-lock-password-line text-gray-400"></i>
                        <input id="confirmPassword" type="password" name="password_confirmation"
                            placeholder="Konfirmasi Password" required
                            class="w-full py-3 pl-3 bg-transparent outline-none text-gray-700 text-sm placeholder:text-gray-400 font-medium">
                        <i id="toggleConfirmPassword"
                            class="ri-eye-off-line text-gray-400 cursor-pointer hover:text-[#0f9d8a] transition"></i>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="flex items-start gap-2 px-1 pt-1">
                        <input type="checkbox" id="terms" required
                            class="w-4 h-4 mt-0.5 text-[#0f9d8a] border-gray-300 rounded focus:ring-[#0f9d8a] focus:ring-2 cursor-pointer">
                        <label for="terms" class="text-xs text-gray-600 font-medium leading-relaxed">
                            Saya setuju dengan <a href="#" class="text-[#0f9d8a] hover:underline font-semibold">Syarat & Ketentuan</a> dan <a href="#" class="text-[#0f9d8a] hover:underline font-semibold">Kebijakan Privasi</a>
                        </label>
                    </div>

                    <button type="submit" id="registerBtn" class="w-full py-3.5 rounded-xl text-white font-bold text-sm 
                        bg-[#0f9d8a] hover:bg-[#0c7f70]
                        shadow-md hover:-translate-y-0.5 active:scale-[0.98] 
                        transition-all duration-300 uppercase tracking-widest mt-2
                        disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                        <span id="btnText">Daftar</span>
                        <i class="ri-loader-4-line animate-spin hidden" id="btnLoader"></i>
                    </button>
                </form>

                <p class="text-center text-base text-gray-400 mt-8 font-medium">
                    Sudah punya akun? <a href="/login"
                        class="text-[#0f9d8a] font-bold hover:underline ml-1">Login</a>
                </p>

                <a href="/" class="mt-4 flex items-center justify-center gap-2 text-gray-500 hover:text-[#0f9d8a] transition-colors group">
                    <i class="ri-arrow-left-line text-lg group-hover:-translate-x-1 transition-transform"></i>
                    <span class="text-sm font-semibold">Kembali ke Beranda</span>
                </a>
            </div>
        </div>

        <div class="hidden lg:block lg:w-[45%] relative">
            <img src="{{ asset('img/gambar login.jpg') }}" alt="Library background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-[#0f9d8a]/10"></div>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        function setupToggle(idInput, idIcon) {
            const input = document.getElementById(idInput);
            const icon = document.getElementById(idIcon);
            icon.addEventListener('click', function () {
                const type = input.type === 'password' ? 'text' : 'password';
                input.type = type;
                this.classList.toggle('ri-eye-line');
                this.classList.toggle('ri-eye-off-line');
            });
        }
        setupToggle('password', 'togglePassword');
        setupToggle('confirmPassword', 'toggleConfirmPassword');

        // Password Strength Indicator
        const passwordInput = document.getElementById('password');
        const strength1 = document.getElementById('strength1');
        const strength2 = document.getElementById('strength2');
        const strength3 = document.getElementById('strength3');
        const strength4 = document.getElementById('strength4');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;

            // Reset
            [strength1, strength2, strength3, strength4].forEach(el => {
                el.classList.remove('bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500');
                el.classList.add('bg-gray-200');
            });

            if (password.length === 0) {
                strengthText.textContent = '';
                return;
            }

            // Check strength
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            // Update UI
            if (strength === 1) {
                strength1.classList.remove('bg-gray-200');
                strength1.classList.add('bg-red-500');
                strengthText.textContent = 'Lemah';
                strengthText.className = 'text-xs text-red-500 font-semibold';
            } else if (strength === 2) {
                strength1.classList.remove('bg-gray-200');
                strength1.classList.add('bg-orange-500');
                strength2.classList.remove('bg-gray-200');
                strength2.classList.add('bg-orange-500');
                strengthText.textContent = 'Cukup';
                strengthText.className = 'text-xs text-orange-500 font-semibold';
            } else if (strength === 3) {
                strength1.classList.remove('bg-gray-200');
                strength1.classList.add('bg-yellow-500');
                strength2.classList.remove('bg-gray-200');
                strength2.classList.add('bg-yellow-500');
                strength3.classList.remove('bg-gray-200');
                strength3.classList.add('bg-yellow-500');
                strengthText.textContent = 'Bagus';
                strengthText.className = 'text-xs text-yellow-600 font-semibold';
            } else if (strength === 4) {
                [strength1, strength2, strength3, strength4].forEach(el => {
                    el.classList.remove('bg-gray-200');
                    el.classList.add('bg-green-500');
                });
                strengthText.textContent = 'Sangat Kuat';
                strengthText.className = 'text-xs text-green-600 font-semibold';
            }
        });

        // Loading State on Submit
        const registerForm = document.getElementById('registerForm');
        const registerBtn = document.getElementById('registerBtn');
        const btnText = document.getElementById('btnText');
        const btnLoader = document.getElementById('btnLoader');

        registerForm.addEventListener('submit', function(e) {
            // Validate password match
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan Konfirmasi Password tidak cocok!');
                return;
            }

            // Show loading state
            registerBtn.disabled = true;
            btnText.classList.add('hidden');
            btnLoader.classList.remove('hidden');
        });

        // Enter key to submit
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && document.getElementById('terms').checked) {
                registerForm.submit();
            }
        });
    </script>
</body>

</html>
