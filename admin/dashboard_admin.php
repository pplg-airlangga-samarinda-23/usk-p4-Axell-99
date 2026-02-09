<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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
            padding: 20px;
        }

        h1 {
            color: white;
            font-size: 2.5em;
            margin-bottom: 40px;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .menu-container {
            background: white;
            padding: 50px 80px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 400px;
        }

        button {
            background: #ff8c42;
            border: none;
            padding: 18px 40px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        button:hover {
            background: #ff7a2e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3);
        }

        button a {
            text-decoration: none;
            color: white;
            font-weight: 600;
            font-size: 1.1em;
            display: block;
        }

        button:last-child {
            background: white;
            border: 2px solid #ff8c42;
            margin-top: 10px;
        }

        button:last-child a {
            color: #ff8c42;
        }

        button:last-child:hover {
            background: #fff5f0;
        }

        @media (max-width: 600px) {
            .menu-container {
                padding: 30px 40px;
                min-width: 300px;
            }

            h1 {
                font-size: 1.8em;
            }

            button {
                padding: 15px 30px;
            }

            button a {
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <h1>Dashboard Admin</h1>
    
    <div class="menu-container">
        <button><a href="buku/index.php">Kelola Buku</a></button>
        <button><a href="anggota/index.php">Kelola Anggota</a></button>
        <button><a href="peminjaman/index.php">Kelola Peminjaman</a></button>
        <button><a href="logout.php">Keluar</a></button>
    </div>
</body>
</html>