<?php
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Content-Security-Policy: default-src 'self' unpkg.com cdn.tailwindcss.com fonts.googleapis.com fonts.gstatic.com; img-src 'self' data:; style-src 'self' 'unsafe-inline' fonts.googleapis.com;");
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rolling Paper | 마음을 전하는 따뜻한 공간</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js"></script>
</head>
<body x-data="rollingPaper" :class="currentTheme">
    
    <!-- Hero Background Image (Fixed) -->
    <div class="hero-bg"></div>

    <!-- Navigation -->
    <nav class="glass-panel sticky top-0 z-[100] py-4 px-8 flex justify-between items-center bg-white/40">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg cursor-pointer hover:scale-110 transition-transform" @click="openSplash()">
                <span class="text-white text-xl">📝</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 flex items-center gap-2">
                Rolling Paper
                <button @click="openSplash()" class="text-indigo-400 hover:text-indigo-600 transition-colors" title="마을 소개 보기">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </button>
            </h1>
        </div>

        <!-- View & Theme Switchers -->
        <div class="flex items-center gap-6">
            <!-- Themes -->
            <div class="flex gap-1.5 p-1 bg-slate-100/50 rounded-2xl border border-slate-200/50">
                <button @click="setTheme('theme-default')" :class="currentTheme === 'theme-default' ? 'bg-white shadow-sm ring-1 ring-slate-200' : 'hover:bg-white/50'" class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all">기본</button>
                <button @click="setTheme('theme-ocean')" :class="currentTheme === 'theme-ocean' ? 'bg-sky-500 text-white shadow-md' : 'hover:bg-sky-100'" class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all">바다</button>
                <button @click="setTheme('theme-city')" :class="currentTheme === 'theme-city' ? 'bg-slate-800 text-white shadow-md' : 'hover:bg-slate-700'" class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all">도시</button>
            </div>

            <div class="h-6 w-px bg-slate-200"></div>

            <!-- View Toggle -->
            <div class="flex gap-1.5 p-1 bg-slate-100/50 rounded-2xl border border-slate-200/50">
                <button @click="setView('collective')" :class="currentView === 'collective' ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-indigo-50'" class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                    <span>모아보기</span>
                </button>
                <button @click="setView('expanded')" :class="currentView === 'expanded' ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-indigo-50'" class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                    <span>펼쳐보기</span>
                </button>
            </div>
        </div>

        <button 
            @click="formOpen = true"
            class="btn-glaze flex items-center gap-2 group"
        >
            <span class="text-white">메세지 남기기</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </button>
    </nav>

    <!-- Content Area -->
    <main class="max-w-7xl mx-auto px-6 py-12">
        
        <!-- Header Section -->
        <header class="text-center mb-16 space-y-4">
            <span class="inline-block px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-sm font-semibold tracking-wide uppercase">Warmness in words</span>
            <h2 class="text-5xl font-extrabold text-slate-900">당신의 진심을 남겨주세요</h2>
            <p class="text-slate-500 text-lg max-w-xl mx-auto">일상 속 작은 따뜻함이 모여 큰 감동이 됩니다. 소중한 사람들에게 마음을 자유롭게 표현해보세요.</p>
        </header>

        <!-- Loading Spinner -->
        <template x-if="loading">
            <div class="flex justify-center items-center py-24">
                <div class="relative w-16 h-16">
                    <div class="absolute inset-0 border-4 border-indigo-100 rounded-full"></div>
                    <div class="absolute inset-0 border-4 border-indigo-600 rounded-full border-t-transparent animate-spin"></div>
                </div>
            </div>
        </template>

        <!-- Messages Grid -->
        <template x-if="!loading && messages.length > 0">
            <div>
                <!-- 1. Collective View (Cute UI) -->
                <div x-show="currentView === 'collective'" class="masonry-layout">
                    <template x-for="message in messages" :key="message.id">
                        <div class="masonry-item">
                            <div 
                                @click="openMessage(message)"
                                class="premium-card group cursor-pointer"
                                :class="message.color_scheme"
                            >
                                <div class="absolute top-4 right-4 text-[10px] text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity" x-text="new Date(message.created_at).toLocaleDateString()"></div>
                                <!-- Short Preview -->
                                <p class="handwriting text-2xl leading-relaxed text-slate-800 pt-6 pb-6 line-clamp-1" x-text="message.content"></p>
                                <div class="flex items-center gap-2 border-t border-slate-100 pt-3">
                                    <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500" x-text="message.sender[0]"></div>
                                    <span class="text-sm font-bold text-slate-700" x-text="message.sender"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- 2. Expanded View (Cool UI) -->
                <div x-show="currentView === 'expanded'" class="expanded-list">
                    <template x-for="message in messages" :key="message.id">
                        <div class="expanded-item group" :class="message.color_scheme">
                            <div class="flex justify-between items-start mb-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center text-xl font-bold text-indigo-600 shadow-sm" x-text="message.sender[0]"></div>
                                    <div>
                                        <h4 class="text-xl font-bold text-slate-900" x-text="message.sender"></h4>
                                        <p class="text-sm text-slate-400" x-text="new Date(message.created_at).toLocaleString()"></p>
                                    </div>
                                </div>
                                <span class="text-5xl text-indigo-50/50 group-hover:text-indigo-100 transition-colors">"</span>
                            </div>
                            <!-- Full Text -->
                            <p class="handwriting expanded-content text-slate-800" x-text="message.content"></p>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        <!-- Empty State (Enhanced) -->
        <template x-if="!loading && messages.length === 0">
            <div class="text-center py-32 empty-glow">
                <div class="inline-block mb-6 p-6 rounded-3xl bg-white shadow-xl">
                    <span class="text-6xl">✨</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">아직 도착한 소식이 없네요</h3>
                <p class="text-slate-500 mb-8">첫 번째 따뜻한 한마디의 주인공이 되어보세요!</p>
                <button 
                    @click="formOpen = true"
                    class="btn-glaze"
                >
                    첫 메세지 작성하기
                </button>
            </div>
        </template>
    </main>

    <!-- Modal: Expanded View -->
    <div 
        x-show="modalOpen" 
        class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
    >
        <div 
            @click.away="closeModal()"
            class="w-full max-w-2xl bg-white p-12 rounded-[40px] shadow-2xl relative overflow-hidden"
            :class="selectedMessage?.color_scheme"
        >
            <button @click="closeModal()" class="absolute top-8 right-8 w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 text-slate-400 hover:text-slate-800 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            
            <div class="space-y-8">
                <div class="handwriting text-4xl leading-relaxed text-slate-800" x-text="selectedMessage?.content"></div>
                <div class="flex items-center justify-between pt-8 border-t border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-white shadow-sm flex items-center justify-center font-bold text-indigo-600 border border-slate-100" x-text="selectedMessage?.sender ? selectedMessage.sender[0] : ''"></div>
                        <div>
                            <p class="font-bold text-slate-900 text-lg" x-text="selectedMessage?.sender"></p>
                            <p class="text-slate-400 text-sm" x-text="selectedMessage ? new Date(selectedMessage.created_at).toLocaleString() : ''"></p>
                        </div>
                    </div>
                    <span class="text-4xl text-indigo-100">"</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Write Form -->
    <div 
        x-show="formOpen" 
        class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md"
        x-cloak
    >
        <div 
            @click.away="formOpen = false"
            class="w-full max-w-xl bg-white p-10 rounded-[40px] shadow-2xl"
        >
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-extrabold text-slate-900">당신의 마음을 나누세요</h2>
                <button @click="formOpen = false" class="text-slate-300 hover:text-slate-500 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="submitMessage" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">전하는 사람</label>
                    <input 
                        type="text" 
                        x-model="newSender"
                        placeholder="이름이나 별명을 입력하세요"
                        class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all placeholder:text-slate-300"
                    >
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">따뜻한 소식</label>
                    <div class="mb-3 flex flex-wrap gap-2 p-3 bg-slate-50 rounded-2xl">
                        <template x-for="emo in emojis" :key="emo">
                            <button 
                                type="button" 
                                @click="newContent += emo"
                                class="text-xl hover:scale-125 transition-transform"
                                x-text="emo"
                            ></button>
                        </template>
                    </div>
                    <textarea 
                        x-model="newContent"
                        rows="4"
                        placeholder="전하고 싶은 진심을 담아주세요..."
                        class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all handwriting text-2xl placeholder:text-slate-300"
                        required
                    ></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-4 text-center">무드가 느껴지는 색조 선택</label>
                    <div class="flex justify-center gap-4">
                        <template x-for="color in colors" :key="color.id">
                            <button 
                                type="button"
                                @click="newColor = color.id"
                                :class="[color.id === 'bg-paper-white' ? 'bg-white' : (color.id === 'bg-paper-yellow' ? 'bg-amber-100' : (color.id === 'bg-paper-blue' ? 'bg-sky-100' : (color.id === 'bg-paper-pink' ? 'bg-rose-100' : 'bg-emerald-100'))), newColor === color.id ? 'ring-4 ring-indigo-500 ring-offset-4 scale-110' : 'hover:scale-105']"
                                class="w-12 h-12 rounded-full border border-slate-100 cursor-pointer transition-all shadow-sm"
                                :title="color.label"
                            ></button>
                        </template>
                    </div>
                </div>

                <div class="pt-4">
                    <button 
                        type="submit"
                        class="w-full py-5 btn-glaze text-xl font-bold rounded-[20px]"
                    >
                        마음 보내기 ✨
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer class="text-center py-12 text-slate-400 text-sm">
        <p>© 2026 Premium Rolling Paper. All rights reserved.</p>
    </footer>

    <!-- Splash Modal -->
    <div 
        x-show="splashOpen" 
        class="fixed inset-0 z-[300] flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-xl"
        x-cloak
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
    >
        <div 
            class="w-full max-w-xl bg-white rounded-[40px] shadow-2xl overflow-hidden relative"
            x-transition:enter="transition ease-out duration-500 delay-200"
            x-transition:enter-start="opacity-0 translateY-20"
            x-transition:enter-end="opacity-100 translateY-0"
        >
            <div class="aspect-square w-full overflow-hidden bg-slate-100">
                <img src="assets/img/splash_characters_cafe.png" alt="Splash" class="w-full h-full object-cover">
            </div>
            <div class="p-10 text-center space-y-6">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-2">따뜻한 마음의 마을에 오신 것을 환영해요!</h2>
                    <p class="text-slate-500">소중한 친구들에게 전하는 정성 어린 메세지,<br>지금 바로 시작해보세요.</p>
                </div>
                <button 
                    @click="closeSplash()"
                    class="w-full py-5 btn-glaze text-xl font-bold rounded-2xl shadow-xl hover:shadow-2xl transition-all"
                >
                    마을 입장하기 ✨
                </button>
            </div>
        </div>
    </div>

</body>
</html>
