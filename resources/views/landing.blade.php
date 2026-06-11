<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bluellysia Luxury Hotel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Georgia, serif; }

        .hero {
            min-height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,0.62), rgba(0,0,0,0.62)),
                url('/hotel_bg.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            color: white;
        }

        .container {
            max-width: 800px;
            padding: 0 2rem;
            margin-left: 8vw;
        }

        .subtitle {
            color: #d4af37;
            font-size: 1.3rem;
            font-style: italic;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: clamp(3rem, 7vw, 5.5rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: 3px;
        }

        .tagline {
            color: #f5d879;
            font-size: 1.1rem;
            margin-top: 1.2rem;
            font-style: italic;
            letter-spacing: 1px;
        }

        .desc {
            font-family: sans-serif;
            color: rgba(255,255,255,0.8);
            font-size: 0.95rem;
            margin-top: 1.2rem;
            max-width: 480px;
            line-height: 1.7;
        }

        .btn-group {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.75rem 2rem;
            font-size: 1rem;
            border-radius: 4px;
            text-decoration: none;
            font-family: sans-serif;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-gold {
            background: #d4af37;
            color: #1a1a1a;
            border: 2px solid #d4af37;
        }

        .btn-gold:hover {
            background: #c49b28;
            border-color: #c49b28;
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.7);
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
            border-color: white;
        }

        .divider {
            width: 60px;
            height: 2px;
            background: #d4af37;
            margin: 1.5rem 0;
        }
    </style>
</head>

<body>
    <div class="hero">
        <div class="container">
            <p class="subtitle">Welcome to</p>
            <h1>BLUELLYSIA<br>LUXURY HOTEL</h1>
            <div class="divider"></div>
            <p class="tagline">Experience Luxury Beyond Expectations</p>
            <p class="desc">
                Sistem Reservasi Hotel dan Pengelolaan Kamar berbasis Laravel
                untuk mengelola kamar, tamu, reservasi, dan pembayaran.
            </p>
            <div class="btn-group">
                <a href="/dashboard" class="btn btn-gold">Masuk Dashboard</a>
                <a href="/rooms" class="btn btn-outline">Lihat Kamar</a>
            </div>
        </div>
    </div>
</body>
</html>