<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Quicksand', 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fce4ec 0%, #f3e5f5 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Bunga Sakura Dekoratif */
        body::before,
        body::after {
            content: '🌸';
            position: fixed;
            font-size: 40px;
            opacity: 0.6;
            animation: float 6s ease-in-out infinite;
            pointer-events: none;
        }

        body::before {
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        body::after {
            top: 60%;
            right: 8%;
            animation-delay: 2s;
        }

        /* Bunga Sakura Tambahan */
        .sakura {
            position: fixed;
            font-size: 35px;
            opacity: 0.5;
            animation: float 8s ease-in-out infinite;
            pointer-events: none;
        }

        .sakura:nth-child(1) {
            top: 20%;
            right: 10%;
            animation-delay: 1s;
            font-size: 45px;
            opacity: 0.4;
        }

        .sakura:nth-child(2) {
            top: 70%;
            left: 10%;
            animation-delay: 3s;
            font-size: 38px;
            opacity: 0.5;
        }

        .sakura:nth-child(3) {
            top: 30%;
            left: 15%;
            animation-delay: 4s;
            font-size: 42px;
            opacity: 0.45;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) translateX(0px);
            }
            25% {
                transform: translateY(-20px) translateX(10px);
            }
            50% {
                transform: translateY(-40px) translateX(-10px);
            }
            75% {
                transform: translateY(-20px) translateX(10px);
            }
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        h1 {
            color: #c2185b;
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #6a1b9a;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1bee7;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
            background-color: #faf0fb;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #ce93d8;
            background-color: #fff;
            box-shadow: 0 0 8px rgba(206, 147, 216, 0.3);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        button {
            flex: 1;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #f8bbd0 0%, #f48fb1 100%);
            color: white;
        }

        button[type="submit"]:hover {
            background: linear-gradient(135deg, #f48fb1 0%, #f06292 100%);
            box-shadow: 0 4px 12px rgba(240, 98, 146, 0.3);
            transform: translateY(-2px);
        }

        button[type="reset"] {
            background: linear-gradient(135deg, #c5cae9 0%, #b39ddb 100%);
            color: white;
        }

        button[type="reset"]:hover {
            background: linear-gradient(135deg, #b39ddb 0%, #9575cd 100%);
            box-shadow: 0 4px 12px rgba(149, 117, 205, 0.3);
            transform: translateY(-2px);
        }

        button:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="sakura">🌸</div>
    <div class="sakura">🌸</div>
    <div class="sakura">🌸</div>
    <div class="container">
        <h1>Tambah Produk Baru</h1>
        <form action="{{ route('products.store') }}" method="POST">
            @csrf 
            <div class="form-group">
                <label for="txtnama">Nama Produk</label>
                <input type="text" id="txtnama" name="txtnama" required>
            </div>

            <div class="form-group">
                <label for="txtdeskripsi">Deskripsi</label>
                <textarea id="txtdeskripsi" name="txtdeskripsi" required></textarea>
            </div>

            <div class="form-group">
                <label for="txtharga">Harga</label>
                <input type="text" id="txtharga" name="txtharga" required>
            </div>

            <div class="form-group">
                <label for="txtstok">Stok</label>
                <input type="text" id="txtstok" name="txtstok" required>
            </div>

            <div class="button-group">
                <button type="submit">Simpan</button>
                <button type="reset">Batal</button>
            </div>
        </form>
    </div>
</body>
</html>