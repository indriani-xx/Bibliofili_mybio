{{-- resources/views/messages/edit.blade.php --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Message | Cosmic Cards</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', 'Arial', sans-serif;
            background: radial-gradient(ellipse at center, #0a0e2a 0%, #000000 100%);
            min-height: 100vh;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Bintang-bintang animasi (Sama dengan index) */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(2px 2px at 20px 30px, #fff, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 40px 70px, #fff, rgba(0,0,0,0)),
                radial-gradient(3px 3px at 150px 200px, #fff, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 300px 400px, #fff, rgba(0,0,0,0)),
                radial-gradient(2px 2px at 500px 100px, #fff, rgba(0,0,0,0));
            background-size: 200px 200px;
            opacity: 0.6;
            pointer-events: none;
            animation: twinkle 3s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        .container {
            max-width: 600px;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .galaxy-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .galaxy-header h1 {
            font-size: 2.5em;
            background: linear-gradient(135deg, #ff6b9d, #c44569, #9b59b6, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 30px rgba(155, 89, 182, 0.5);
            letter-spacing: 2px;
        }

        .form-container {
            background: rgba(20, 15, 45, 0.4);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px;
            border: 1px solid rgba(155, 89, 182, 0.3);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #c9b6ff;
            font-size: 0.85em;
            letter-spacing: 1px;
        }

        input, textarea {
            width: 100%;
            padding: 14px;
            background: rgba(10, 5, 30, 0.6);
            border: 2px solid rgba(155, 89, 182, 0.3);
            border-radius: 15px;
            font-size: 16px;
            color: #fff;
            transition: all 0.3s;
            font-family: inherit;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #9b59b6;
            box-shadow: 0 0 20px rgba(155, 89, 182, 0.3);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        button {
            flex: 2;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
        }

        .btn-cancel {
            flex: 1;
            background: rgba(255, 255, 255, 0.05);
            color: #a0a0c0;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.4);
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .floating-planet {
            position: fixed;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.05), rgba(155,89,182,0.05));
            pointer-events: none;
            z-index: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="galaxy-header">
            <h1>RECALIBRATE MESSAGE</h1>
            <p style="color: #8888aa; font-size: 12px; margin-top: 10px;">Mengubah koordinat pesan</p>
        </div>

        <div class="form-container">
            <form action="{{ route('guestbook.update', $message->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>NAMA</label>
                    <input type="text" name="nama" value="{{ $message->nama }}" required>
                </div>

                <div class="form-group">
                    <label>PESAN</label>
                    <textarea name="isi_pesan" rows="5" required>{{ $message->isi_pesan }}</textarea>
                </div>

                <div class="button-group">
                    <a href="{{ route('guestbook.index') }}" class="btn-cancel">BATAL</a>
                    <button type="submit">PERBARUI ORBIT</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tambahkan planet-planet kecil agar tidak sepi
        for(let i = 0; i < 3; i++) {
            let planet = document.createElement('div');
            planet.className = 'floating-planet';
            let size = Math.random() * 150 + 100;
            planet.style.width = size + 'px';
            planet.style.height = size + 'px';
            planet.style.left = Math.random() * 80 + '%';
            planet.style.top = Math.random() * 80 + '%';
            document.body.appendChild(planet);
        }
    </script>
</body>
</html>