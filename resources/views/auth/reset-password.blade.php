<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Reset Password | Cakrawala Ilmu</title>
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
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Reset Password</h2>
                <p class="text-gray-400 text-sm font-medium px-4 leading-relaxed">Masukkan password baru Anda.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 mx-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3">
                    <i class="ri-error-warning-line text-xl"></i>
                    <span class="text-sm font-medium">{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4 px-6">
                @csrf
                
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">
                
                <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                    <i class="ri-mail-line text-gray-400 text-lg"></i>
                    <input type="email" value="{{ $email }}" disabled
                        class="w-full py-3.5 pl-3 bg-transparent outline-none text-gray-700 text-sm font-medium">
                </div>

                <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                    <i class="ri-lock-2-line text-gray-400 text-lg"></i>
                    <input type="password" name="password" placeholder="Password Baru" required
                        class="w-full py-3.5 pl-3 bg-transparent outline-none text-gray-700 text-sm font-medium">
                </div>

                <div class="input-focus flex items-center border border-gray-200 rounded-xl px-4 bg-gray-50/40">
                    <i class="ri-lock-2-line text-gray-400 text-lg"></i>
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password Baru" required
                        class="w-full py-3.5 pl-3 bg-transparent outline-none text-gray-700 text-sm font-medium">
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm 
                    bg-[#0f9d8a] hover:bg-[#0c7f70]
                    shadow-md hover:-translate-y-0.5 
                    transition-all duration-300 uppercase tracking-widest">
                    Reset Password
                </button>
            </form>

            <a href="{{ route('login') }}"
                class="mt-8 flex items-center justify-center gap-2 text-gray-500 hover:text-[#0f9d8a] transition-colors group px-6">
                <i class="ri-arrow-left-line text-lg group-hover:-translate-x-1 transition-transform"></i>
                <span class="text-sm font-semibold">Kembali ke Login</span>
            </a>
        </div>

        <div class="hidden lg:block lg:w-[45%] relative">
            <img src="{{ asset('img/gambar login.jpg') }}" alt="Library background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-[#0f9d8a]/10"></div>
        </div>

    </div>

</body>

</html>
