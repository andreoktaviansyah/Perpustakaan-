<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Ulasan - User</title>
</head>
<body>
    <script>
        // Redirect ke halaman ulasan index dengan parameter buku_id
        window.location.href = "{{ route('user.ulasan.index') }}?buku_id={{ $buku_id ?? '' }}";
    </script>
</body>
</html>
