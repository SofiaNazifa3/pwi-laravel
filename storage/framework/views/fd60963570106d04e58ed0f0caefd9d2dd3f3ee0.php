<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel</title>
    <!-- SweetAlert2 untuk notifikasi bersih tanpa angka IP -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0fdf4;
            color: #166534;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            padding: 36px 28px;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(22, 101, 52, 0.08);
            border: 1px solid #dcfce7;
            text-align: center;
        }

        .badge {
            display: block;
            background-color: #dcfce7;
            color: #15803d;
            font-size: 1.6rem;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 20px;
            margin-bottom: 24px;
        }

        .btn {
            display: inline-block;
            width: 100%;
            background-color: #16a34a;
            color: #ffffff;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            border: none;
            transition: background-color 0.2s ease;
        }

        .btn:hover {
            background-color: #15803d;
        }
    </style>
</head>
<body>

    <div class="container">
        <span class="badge">Laravel Ready</span>
        <button class="btn" onclick="tampilPesan()">Mulai Coding</button>
    </div>

    <script>
        function tampilPesan() {
            Swal.fire({
                title: 'GOWWWW! 🚀',
                confirmButtonText: 'OK',
                confirmButtonColor: '#16a34a'
            });
        }
    </script>

</body>
</html><?php /**PATH D:\Multimedia 24\Semester 5\PWI 2\pwi-laravel\resources\views/welcome.blade.php ENDPATH**/ ?>