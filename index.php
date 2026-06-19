<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✨  Eslatma Panel | Premium Notes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6C5CE7;
            --secondary: #A855F7;
            --accent: #F59E0B;
            --dark: #0F172A;
            --glass: rgba(255, 255, 255, 0.05);
        }

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0F172A 0%, #1E1B4B 50%, #312E81 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animatsion zarralar */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            animation: float 6s infinite ease-in-out;
            opacity: 0.6;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(90deg); }
            50% { transform: translateY(-10px) rotate(180deg); }
            75% { transform: translateY(-30px) rotate(270deg); }
        }

        /* Shisha effekti */
        .glass-morphism {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-8px) rotateX(5deg);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Neon inputlar */
        .neon-input {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .neon-input:focus {
            border-color: #A855F7;
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.4), 0 0 40px rgba(168, 85, 247, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }

        /* Gradient tugmalar */
        .btn-gradient {
            background: linear-gradient(135deg, #6C5CE7 0%, #A855F7 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-gradient:hover::before {
            left: 100%;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(168, 85, 247, 0.5);
        }

        /* Animatsion card */
        .note-card {
            position: relative;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .note-card:hover .note-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .note-actions {
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        /* Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #6C5CE7, #A855F7);
            border-radius: 10px;
        }

        /* Animatsion loader */
        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 10px;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
            30% { transform: translateY(-10px); opacity: 1; }
        }

        /* To'lqinli fon */
        .wave-bg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .wave-bg svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 150px;
        }

        .wave-bg .shape-fill {
            fill: rgba(168, 85, 247, 0.1);
        }

        /* Parallax effect */
        .parallax-card {
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .parallax-card:hover {
            transform: rotateY(5deg) rotateX(5deg);
        }

        /* Progress bar */
        .progress-ring {
            transition: stroke-dashoffset 0.35s;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }

        /* Toast notification */
        .toast {
            animation: slideInRight 0.5s ease-out, fadeOut 0.5s ease-in 2.5s forwards;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    </style>
</head>
<body>
    <!-- Zarralar -->
    <div class="particles" id="particles"></div>

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <!-- Asosiy Konteyner -->
    <div class="relative z-10 min-h-screen p-4 md:p-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header -->
            <div class="text-center mb-8 animate-fadeIn">
                <div class="inline-block glass-morphism rounded-full px-6 py-2 mb-4">
                    <span class="text-purple-300 text-sm">
                        <i class="fas fa-crown mr-2"></i>Premium Eslatma Panel
                    </span>
                </div>
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-4">
                    <span class="bg-gradient-to-r from-purple-400 via-pink-400 to-purple-400 bg-clip-text text-transparent">
                        
                    </span>
                    <span class="text-white"> Eslatmalar</span>
                </h1>
                <p class="text-gray-400 text-lg">Fikrlaringizni professional darajada boshqaring</p>
            </div>

            <!-- Asosiy Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Chap Panel - Yaratish -->
                <div class="lg:col-span-1">
                    <div class="glass-morphism rounded-3xl p-8 sticky top-8">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-feather-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">Yangi Eslatma</h2>
                                <p class="text-gray-400 text-sm">Dahshat g'oyangizni yozing</p>
                            </div>
                        </div>

                        <form id="noteForm" class="space-y-6">
                            <div>
                                <label class="flex items-center gap-2 text-gray-300 text-sm font-medium mb-2">
                                    <i class="fas fa-pen text-purple-400"></i>
                                    Sarlavha
                                </label>
                                <input type="text" 
                                       id="title"
                                       placeholder="Ajoyib sarlavha..."
                                       class="neon-input w-full px-5 py-4 rounded-2xl text-white placeholder-gray-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="flex items-center gap-2 text-gray-300 text-sm font-medium mb-2">
                                    <i class="fas fa-align-left text-purple-400"></i>
                                    Matn
                                </label>
                                <textarea id="content" 
                                          rows="6"
                                          placeholder=" Matnni shu yerga yozing..."
                                          class="neon-input w-full px-5 py-4 rounded-2xl text-white placeholder-gray-500 focus:outline-none resize-none"></textarea>
                            </div>

                            <div>
                                <label class="flex items-center gap-2 text-gray-300 text-sm font-medium mb-3">
                                    <i class="fas fa-palette text-purple-400"></i>
                                    Mavzu rangi
                                </label>
                                <div class="flex gap-3 flex-wrap">
                                    <button type="button" class="color-btn w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500 hover:scale-110 transition-transform ring-2 ring-purple-400" data-color="purple"></button>
                                    <button type="button" class="color-btn w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-500 hover:scale-110 transition-transform" data-color="blue"></button>
                                    <button type="button" class="color-btn w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 hover:scale-110 transition-transform" data-color="green"></button>
                                    <button type="button" class="color-btn w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-red-500 hover:scale-110 transition-transform" data-color="orange"></button>
                                    <button type="button" class="color-btn w-10 h-10 rounded-xl bg-gradient-to-br from-yellow-500 to-amber-500 hover:scale-110 transition-transform" data-color="yellow"></button>
                                    <button type="button" class="color-btn w-10 h-10 rounded-xl bg-gradient-to-br from-gray-700 to-gray-900 hover:scale-110 transition-transform" data-color="dark"></button>
                                </div>
                            </div>

                            <div>
                                <label class="flex items-center gap-2 text-gray-300 text-sm font-medium mb-3">
                                    <i class="fas fa-tag text-purple-400"></i>
                                    Kategoriya
                                </label>
                                <select id="category" class="neon-input w-full px-5 py-4 rounded-2xl text-white bg-transparent focus:outline-none cursor-pointer">
                                    <option value="umumiy" class="bg-gray-900">📋 Umumiy</option>
                                    <option value="ish" class="bg-gray-900">💼 Ish</option>
                                    <option value="shaxsiy" class="bg-gray-900">👤 Shaxsiy</option>
                                    <option value="muhim" class="bg-gray-900">⭐ Muhim</option>
                                    <option value="goya" class="bg-gray-900">💡 G'oya</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-gradient w-full text-white font-bold py-5 rounded-2xl flex items-center justify-center gap-3 text-lg">
                                <i class="fas fa-plus-circle text-xl"></i>
                                Eslatma Yaratish
                            </button>
                        </form>

                        <!-- Tezkor Statistika -->
                        <div class="mt-8 grid grid-cols-3 gap-3">
                            <div class="glass-card rounded-2xl p-4 text-center">
                                <i class="fas fa-sticky-note text-2xl text-purple-400 mb-2"></i>
                                <div class="text-2xl font-bold text-white" id="totalNotes">4</div>
                                <div class="text-xs text-gray-400">Jami</div>
                            </div>
                            <div class="glass-card rounded-2xl p-4 text-center">
                                <i class="fas fa-calendar-check text-2xl text-green-400 mb-2"></i>
                                <div class="text-2xl font-bold text-white" id="todayNotes">2</div>
                                <div class="text-xs text-gray-400">Bugun</div>
                            </div>
                            <div class="glass-card rounded-2xl p-4 text-center">
                                <i class="fas fa-star text-2xl text-yellow-400 mb-2"></i>
                                <div class="text-2xl font-bold text-white" id="importantNotes">1</div>
                                <div class="text-xs text-gray-400">Muhim</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- O'ng Panel - Eslatmalar -->
                <div class="lg:col-span-2">
                    <!-- Qidiruv va Boshqaruv -->
                    <div class="glass-morphism rounded-2xl p-4 mb-6 flex flex-col md:flex-row gap-4">
                        <div class="flex-1 relative">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-purple-400"></i>
                            <input type="text" 
                                   id="searchInput"
                                   placeholder="Eslatmalarni qidirish..."
                                   class="neon-input w-full pl-12 pr-4 py-3 rounded-xl text-white placeholder-gray-500 focus:outline-none">
                        </div>
                        <div class="flex gap-2">
                            <button class="glass-card px-4 py-3 rounded-xl text-gray-300 hover:text-white transition-all">
                                <i class="fas fa-sort-amount-down mr-2"></i>Saralash
                            </button>
                            <button id="viewToggle" class="glass-card px-4 py-3 rounded-xl text-gray-300 hover:text-white transition-all">
                                <i class="fas fa-th-large mr-2"></i>Ko'rinish
                            </button>
                        </div>
                    </div>

                    <!-- Eslatmalar Grid -->
                    <div id="notesContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-[700px] overflow-y-auto custom-scrollbar pr-2">
                        
                        <!-- Eslatma 1 -->
                        <div class="note-card parallax-card bg-gradient-to-br from-purple-600 to-pink-600 rounded-3xl p-6 text-white transform transition-all duration-300 hover:shadow-2xl">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <h3 class="font-bold text-xl">🚀 Yangi loyiha g'oyasi</h3>
                                <div class="note-actions flex gap-2">
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                        <i class="fas fa-star text-yellow-300 text-sm"></i>
                                    </button>
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-red-500/50 transition-all flex items-center justify-center delete-btn">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-white/80 mb-4 relative z-10">Sun'iy intellekt asosidagi yangi platforma yaratish. Foydalanuvchilar uchun qulay interfeys...</p>
                            <div class="flex justify-between items-center relative z-10">
                                <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">
                                    <i class="far fa-clock mr-1"></i>2 soat oldin
                                </span>
                                <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">💡 G'oya</span>
                            </div>
                        </div>

                        <!-- Eslatma 2 -->
                        <div class="note-card parallax-card bg-gradient-to-br from-blue-600 to-cyan-600 rounded-3xl p-6 text-white transform transition-all duration-300 hover:shadow-2xl">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <h3 class="font-bold text-xl">📅 Uchrashuv rejasi</h3>
                                <div class="note-actions flex gap-2">
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                        <i class="fas fa-star text-yellow-300 text-sm"></i>
                                    </button>
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-red-500/50 transition-all flex items-center justify-center delete-btn">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-white/80 mb-4 relative z-10">Dushanba kuni investorlar bilan muhim uchrashuv. Taqdimot tayyorlash kerak...</p>
                            <div class="flex justify-between items-center relative z-10">
                                <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">
                                    <i class="far fa-clock mr-1"></i>5 soat oldin
                                </span>
                                <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">💼 Ish</span>
                            </div>
                        </div>

                        <!-- Eslatma 3 -->
                        <div class="note-card parallax-card bg-gradient-to-br from-emerald-600 to-teal-600 rounded-3xl p-6 text-white transform transition-all duration-300 hover:shadow-2xl">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <h3 class="font-bold text-xl">🏋️ Fitness maqsadlar</h3>
                                <div class="note-actions flex gap-2">
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                        <i class="fas fa-star text-yellow-300 text-sm"></i>
                                    </button>
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-red-500/50 transition-all flex items-center justify-center delete-btn">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-white/80 mb-4 relative z-10">Har kuni ertalab 30 daqiqa yugurish va yoga. Sog'lom ovqatlanish rejasi...</p>
                            <div class="flex justify-between items-center relative z-10">
                                <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">
                                    <i class="far fa-clock mr-1"></i>1 kun oldin
                                </span>
                                <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">👤 Shaxsiy</span>
                            </div>
                        </div>

                        <!-- Eslatma 4 -->
                        <div class="note-card parallax-card bg-gradient-to-br from-orange-600 to-red-600 rounded-3xl p-6 text-white transform transition-all duration-300 hover:shadow-2xl">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <h3 class="font-bold text-xl">📚 O'qish ro'yxati</h3>
                                <div class="note-actions flex gap-2">
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                        <i class="fas fa-star text-yellow-300 text-sm"></i>
                                    </button>
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-red-500/50 transition-all flex items-center justify-center delete-btn">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-white/80 mb-4 relative z-10">Bu oy o'qish kerak: Atomic Habits, Deep Work, The Psychology of Money...</p>
                            <div class="flex justify-between items-center relative z-10">
                                <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">
                                    <i class="far fa-clock mr-1"></i>2 kun oldin
                                </span>
                                <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">⭐ Muhim</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bo'sh holat -->
                    <div id="emptyState" class="hidden glass-morphism rounded-3xl p-16 text-center">
                        <div class="typing-indicator justify-center mb-6">
                            <div class="typing-dot bg-purple-400"></div>
                            <div class="typing-dot bg-pink-400"></div>
                            <div class="typing-dot bg-purple-400"></div>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Hali hech qanday eslatma yo'q</h3>
                        <p class="text-gray-400">Birinchi dahshat eslatmangizni yarating!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Zarralarni yaratish
        function createParticles() {
            const container = document.getElementById('particles');
            const colors = ['#6C5CE7', '#A855F7', '#F59E0B', '#EC4899', '#3B82F6'];
            
            for (let i = 0; i < 30; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                const size = Math.random() * 6 + 2;
                const color = colors[Math.floor(Math.random() * colors.length)];
                
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.backgroundColor = color;
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 6 + 4) + 's';
                
                container.appendChild(particle);
            }
        }

        // Toast bildirishnoma
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            
            const colors = {
                success: 'from-green-500 to-emerald-500',
                error: 'from-red-500 to-pink-500',
                info: 'from-blue-500 to-cyan-500'
            };
            
            toast.className = `toast bg-gradient-to-r ${colors[type]} text-white px-6 py-3 rounded-2xl shadow-2xl flex items-center gap-3`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'times-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // DOM yuklanganda
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            const noteForm = document.getElementById('noteForm');
            const searchInput = document.getElementById('searchInput');
            const colorBtns = document.querySelectorAll('.color-btn');
            let selectedColor = 'purple';
            
            // Rang tanlash
            colorBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    colorBtns.forEach(b => {
                        b.classList.remove('ring-2', 'ring-purple-400');
                    });
                    this.classList.add('ring-2', 'ring-purple-400');
                    selectedColor = this.dataset.color;
                });
            });
            
            // Eslatma qo'shish
            noteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const title = document.getElementById('title').value.trim();
                const content = document.getElementById('content').value.trim();
                const category = document.getElementById('category').value;
                
                if (!title || !content) {
                    showToast('Iltimos, barcha maydonlarni to\'ldiring!', 'error');
                    return;
                }
                
                addNote(title, content, selectedColor, category);
                noteForm.reset();
                updateStats();
                showToast('Eslatma muvaffaqiyatli qo\'shildi! 🎉', 'success');
            });
            
            // Eslatma qo'shish funksiyasi
            function addNote(title, content, color, category) {
                const container = document.getElementById('notesContainer');
                const emptyState = document.getElementById('emptyState');
                
                const colorMap = {
                    purple: 'from-purple-600 to-pink-600',
                    blue: 'from-blue-600 to-cyan-600',
                    green: 'from-emerald-600 to-teal-600',
                    orange: 'from-orange-600 to-red-600',
                    yellow: 'from-yellow-600 to-amber-600',
                    dark: 'from-gray-700 to-gray-900'
                };
                
                const categoryIcons = {
                    umumiy: '📋',
                    ish: '💼',
                    shaxsiy: '👤',
                    muhim: '⭐',
                    goya: '💡'
                };
                
                const noteHTML = `
                    <div class="note-card parallax-card bg-gradient-to-br ${colorMap[color]} rounded-3xl p-6 text-white transform transition-all duration-300 hover:shadow-2xl animate-slideIn">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <h3 class="font-bold text-xl">${title}</h3>
                            <div class="note-actions flex gap-2">
                                <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center star-btn">
                                    <i class="fas fa-star text-yellow-300 text-sm"></i>
                                </button>
                                <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-white/30 transition-all flex items-center justify-center">
                                    <i class="fas fa-edit text-sm"></i>
                                </button>
                                <button class="w-8 h-8 bg-white/20 rounded-lg hover:bg-red-500/50 transition-all flex items-center justify-center delete-btn">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>
                        </div>
                        <p class="text-white/80 mb-4 relative z-10">${content}</p>
                        <div class="flex justify-between items-center relative z-10">
                            <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">
                                <i class="far fa-clock mr-1"></i>Hozirgina
                            </span>
                            <span class="text-xs bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">${categoryIcons[category]} ${category}</span>
                        </div>
                    </div>
                `;
                
                container.insertAdjacentHTML('afterbegin', noteHTML);
                emptyState.classList.add('hidden');
                
                // O'chirish tugmasi eventi
                const newNote = container.firstElementChild;
                const deleteBtn = newNote.querySelector('.delete-btn');
                const starBtn = newNote.querySelector('.star-btn');
                
                deleteBtn.addEventListener('click', function() {
                    newNote.style.transform = 'scale(0.8)';
                    newNote.style.opacity = '0';
                    setTimeout(() => {
                        newNote.remove();
                        updateStats();
                        if (container.children.length === 0) {
                            emptyState.classList.remove('hidden');
                        }
                    }, 300);
                    showToast('Eslatma o\'chirildi', 'info');
                });
                
                starBtn.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    icon.classList.toggle('fas');
                    icon.classList.toggle('far');
                    if (icon.classList.contains('fas')) {
                        showToast('Eslatma muhimlarga qo\'shildi ⭐', 'success');
                    }
                });
            }
            
            // Statistika yangilash
            function updateStats() {
                const notes = document.querySelectorAll('.note-card');
                document.getElementById('totalNotes').textContent = notes.length;
                document.getElementById('todayNotes').textContent = Math.min(notes.length, Math.floor(Math.random() * notes.length + 1));
                document.getElementById('importantNotes').textContent = document.querySelectorAll('.fa-star.fas').length;
            }
            
            // Qidiruv
            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase();
                const notes = document.querySelectorAll('.note-card');
                
                notes.forEach(note => {
                    const title = note.querySelector('h3')?.textContent.toLowerCase() || '';
                    const content = note.querySelector('p')?.textContent.toLowerCase() || '';
                    
                    note.style.display = title.includes(term) || content.includes(term) ? '' : 'none';
                });
            });
            
            // O'chirish tugmalari uchun event (mavjud eslatmalar)
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const note = this.closest('.note-card');
                    note.style.transform = 'scale(0.8)';
                    note.style.opacity = '0';
                    setTimeout(() => {
                        note.remove();
                        updateStats();
                    }, 300);
                    showToast('Eslatma o\'chirildi', 'info');
                });
            });
            
            // Ko'rinish o'zgartirish
            document.getElementById('viewToggle').addEventListener('click', function() {
                const container = document.getElementById('notesContainer');
                container.classList.toggle('grid-cols-1');
                container.classList.toggle('md:grid-cols-2');
            });
        });
    </script>
</body>
</html>