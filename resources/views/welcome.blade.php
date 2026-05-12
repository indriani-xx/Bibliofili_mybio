<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>BIBLIOFILI | Indriani</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: #020617;
                color: #f1f5f9;
                min-height: 100vh;
            }
            .serif { font-family: 'Playfair Display', serif; }

            .stars {
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background: radial-gradient(circle at center, #1e293b 0%, #020617 100%);
                z-index: -1;
            }

            .glass-dark {
                background: rgba(15, 23, 42, 0.6);
                backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.05);
            }

            .gradient-text {
                background: linear-gradient(to right, #38bdf8, #818cf8);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .aura {
                position: absolute;
                width: 400px; height: 400px;
                background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, transparent 70%);
                border-radius: 50%;
                z-index: -1;
                filter: blur(40px);
            }

            /* Hide Scrollbar but keep functionality */
            .projects-container::-webkit-scrollbar { display: none; }
            .projects-container {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            /* Hover Light Effect untuk Profile */
        .profile-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .profile-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(56, 189, 248, 0.3);
            box-shadow: 0 0 40px rgba(56, 189, 248, 0.1);
            transform: translateY(-5px);
        }

            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(1deg); }
                50% { transform: translateY(-10px) rotate(-1deg); }
            }
            .comment-card-animate { animation: float 6s ease-in-out infinite; }
            .comment-card-animate:nth-child(even) { animation-delay: -3s; }
        </style>
    </head>
    <body class="leading-relaxed antialiased overflow-x-hidden">

        <div class="stars"></div>
        <div class="aura top-[-100px] right-[-100px]"></div>
        <div class="aura bottom-[20%] left-[-150px]"></div>

        <div class="fixed bottom-6 right-6 z-[100]">
            <button id="music-btn" class="flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-full hover:bg-white/20 transition-all duration-300 group shadow-lg">
                <span id="music-icon" class="text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                    </svg>
                </span>
                <span class="text-[10px] uppercase tracking-widest text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Space Music</span>
            </button>
        </div>

        <audio id="bg-music" loop preload="auto">
            <source src="{{ asset('storage/audio/quaite_audio.ogg') }}" type="audio/ogg">
            <source src="{{ asset('audio/quaite_audio.mp3') }}" type="audio/mpeg">
        </audio>

        <div class="max-w-7xl mx-auto px-6 py-12 lg:py-20 grid lg:grid-cols-[280px,1fr] gap-12 lg:gap-20">

            <aside class="lg:sticky lg:top-20 h-fit z-10">
                <div class="glass-dark p-8 rounded-[32px] text-center space-y-6 shadow-2xl">
                    <div class="relative inline-block">
                        <div class="w-40 h-40 rounded-3xl overflow-hidden border border-white/10 rotate-2 hover:rotate-0 transition-transform duration-500">
                            <img src="{{ asset('storage/image/indri_back.jpeg') }}" alt="Indriani" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all">
                        </div>
                        <div class="absolute -bottom-2 -right-2 bg-sky-500 text-slate-900 text-[10px] px-3 py-1 rounded-lg font-black uppercase tracking-widest">Active</div>
                    </div>

                    <div class="pt-2">
                        <h2 class="serif text-3xl font-bold tracking-tight">Indriani</h2>
                        <p class="text-sky-400 font-bold text-[10px] uppercase tracking-[0.3em] mt-2">Mobile Engineer</p>
                    </div>

                    <div class="pt-6 border-t border-white/5 space-y-4 text-left">
                        <div>
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-widest">School</p>
                            <p class="text-sm font-medium text-slate-300">SMKN 1 Sukawati</p>
                        </div>
                        <div>
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-widest">Specialist</p>
                            <p class="text-sm font-medium text-slate-300">Flutter Developer</p>
                        </div>
                    </div>

                    <div class="flex justify-center gap-3 pt-2">
                        <a href="https://github.com/indriani-xx" target="_blank" class="w-10 h-10 rounded-xl glass-dark flex items-center justify-center hover:bg-white/10 transition-colors text-slate-400 hover:text-white">GH</a>
                        <a href="https://www.instagram.com/32_rian_?" target="_blank" class="w-10 h-10 rounded-xl glass-dark flex items-center justify-center hover:bg-white/10 transition-colors text-slate-400 hover:text-white">IG</a>
                    </div>
                </div>
            </aside>

            <main class="space-y-32 overflow-hidden">
                
                <section class="relative">
                    <div class="inline-flex items-center gap-3 mb-6">
                        <div class="w-8 h-[1px] bg-sky-500"></div>
                        <span class="text-sky-400 font-bold text-xs uppercase tracking-[0.4em]">Ready For New Experience</span>
                    </div>
                    <h1 class="serif text-5xl md:text-8xl text-white leading-[1.1]">Code
                        <span class="italic text-slate-400">&</span><br>
                        <span class="gradient-text">Creativity.</span>
                    </h1>
                    <p class="max-w-xl text-base md:text-lg text-slate-400 mt-8 font-light leading-relaxed">
                          Building modern mobile experiences with clean code, intuitive interfaces, and
                        thoughtful design.
                    </p>
                </section>

                <section>
                    <div class="flex items-end justify-between mb-10">
                        <div>
                            <h3 class="serif text-3xl text-white mb-2">Project</h3>
                            <div class="w-12 h-1 bg-sky-500/30"></div>
                        </div>
                        <div class="flex gap-3">
                            <button id="prev-btn" class="p-3 rounded-full border border-white/10 hover:border-sky-500/50 text-slate-500 hover:text-sky-400 transition-all glass-dark">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button id="next-btn" class="p-3 rounded-full border border-white/10 hover:border-sky-500/50 text-slate-500 hover:text-sky-400 transition-all glass-dark">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div id="project-container" class="projects-container flex overflow-x-auto gap-6 pb-4 snap-x snap-mandatory scroll-smooth">
                        <div class="min-w-[300px] md:min-w-[420px] snap-start group">
                            <div class="aspect-[4/3] glass-dark rounded-[24px] overflow-hidden mb-6 border border-white/5 transition-all duration-500 group-hover:border-sky-500/30">
                                <img src="{{ asset('storage/image/mynotes_app.png') }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            </div>
                            <h4 class="text-xl font-bold text-white uppercase tracking-tight">MyNotes Mobile</h4>
                            <p class="text-xs text-slate-500 mt-2 font-medium tracking-widest uppercase">Flutter • CRUD Application</p>
                        </div>

                        <div class="min-w-[300px] md:min-w-[420px] snap-start group">
                            <div class="aspect-[4/3] glass-dark rounded-[24px] overflow-hidden mb-6 border border-white/5 transition-all duration-500 group-hover:border-sky-500/30">
                                <img src="{{ asset('storage/image/humi_logo.png') }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            </div>
                            <h4 class="text-xl font-bold text-white uppercase tracking-tight">Humi UI Design</h4>
                            <p class="text-xs text-slate-500 mt-2 font-medium tracking-widest uppercase">Figma • Diary Concept</p>
                        </div>

                        <div class="min-w-[250px] snap-start flex items-center justify-center border border-dashed border-white/10 rounded-[24px] hover:bg-white/5 transition-all group">
                            <div class="text-center">
                                <p class="text-slate-600 font-bold uppercase text-[10px] tracking-[0.3em] group-hover:text-sky-400">Coming Soon</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="py-10 border-y border-white/5 flex flex-wrap gap-x-12 gap-y-6 justify-center md:justify-center opacity-50">
                    <span class="text-[10px] font-black tracking-[0.4em] text-slate-400">FLUTTER</span>
                    <span class="text-[10px] font-black tracking-[0.4em] text-slate-400">DART</span>
                    <span class="text-[10px] font-black tracking-[0.4em] text-slate-400">LARAVEL</span>
                    <span class="text-[10px] font-black tracking-[0.4em] text-slate-400">FIGMA</span>
                </section>

                <section class="pb-20">
                    <div class="relative p-8 md:p-16 rounded-[40px] overflow-hidden bg-gradient-to-br from-slate-900 to-black border border-white/10">
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-20 pointer-events-none"></div>
                        
                        <div class="relative z-10 grid lg:grid-cols-2 gap-12 items-center">
                            <div>
                                <h3 class="serif text-4xl text-white mb-6">Ingin Meninggalkan <span class="italic text-sky-400">Jejak?</span></h3>
                                <p class="text-slate-400 text-sm mb-8 leading-relaxed">Kirim pesan singkat untuk portofolio ini. Jejakmu akan tersimpan di galaksi kecil ini.</p>
                                <a href="{{ route('guestbook.index') }}" class="inline-block px-8 py-4 bg-white text-slate-950 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-sky-400 transition-all transform hover:-translate-y-1">Buka Galaxy →</a>
                            </div>

                            <div class="space-y-4 w-full overflow-hidden">
                                @forelse($messages ?? [] as $message)
                                <div class="comment-card-animate p-5 glass-dark rounded-2xl border border-white/5 w-full">
                                    <p class="text-[12px] text-slate-300 italic leading-relaxed break-words">"{{ $message->isi_pesan }}"</p>
                                    <div class="flex items-center gap-2 mt-4">
                                        <div class="w-4 h-[1px] bg-sky-500"></div>
                                        <p class="text-[10px] text-sky-400 font-bold uppercase">{{ $message->nama }}</p>
                                    </div>
                                </div>
                                @empty
                                <div class="p-10 glass-dark rounded-3xl text-center border border-dashed border-white/10">
                                    <p class="text-slate-500 text-xs italic">Belum ada jejak kosmis di sini... 😿</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>

        <footer class="py-12 text-center border-t border-white/5">
            <p class="text-slate-600 text-[10px] uppercase tracking-[0.5em]">&copy; 2026 Indriani — Rekayasa Perangkat Lunak</p>
        </footer>

        <script>
            // Audio Logic
            const music = document.getElementById('bg-music');
            const btn = document.getElementById('music-btn');
            const icon = document.getElementById('music-icon');

            btn.addEventListener('click', () => {
                if (music.paused) {
                    music.play();
                    icon.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" /></svg>`;
                } else {
                    music.pause();
                    icon.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2" /></svg>`;
                }
            });

            // Project Scroll Logic
            const container = document.getElementById('project-container');
            const nextBtn = document.getElementById('next-btn');
            const prevBtn = document.getElementById('prev-btn');

            nextBtn.addEventListener('click', () => {
                container.scrollBy({ left: 350, behavior: 'smooth' });
            });

            prevBtn.addEventListener('click', () => {
                container.scrollBy({ left: -350, behavior: 'smooth' });
            });
        </script>
    </body>
</html>