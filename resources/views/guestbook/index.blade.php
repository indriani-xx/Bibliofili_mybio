{{-- resources/views/messages/index.blade.php --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galaxy Messages | Cosmic Cards</title>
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
        }

        /* Bintang-bintang animasi */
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
                radial-gradient(2px 2px at 500px 100px, #fff, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 700px 600px, #fff, rgba(0,0,0,0)),
                radial-gradient(2px 2px at 900px 300px, #fff, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 1100px 800px, #fff, rgba(0,0,0,0));
            background-size: 200px 200px;
            background-repeat: repeat;
            opacity: 0.6;
            pointer-events: none;
            animation: twinkle 3s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        /* Nebula effect */
        body::after {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at center, rgba(156, 39, 176, 0.1) 0%, rgba(0, 0, 0, 0) 70%);
            pointer-events: none;
            animation: rotateNebula 20s linear infinite;
        }

        @keyframes rotateNebula {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Header Galaxy Style */
        .galaxy-header {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .galaxy-header h1 {
            font-size: 3.5em;
            background: linear-gradient(135deg, #ff6b9d, #c44569, #9b59b6, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 30px rgba(155, 89, 182, 0.5);
            letter-spacing: 2px;
            animation: glow 3s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { text-shadow: 0 0 20px rgba(155, 89, 182, 0.5); }
            50% { text-shadow: 0 0 40px rgba(155, 89, 182, 0.8); }
        }

        .subtitle {
            color: #a0a0c0;
            margin-top: 10px;
            font-size: 1.1em;
        }

        /* Form Container - Glassmorphism Galaxy */
        .form-container {
            background: rgba(20, 15, 45, 0.4);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 35px;
            margin-bottom: 50px;
            border: 1px solid rgba(155, 89, 182, 0.3);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .form-container:hover {
            border-color: rgba(155, 89, 182, 0.6);
            box-shadow: 0 20px 45px rgba(155, 89, 182, 0.2);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #c9b6ff;
            font-size: 0.95em;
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
            background: rgba(10, 5, 30, 0.8);
        }

        input::placeholder, textarea::placeholder {
            color: rgba(255,255,255,0.3);
        }

        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 35px;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        button:hover::before {
            left: 100%;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(118, 75, 162, 0.4);
        }

        /* Alert */
        .alert {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.9), rgba(56, 142, 60, 0.9));
            backdrop-filter: blur(10px);
            color: white;
            padding: 15px 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.2);
            animation: slideDown 0.4s ease;
            font-weight: 500;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        /* Galaxy Card Style */
        .card {
            background: linear-gradient(135deg, rgba(20, 15, 45, 0.6), rgba(10, 5, 30, 0.8));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(155, 89, 182, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            animation: fadeInUp 0.6s ease backwards;
            animation-delay: calc(var(--card-index, 0) * 0.05s);
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(155, 89, 182, 0.8);
            box-shadow: 0 20px 40px rgba(155, 89, 182, 0.3), inset 0 1px 0 rgba(255,255,255,0.1);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.3), rgba(118, 75, 162, 0.3));
            padding: 20px;
            position: relative;
            border-bottom: 1px solid rgba(155, 89, 182, 0.3);
        }

        .avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 10px;
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.5);
        }

        .card-header h3 {
            color: #fff;
            font-size: 1.3em;
            margin: 10px 0 5px 0;
            font-weight: 600;
        }

        .star-id {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(0,0,0,0.5);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            color: #ffd700;
            font-weight: bold;
            letter-spacing: 1px;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .star-id::before {
            content: '⭐ ';
        }

        .card-body {
            padding: 25px;
        }

        .message-text {
            color: #d0d0e0;
            line-height: 1.7;
            font-size: 0.95em;
            margin-bottom: 20px;
        }

        /* Action Buttons inside Card */
        .card-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .btn-mini {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: bold;
            text-decoration: none;
            text-transform: uppercase;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        .btn-edit {
            color: #3498db;
            background: rgba(52, 152, 219, 0.1);
            border-color: rgba(52, 152, 219, 0.3);
        }

        .btn-edit:hover {
            background: #3498db;
            color: white;
        }

        .btn-delete {
            color: #e74c3c;
            background: rgba(231, 76, 60, 0.1);
            border-color: rgba(231, 76, 60, 0.3);
            cursor: pointer;
            font-family: inherit;
        }

        .btn-delete:hover {
            background: #e74c3c;
            color: white;
        }

        .card-footer {
            padding: 15px 20px;
            background: rgba(0,0,0,0.3);
            border-top: 1px solid rgba(155, 89, 182, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .date {
            color: #8888aa;
            font-size: 11px;
            font-family: monospace;
        }

        .date::before {
            content: '🕒 ';
        }

        /* Back Button */
        .btn-back-container {
            text-align: center;
            margin-top: 60px;
        }

        .btn-back {
            text-decoration: none;
            color: #a0a0c0;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 12px 30px;
            border: 1px solid rgba(155, 89, 182, 0.2);
            border-radius: 20px;
            transition: all 0.3s;
            background: rgba(255,255,255,0.02);
        }

        .btn-back:hover {
            color: #fff;
            background: rgba(155, 89, 182, 0.1);
            border-color: #9b59b6;
            transform: translateY(-3px);
        }

        /* Empty State Galaxy */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: rgba(20, 15, 45, 0.4);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            border: 2px dashed rgba(155, 89, 182, 0.5);
            grid-column: 1 / -1;
        }

        /* ... (scrollbar & mobile styles tetap sama) ... */

        .floating-planet {
            position: fixed;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.1), rgba(155,89,182,0.1));
            pointer-events: none;
            z-index: 0;
        }

        /* Cosmic Music Player */
        .music-player {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(20, 15, 45, 0.6);
            backdrop-filter: blur(10px);
            padding: 12px 20px;
            border-radius: 50px;
            border: 1px solid rgba(155, 89, 182, 0.4);
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 1000;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }

        .music-player:hover {
            border-color: #9b59b6;
            box-shadow: 0 0 20px rgba(155, 89, 182, 0.3);
        }

        .play-btn {
            background: #9b59b6;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: transform 0.2s;
        }

        .play-btn:hover {
            transform: scale(1.1);
        }

        .music-info {
            color: #d0d0e0;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .music-waves {
            display: flex;
            align-items: flex-end;
            gap: 2px;
            height: 15px;
        }

        .wave {
            width: 3px;
            background: #9b59b6;
            border-radius: 2px;
            animation: wave-anim 1s ease-in-out infinite alternate;
            animation-play-state: paused;
        }

        .playing .wave {
            animation-play-state: running;
        }

        @keyframes wave-anim {
            from { height: 3px; }
            to { height: 15px; }
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="galaxy-header">
            <h1>MESSAGES</h1>
            <div class="subtitle">Kirim pesan ke seluruh alam semesta...</div>
        </div>
        
        <div class="form-container">
            <form action="{{ route('messages.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>NAMA</label>
                    <input type="text" id="nama" name="nama" required placeholder="Masukkan nama galaksi Anda...">
                </div>
                <div class="form-group">
                    <label>PESAN</label>
                    <textarea id="isi_pesan" name="isi_pesan" required placeholder="Tulis pesan kosmis Anda di sini..."></textarea>
                </div>
                <button type="submit">KIRIM KE GALAKSI</button>
            </form>
        </div>

        @if(session('success'))
            <div class="alert">
                ✨ {{ session('success') }} ✨
            </div>
        @endif

        <div class="cards-grid">
            @forelse($messages as $index => $message)
                <div class="card" style="--card-index: {{ $index }}">
                    <div class="card-header">
                        <div class="avatar">🌟</div>
                        <h3>{{ $message->nama }}</h3>
                        <div class="star-id">STAR ID: {{ $message->id }}</div>
                    </div>
                    <div class="card-body">
                        <div class="message-text">
                            "{{ $message->isi_pesan }}"
                        </div>

                        <div class="card-actions">
                            <a href="{{ route ('guestbook.edit', $message->id)}}" class="btn-mini btn-edit">Edit Card</a>
                            
                            <form action="{{ route('guestbook.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini dari koordinat galaksi?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-mini btn-delete">Destroy</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="date">
                            {{ $message->created_at->format('d M Y, H:i') }} WIB
                        </span>
                        <span style="color: #ffd700; font-size: 12px;">🌠</span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <h3>🌙 Belum ada pesan dari galaksi 🌙</h3>
                    <p>Jadilah bintang pertama yang mengirim pesan ke alam semesta!</p>
                </div>
            @endforelse
        </div>

        <div class="btn-back-container">
            <a href="/" class="btn-back">← KEMBALI KE BERANDA</a>
        </div>
    </div>

    <div class="music-player" id="playerContainer">
        <audio id="cosmicAudio" loop>
            <source src="{{ asset('storage/audio/nebula_audio.ogg') }}" type="audio/ogg">
            Your browser does not support the audio element.
        </audio>
        
        <button class="play-btn" id="playPauseBtn">▶</button>
        
        <div class="music-info">
            <div style="opacity: 0.7; font-size: 9px;">NOW PLAYING</div>
            <div id="statusText">Cosmic Silence</div>
        </div>

        <div class="music-waves" id="waveContainer">
            <div class="wave" style="animation-delay: 0.1s"></div>
            <div class="wave" style="animation-delay: 0.3s"></div>
            <div class="wave" style="animation-delay: 0.2s"></div>
        </div>
    </div>

    <script>
        // Efek floating planets random
        for(let i = 0; i < 5; i++) {
            let planet = document.createElement('div');
            planet.className = 'floating-planet';
            let size = Math.random() * 100 + 50;
            planet.style.width = size + 'px';
            planet.style.height = size + 'px';
            planet.style.left = Math.random() * 100 + '%';
            planet.style.top = Math.random() * 100 + '%';
            planet.style.animation = `floatPlanet ${Math.random() * 20 + 10}s infinite linear`;
            document.body.appendChild(planet);
        }
        
        const style = document.createElement('style');
        style.textContent = `
            @keyframes floatPlanet {
                from { transform: translate(0, 0) rotate(0deg); }
                to { transform: translate(100px, 100px) rotate(360deg); }
            }
        `;
        document.head.appendChild(style);

        const audio = document.getElementById('cosmicAudio');
        const playBtn = document.getElementById('playPauseBtn');
        const playerContainer = document.getElementById('playerContainer');
        const statusText = document.getElementById('statusText');

        playBtn.addEventListener('click', function() {
            if (audio.paused) {
                audio.play();
                playBtn.innerHTML = '||'; // Simbol pause
                playerContainer.classList.add('playing');
                statusText.innerText = 'Interstellar Drift';
                statusText.style.color = '#ff6b9d';
            } else {
                audio.pause();
                playBtn.innerHTML = '▶'; // Simbol play
                playerContainer.classList.remove('playing');
                statusText.innerText = 'Music Paused';
                statusText.style.color = '#d0d0e0';
            }
        });

        // Autoplay policy bypass (opsional)
        // Sebagian besar browser melarang autoplay, jadi musik akan mulai setelah klik pertama di halaman
        document.body.addEventListener('click', function() {
            // audio.play(); // Hapus komentar jika ingin otomatis main saat user klik apa saja
        }, { once: true });
    </script>

    
</body>
</html>