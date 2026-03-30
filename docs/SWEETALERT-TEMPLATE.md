# Template SweetAlert untuk Halaman Admin

## 1. Tambahkan di HEAD (setelah tag title)

```html
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<!-- Meta tags untuk flash messages -->
@if(session('success'))
<meta name="success-message" content="{{ session('success') }}">
@endif

@if(session('error'))
<meta name="error-message" content="{{ session('error') }}">
@endif
```

## 2. Tambahkan SEBELUM closing </body>

```html
<!-- SweetAlert Handler -->
<script src="{{ asset('js/sweetalert-handler.js') }}"></script>
```

## 3. Form CREATE - Tambahkan onsubmit

Ganti `MODUL` dengan nama modul (user, petugas, peminjaman, dll)

```html
<form action="..." method="POST" onsubmit="sessionStorage.setItem('MODUL_success', 'Data berhasil ditambahkan!');">
```

## 4. Form EDIT - Tambahkan onsubmit

```html
<form action="..." method="POST" onsubmit="sessionStorage.setItem('MODUL_success', 'Data berhasil diupdate!');">
```

## 5. Button DELETE - Ganti dengan ini

```html
<form action="..." method="POST" class="delete-form">
    @csrf
    @method('DELETE')
    <button type="button" 
            onclick="confirmDelete(this, 'Hapus Data?', 'Data akan dihapus permanen!', 'Data berhasil dihapus!')"
            class="...">
        <!-- Icon -->
    </button>
</form>
```

## Contoh Lengkap untuk Modul USER

### index.blade.php (HEAD)
```html
<head>
    ...
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    @if(session('success'))
    <meta name="success-message" content="{{ session('success') }}">
    @endif
    
    @if(session('error'))
    <meta name="error-message" content="{{ session('error') }}">
    @endif
</head>
```

### index.blade.php (BEFORE </body>)
```html
<script src="{{ asset('js/sweetalert-handler.js') }}"></script>
</body>
```

### create.blade.php
```html
<form action="{{ route('admin.user.store') }}" method="POST" onsubmit="sessionStorage.setItem('user_success', 'User berhasil ditambahkan!');">
```

### edit.blade.php
```html
<form action="{{ route('admin.user.update', $user) }}" method="POST" onsubmit="sessionStorage.setItem('user_success', 'User berhasil diupdate!');">
```

### index.blade.php (DELETE BUTTON)
```html
<button type="button" 
        onclick="confirmDelete(this, 'Hapus User?', 'Data user akan dihapus permanen!', 'User berhasil dihapus!')"
        class="...">
```
