<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus Sambutan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffa751 0%, #ffe259 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        h1 {
            color: white;
            font-size: 2.5em;
            margin-bottom: 10px;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        h2 {
            color: #fff5e6;
            font-size: 1.5em;
            margin-bottom: 40px;
            text-align: center;
            font-weight: 300;
        }

        nav {
            background: white;
            padding: 50px 80px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 25px;
            min-width: 400px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 25px;
            flex-direction: column;
        }

        nav ul li {
            font-size: 1.2em;
        }

        nav ul li a {
            text-decoration: none;
            color: white;
            background: #ff8c42;
            font-weight: 600;
            padding: 18px 40px;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: block;
            text-align: center;
            font-size: 1.1em;
        }

        nav ul li a:hover {
            background: #ff7a2e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3);
        }

        button {
            background: white;
            border: 2px solid #ff8c42;
            padding: 15px 40px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #fff5f0;
            transform: translateY(-2px);
        }

        button a {
            text-decoration: none;
            color: #ff8c42;
            font-weight: 600;
            font-size: 1.1em;
        }

        @media (max-width: 600px) {
            nav {
                padding: 30px 40px;
                min-width: 300px;
            }

            nav ul {
                gap: 15px;
            }

            h1 {
                font-size: 1.8em;
            }

            h2 {
                font-size: 1.2em;
            }
        }
    </style>
</head>
<body>
    <h1>Perpustakaan Samarinda Sambutan (USK)</h1>
    <h2>Selamat Datang</h2>

    <nav>
        <ul>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="pengembalian.php">Pengembalian</a></li>
        </ul>
    </nav>
    <button><a href="logout.php">Keluar</a></button>
</body>
</html>