const music = document.getElementById('bg-music');
const btn = document.getElementById('music-btn');
const icon = document.getElementById('music-icon');

// Set volume agar tidak mengagetkan (0.0 sampai 1.0)
music.volume = 0.3;

btn.addEventListener('click', () => {
    if (music.paused) {
        music.play();
        updateIcon(true);
    } else {
        music.pause();
        updateIcon(false);
    }
});

function updateIcon(isPlaying) {
    if (isPlaying) {
        // Icon saat musik menyala (Speaker On)
        icon.innerHTML = `<svg ...> (icon speaker on) </svg>`;
        btn.classList.add('animate-pulse'); // Tambah efek denyut halus
    } else {
        // Icon saat mute (Speaker Off)
        icon.innerHTML = `<svg ...> (icon speaker off) </svg>`;
        btn.classList.remove('animate-pulse');
    }
}