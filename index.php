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
            margin-bottom: 30px;
            text-align: center;
            font-weight: 300;
        }

        nav {
            background: white;
            padding: 20px 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        nav ul li {
            font-size: 1.1em;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        nav ul li a {
            text-decoration: none;
            color: #ff8c42;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: inline-block;
        }

        nav ul li a:hover {
            background: #ff8c42;
            color: white;
            transform: translateY(-2px);
        }

        nav ul li:not(:has(a)) {
            color: #555;
            padding: 10px 20px;
        }

        nav ul li:not(:has(a)):hover {
            color: #ff8c42;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            nav ul {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            h1 {
                font-size: 1.8em;
            }
        }
    </style>
</head>
<body>
    <h1>Perpustakaan Samarinda Sambutan (USK)</h1>
    <h2>Selamat Datang</h2>

    <nav>
        <ul>
            <li>Katalog Buku</li>
            <li>Tentang</li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>
</body>
</html>