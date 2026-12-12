<x-public-layout title="Tanya Petra — Asisten Perpustakaan Desa Kampung Taman Barang">
    <div
        x-data="{
            scenarios: @js($scenarios),
            askUrl: @js(route('public.assistant.ask', [], false)),
            csrfToken: document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '',
            userMode: 'anak',
            conversations: [],
            activeConversationId: null,
            sidebarOpen: false,
            questionInput: '',
            isLoading: false,
            errorMessage: '',
            messages: [],
            get modePrompts() {
                if (this.userMode === 'anak') {
                    return [
                        'Mau baca buku yang seru dong!',
                        'Ada buku tentang hewan?',
                        'Ada cerita anak atau dongeng?',
                        'Ada buku tentang tata surya?',
                    ];
                }
                return [
                    'Rekomendasi buku fiksi atau cerita rakyat?',
                    'Ada buku tentang budidaya atau pertanian?',
                    'Apakah ada buku kesehatan atau parenting?',
                    'Ada buku sejarah atau wawasan umum?',
                ];
            },
            greetingForMode(mode) {
                if (mode === 'anak') {
                    return 'Hai teman baca! Yuk ngobrol dengan Petra di Mode Anak. Ketik judul buku atau cerita seru yang kamu suka—Petra bakal jawab pakai kata-kata yang gampang dipahami!';
                }
                return 'Halo! Anda sedang menggunakan Mode Umum. Silakan ketik judul buku, penulis, atau topik bacaan untuk mendapatkan informasi stok, lokasi rak, dan penjelasan yang lebih terperinci.';
            },
            init() {
                try {
                    const savedMode = localStorage.getItem('perpus_assistant_mode_v1');
                    if (savedMode === 'anak' || savedMode === 'umum') {
                        this.userMode = savedMode;
                    }
                    const saved = localStorage.getItem('perpus_assistant_sessions_v1');
                    if (saved) {
                        const parsed = JSON.parse(saved);
                        if (Array.isArray(parsed)) {
                            this.conversations = parsed;
                        }
                    }
                } catch (e) {}

                const initialQuestion = @js($initialQuestion);
                const initialScenarioKey = @js($initialScenario);

                if (initialQuestion) {
                    this.startNewConversation(false);
                    this.submitQuestionText(initialQuestion);
                } else if (initialScenarioKey && this.scenarios[initialScenarioKey]) {
                    this.startNewConversation(false);
                    this.submitQuestionText(this.scenarios[initialScenarioKey].pertanyaan);
                } else if (this.conversations.length > 0) {
                    this.loadConversation(this.conversations[0]);
                } else {
                    this.startNewConversation(false);
                }
            },
            setUserMode(mode) {
                if (mode !== 'anak' && mode !== 'umum') return;
                this.userMode = mode;
                try {
                    localStorage.setItem('perpus_assistant_mode_v1', mode);
                } catch (e) {}
                if (this.messages.length === 1 && !this.messages[0].payload) {
                    this.messages[0].intro = this.greetingForMode(mode);
                    this.messages[0].mode = mode;
                }
            },
            persistConversations() {
                try {
                    localStorage.setItem('perpus_assistant_sessions_v1', JSON.stringify(this.conversations.slice(0, 10)));
                } catch (e) {}
            },
            startNewConversation(closeSidebar = true) {
                this.activeConversationId = 'sesi-' + Date.now();
                this.errorMessage = '';
                this.messages = [
                    {
                        id: Date.now(),
                        role: 'assistant',
                        mode: this.userMode,
                        time: this.userMode === 'anak' ? 'Mode Anak • Sahabat Baca' : 'Mode Umum • Layanan Referensi',
                        intro: this.greetingForMode(this.userMode),
                        payload: null,
                    }
                ];
                this.questionInput = '';
                if (closeSidebar) this.sidebarOpen = false;
            },
            loadConversation(conv) {
                this.activeConversationId = conv.id;
                this.messages = Array.isArray(conv.messages) ? [...conv.messages] : [];
                this.errorMessage = '';
                this.sidebarOpen = false;
            },
            askScenario(key) {
                const scenario = this.scenarios[key];
                if (!scenario) return;
                this.submitQuestionText(scenario.pertanyaan);
            },
            saveCurrentSession(firstQuestion) {
                const idx = this.conversations.findIndex(c => c.id === this.activeConversationId);
                const summaryTitle = firstQuestion.length > 42 ? firstQuestion.slice(0, 42) + '...' : firstQuestion;
                const entry = {
                    id: this.activeConversationId,
                    judul: idx >= 0 ? this.conversations[idx].judul : summaryTitle,
                    waktu: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                    messages: this.messages,
                };
                if (idx >= 0) {
                    this.conversations.splice(idx, 1, entry);
                } else {
                    this.conversations.unshift(entry);
                }
                this.persistConversations();
            },
            async submitQuestionText(text) {
                const cleanText = (text || '').trim();
                if (!cleanText || this.isLoading) return;

                if (!this.activeConversationId) {
                    this.startNewConversation(false);
                }

                this.errorMessage = '';
                this.messages.push({
                    id: Date.now(),
                    role: 'user',
                    mode: this.userMode,
                    time: this.userMode === 'anak' ? 'Mode Anak' : 'Mode Umum',
                    text: cleanText,
                });

                this.questionInput = '';
                this.isLoading = true;
                this.$nextTick(() => {
                    const feed = this.$refs.chatFeed;
                    if (feed) feed.scrollTop = feed.scrollHeight;
                });

                try {
                    const response = await fetch(this.askUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                        body: JSON.stringify({
                            pertanyaan: cleanText,
                            mode: this.userMode,
                        }),
                    });

                    let data = null;
                    try {
                        data = await response.json();
                    } catch (_) {
                        data = null;
                    }

                    if (!response.ok) {
                        if (response.status === 419) {
                            this.errorMessage = 'Sesi halaman sudah kedaluwarsa. Silakan muat ulang halaman lalu coba lagi.';
                        } else {
                            this.errorMessage = data?.message || 'Maaf, pertanyaan tidak dapat diproses saat ini.';
                        }
                    } else if (!data) {
                        this.errorMessage = 'Respons server tidak valid. Silakan coba lagi.';
                    } else {
                        const activeMode = data.mode === 'anak' ? 'anak' : 'umum';
                        const badgeText = activeMode === 'anak'
                            ? 'Mode Anak • Bahasa Santai & Ceria'
                            : 'Mode Umum • Informasi Terperinci';

                        this.messages.push({
                            id: Date.now() + 1,
                            role: 'assistant',
                            mode: activeMode,
                            time: badgeText,
                            intro: data.jawaban_pengantar,
                            payload: data,
                        });
                        this.saveCurrentSession(cleanText);
                    }
                } catch (err) {
                    this.errorMessage = 'Gagal terhubung ke server Asisten Perpustakaan. Silakan coba lagi.';
                } finally {
                    this.isLoading = false;
                    this.$nextTick(() => {
                        const feed = this.$refs.chatFeed;
                        if (feed) feed.scrollTop = feed.scrollHeight;
                    });
                }
            }
        }"
        :class="userMode === 'anak' ? 'bg-[#FFF9E8]' : 'bg-[#F2F6F5]'"
        class="pb-14 transition-colors duration-300"
    >
        {{-- Tajuk Meja Bantuan Pustakawan (Tema Kontras Mode Anak vs Mode Umum) --}}
        <section
            :class="userMode === 'anak'
                ? 'bg-gradient-to-r from-[#EE6C45] via-[#F28238] to-[#F4A62A] border-tanah'
                : 'bg-gradient-to-r from-[#134E42] via-[#1B6454] to-[#1D4E6E] border-langit'"
            class="text-white border-b-4 transition-all duration-300"
        >
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-9 sm:py-11 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-start sm:items-center gap-6 max-w-3xl">
                    <div
                        :class="userMode === 'anak' ? 'rounded-full bg-white/25 p-2 ring-4 ring-tanah/70' : 'rounded-2xl bg-white/10 p-2 border border-white/20'"
                        class="hidden sm:flex items-center justify-center shrink-0 transition-all"
                    >
                        <img src="{{ asset('images/petra-avatar.png') }}" alt="Ikon Petra Asisten Perpustakaan" class="w-24 h-24 sm:w-28 sm:h-28 object-contain drop-shadow-[0_10px_18px_rgba(0,0,0,0.22)]">
                    </div>
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-tanah px-3.5 py-0.5 text-xs font-extrabold uppercase tracking-wider text-tinta">
                                Asisten Perpustakaan
                            </span>
                            <span
                                :class="userMode === 'anak' ? 'bg-white text-terakota-dark' : 'bg-white/20 text-white border border-white/25'"
                                class="rounded-full px-3.5 py-0.5 text-xs font-extrabold"
                                x-text="userMode === 'anak' ? 'MODE ANAK • SANTAI & CERIA' : 'MODE UMUM • LENGKAP & INFORMATIF'"
                            >
                                MODE ANAK • SANTAI &amp; CERIA
                            </span>
                        </div>
                        <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
                            Tanya Petra
                        </h1>
                        <p
                            class="text-base sm:text-lg font-medium leading-relaxed text-white/95"
                            x-text="userMode === 'anak'
                                ? 'Hai! Lagi cari cerita seru atau buku bergambar? Ngobrol sama Petra pakai bahasa santai saja—nanti Petra carikan buku seru dan teman bacaannya di rak!'
                                : 'Layanan informasi koleksi Perpustakaan Desa Kampung Taman Barang. Ajukan pencarian berdasarkan judul, penulis, atau subjek untuk memperoleh rincian stok, kode buku, lokasi rak, serta rekomendasi koleksi terkait.'"
                        ></p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <button
                        type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        class="lg:hidden rounded-xl bg-white/20 px-4 py-2.5 text-sm font-bold text-white hover:bg-white/30"
                    >
                        Riwayat Percakapan
                    </button>
                    <button
                        type="button"
                        @click="startNewConversation()"
                        :class="userMode === 'anak' ? 'rounded-full bg-white text-terakota-dark hover:bg-tanah-soft' : 'rounded-xl bg-tanah text-tinta hover:bg-[#F7B546]'"
                        class="inline-flex items-center justify-center gap-2 py-3 px-6 text-base font-extrabold shadow-buku transition-all"
                    >
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.5v7M8.5 12h7" />
                        </svg>
                        <span>Percakapan Baru</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- Pemilih Mode Pengguna yang Menonjol Sebelum Bertanya (Mode Anak vs Mode Umum) --}}
        <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pt-6" aria-label="Pilih Mode Jawaban Asisten">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <button
                    type="button"
                    @click="setUserMode('anak')"
                    :aria-pressed="(userMode === 'anak').toString()"
                    :class="userMode === 'anak'
                        ? 'border-4 border-terakota bg-gradient-to-r from-[#FFF0DC] to-[#FFE4B8] shadow-buku-hover scale-[1.01]'
                        : 'border-2 border-kertas-garis bg-white/90 hover:border-tanah opacity-85 hover:opacity-100'"
                    class="rounded-3xl p-4 sm:p-5 text-left flex items-center gap-4 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-terakota"
                >
                    <span
                        :class="userMode === 'anak' ? 'bg-terakota text-white' : 'bg-terakota-soft text-terakota-dark'"
                        class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl shadow-sm transition-colors"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" d="M8.5 14.5s1.3 2 3.5 2 3.5-2 3.5-2" />
                            <circle cx="9.5" cy="10" r="1" fill="currentColor" />
                            <circle cx="14.5" cy="10" r="1" fill="currentColor" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-serif text-lg sm:text-xl font-bold text-tinta">Mode Anak</span>
                            <span
                                :class="userMode === 'anak' ? 'bg-terakota text-white' : 'bg-kertas-gading text-tinta-abu'"
                                class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wider"
                                x-text="userMode === 'anak' ? 'Aktif' : 'Pilih'"
                            ></span>
                        </div>
                        <p class="mt-0.5 text-xs sm:text-sm font-medium text-tinta-abu">
                            Tampilan ceria &amp; hangat, kalimat pendek santai, mudah dipahami anak-anak SD.
                        </p>
                    </div>
                </button>

                <button
                    type="button"
                    @click="setUserMode('umum')"
                    :aria-pressed="(userMode === 'umum').toString()"
                    :class="userMode === 'umum'
                        ? 'border-4 border-pinus bg-gradient-to-r from-[#E6F4F0] to-[#E2EFF7] shadow-buku-hover scale-[1.01]'
                        : 'border-2 border-kertas-garis bg-white/90 hover:border-pinus/50 opacity-85 hover:opacity-100'"
                    class="rounded-2xl p-4 sm:p-5 text-left flex items-center gap-4 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
                >
                    <span
                        :class="userMode === 'umum' ? 'bg-pinus text-white' : 'bg-pinus-soft text-pinus-dark'"
                        class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl shadow-sm transition-colors"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 6.5A2.5 2.5 0 0 1 4.5 4H11v16H4.5A2.5 2.5 0 0 1 2 17.5v-11Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M22 6.5A2.5 2.5 0 0 0 19.5 4H13v16h6.5a2.5 2.5 0 0 0 2.5-2.5v-11Z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-serif text-lg sm:text-xl font-bold text-tinta">Mode Umum</span>
                            <span
                                :class="userMode === 'umum' ? 'bg-pinus text-white' : 'bg-kertas-gading text-tinta-abu'"
                                class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wider"
                                x-text="userMode === 'umum' ? 'Aktif' : 'Pilih'"
                            ></span>
                        </div>
                        <p class="mt-0.5 text-xs sm:text-sm font-medium text-tinta-abu">
                            Tampilan katalog rapi &amp; terstruktur, menampilkan kode buku, rak, stok, dan detail lengkap.
                        </p>
                    </div>
                </button>
            </div>
            <p class="mt-2 text-center text-xs font-semibold text-tinta-abu">
                Catatan: Pilihan mode mengatur gaya bahasa dan tampilan jawaban (bukan pemeriksaan usia).
            </p>
        </section>

        {{-- Tata Letak Utama --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pt-6 grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            {{-- Panel Samping: Riwayat & Ide Pertanyaan --}}
            <aside
                :class="sidebarOpen ? 'block' : 'hidden lg:block'"
                class="lg:col-span-4 space-y-6"
                aria-label="Panel Mode dan Riwayat Percakapan"
            >
                <div
                    :class="userMode === 'anak' ? 'rounded-3xl border-2 border-tanah/70 bg-white' : 'rounded-xl border border-pinus/30 bg-white'"
                    class="overflow-hidden shadow-buku transition-all"
                >
                    <div
                        :class="userMode === 'anak' ? 'bg-gradient-to-r from-terakota to-[#EA9328]' : 'bg-pinus-dark'"
                        class="px-5 py-3.5 flex items-center justify-between text-white transition-colors"
                    >
                        <h2 class="font-serif text-lg font-bold text-white" x-text="userMode === 'anak' ? 'Obrolan Kamu' : 'Riwayat Konsultasi'">Riwayat Percakapan</h2>
                        <span class="text-xs font-bold text-tanah-soft" x-text="userMode === 'anak' ? 'Simpan Otomatis' : 'Sesi Browser'"></span>
                    </div>

                    <div class="p-4 space-y-3">
                        <template x-if="conversations.length > 0">
                            <ul class="space-y-2">
                                <template x-for="conv in conversations" :key="conv.id">
                                    <li>
                                        <button
                                            type="button"
                                            @click="loadConversation(conv)"
                                            class="w-full text-left rounded-xl border-2 px-4 py-3 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
                                            :class="activeConversationId === conv.id
                                                ? 'border-pinus bg-pinus-soft text-pinus-dark'
                                                : 'border-kertas-garis bg-kertas hover:bg-kertas-gading text-tinta'"
                                        >
                                            <span class="block text-sm font-bold leading-snug" x-text="conv.judul"></span>
                                            <span class="block mt-0.5 text-xs font-semibold text-tinta-abu" x-text="conv.waktu"></span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </template>

                        <template x-if="conversations.length === 0">
                            <p class="text-xs text-tinta-abu py-2">
                                Belum ada riwayat percakapan di browser ini. Coba kirim pertanyaan pertama kamu!
                            </p>
                        </template>

                        <p class="text-xs leading-relaxed text-tinta-abu border-t border-kertas-garis pt-3">
                            Obrolanmu tersimpan di perangkat ini supaya gampang dibuka lagi kapan saja.
                        </p>
                    </div>
                </div>

                {{-- Pintasan Uji Pertanyaan --}}
                <div
                    :class="userMode === 'anak' ? 'rounded-3xl border-2 border-tanah/70 bg-white' : 'rounded-xl border border-pinus/30 bg-white'"
                    class="p-5 space-y-3 shadow-buku transition-all"
                >
                    <h2
                        class="font-serif text-lg font-bold text-tinta border-b border-kertas-garis pb-2"
                        x-text="userMode === 'anak' ? 'Coba Tanya Ini Yuk!' : 'Skenario Uji Katalog'"
                    ></h2>
                    <p
                        class="text-sm font-medium leading-relaxed text-tinta-abu"
                        x-text="userMode === 'anak' ? 'Klik salah satu topik seru di bawah ini ya:' : 'Klik skenario di bawah untuk menguji status stok & alternatif E-book:'"
                    ></p>
                    <div class="space-y-2">
                        <button type="button" @click="askScenario('hewan')" class="w-full text-left rounded-xl border border-status-tersedia/35 bg-status-tersediaBg px-3.5 py-2.5 text-xs sm:text-sm font-bold text-tinta hover:border-status-tersedia">
                            Cari buku tentang hewan
                        </button>
                        <button type="button" @click="askScenario('tata_surya')" class="w-full text-left rounded-xl border border-tanah/60 bg-tanah-soft px-3.5 py-2.5 text-xs sm:text-sm font-bold text-tinta hover:border-tanah-tua">
                            Cari buku tentang tata surya
                        </button>
                        <button type="button" @click="askScenario('tidak_ada_dengan_ebook')" class="w-full text-left rounded-xl border border-langit/40 bg-langit-soft px-3.5 py-2.5 text-xs sm:text-sm font-bold text-tinta hover:border-langit">
                            Cari buku robotika dasar
                        </button>
                        <button type="button" @click="askScenario('tidak_ada_tanpa_ebook')" class="w-full text-left rounded-xl border border-kertas-garis bg-kertas px-3.5 py-2.5 text-xs sm:text-sm font-bold text-tinta hover:border-tinta-abu">
                            Cari buku budidaya ikan hias
                        </button>
                    </div>
                </div>
            </aside>

            {{-- Area Percakapan Utama --}}
            <section
                :class="userMode === 'anak'
                    ? 'rounded-[28px] border-4 border-tanah bg-[#FFFDF7] shadow-buku-hover'
                    : 'rounded-xl border border-pinus/35 bg-white shadow-buku'"
                class="lg:col-span-8 overflow-hidden flex flex-col min-h-[600px] transition-all"
                aria-label="Area Percakapan Asisten Perpustakaan"
            >
                <div
                    :class="userMode === 'anak' ? 'bg-gradient-to-r from-[#FFF2D9] to-[#FFE7C2] border-b-2 border-tanah/50' : 'bg-[#EAF3F0] border-b border-pinus/20'"
                    class="px-5 sm:px-6 py-4 space-y-2 transition-colors"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p
                            :class="userMode === 'anak' ? 'text-terakota-dark' : 'text-pinus-dark'"
                            class="text-xs font-extrabold uppercase tracking-wider"
                            x-text="userMode === 'anak' ? 'Klik Ide Cerita Seru untuk Anak:' : 'Pencarian Cepat Koleksi (Mode Umum):'"
                        ></p>
                        <span
                            :class="userMode === 'anak' ? 'bg-terakota text-white' : 'bg-pinus text-white'"
                            class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider"
                            x-text="userMode === 'anak' ? 'Bahasa Ceria' : 'Detail Katalog'"
                        ></span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="promptText in modePrompts" :key="promptText">
                            <button
                                type="button"
                                @click="submitQuestionText(promptText)"
                                :class="userMode === 'anak'
                                    ? 'rounded-full border-2 border-terakota/35 bg-white hover:border-terakota hover:bg-terakota-soft/40 text-sm px-4 py-1.5'
                                    : 'rounded-lg border border-pinus/30 bg-white hover:border-pinus hover:bg-pinus-soft text-xs sm:text-sm px-3.5 py-1.5'"
                                class="font-bold text-tinta shadow-sm transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
                                x-text="promptText"
                            ></button>
                        </template>
                    </div>
                </div>

                {{-- Daftar Pesan & Kartu Rekomendasi --}}
                <div x-ref="chatFeed" class="flex-1 p-5 sm:p-6 space-y-6 overflow-y-auto max-h-[580px]">
                    <template x-for="msg in messages" :key="msg.id">
                        <div>
                            <template x-if="msg.role === 'user'">
                                <div
                                    :class="(msg.mode || userMode) === 'anak'
                                        ? 'border-2 border-tanah bg-[#FFE9C7] rounded-3xl ml-0 sm:ml-8'
                                        : 'border border-pinus/30 bg-[#EAF4F1] rounded-xl ml-0 sm:ml-8'"
                                    class="px-5 py-4 space-y-1"
                                >
                                    <div
                                        :class="(msg.mode || userMode) === 'anak' ? 'text-terakota-dark' : 'text-pinus-dark'"
                                        class="flex items-center justify-between gap-2 text-xs font-extrabold"
                                    >
                                        <span x-text="(msg.mode || userMode) === 'anak' ? 'Pertanyaan Kamu' : 'Pertanyaan Pengunjung'"></span>
                                        <span x-text="msg.time"></span>
                                    </div>
                                    <p
                                        :class="(msg.mode || userMode) === 'anak' ? 'text-lg sm:text-xl' : 'text-base'"
                                        class="font-bold text-tinta"
                                        x-text="msg.text"
                                    ></p>
                                </div>
                            </template>

                            <template x-if="msg.role === 'assistant'">
                                <div
                                    :class="(msg.payload?.mode || msg.mode || userMode) === 'anak'
                                        ? 'border-terakota'
                                        : 'border-pinus'"
                                    class="space-y-3 border-l-4 pl-4 sm:pl-5"
                                >
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-bold text-tinta-abu">
                                        <span class="inline-flex items-center gap-2">
                                            <img
                                                x-show="(msg.payload?.mode || msg.mode || userMode) === 'anak'"
                                                src="{{ asset('images/petra-avatar.png') }}"
                                                alt=""
                                                class="h-6 w-6 object-contain"
                                            >
                                            <span :class="(msg.payload?.mode || msg.mode || userMode) === 'anak' ? 'text-terakota-dark text-sm font-extrabold' : 'text-pinus-dark font-bold'" x-text="(msg.payload?.mode || msg.mode || userMode) === 'anak' ? 'Kata Petra:' : 'Respons Asisten Perpustakaan'"></span>
                                        </span>
                                        <span
                                            :class="(msg.payload?.mode || msg.mode || userMode) === 'anak'
                                                ? 'bg-terakota-soft text-terakota-dark rounded-full px-2.5 py-0.5'
                                                : 'bg-pinus-soft text-pinus-dark rounded-md px-2.5 py-0.5'"
                                            x-text="msg.time"
                                        ></span>
                                    </div>

                                    <p
                                        :class="(msg.payload?.mode || msg.mode || userMode) === 'anak' ? 'text-lg sm:text-xl font-bold' : 'text-sm sm:text-base font-medium'"
                                        class="leading-relaxed text-tinta"
                                        x-text="msg.intro"
                                    ></p>

                                    <template x-if="msg.payload && msg.payload.kondisi === 1">
                                        <x-assistant-result-found />
                                    </template>

                                    <template x-if="msg.payload && msg.payload.kondisi === 2">
                                        <x-assistant-result-empty-stock />
                                    </template>

                                    <template x-if="msg.payload && msg.payload.kondisi === 3">
                                        <x-assistant-result-not-found />
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>

                    <div x-show="isLoading" x-cloak class="border-l-4 border-pinus pl-4 sm:pl-5 py-2" role="status" aria-live="polite">
                        <p class="text-base font-bold text-pinus-dark">
                            Petra lagi mencarikan buku dan cerita yang cocok buat kamu...
                        </p>
                    </div>

                    <div x-show="errorMessage" x-cloak role="alert" class="rounded-xl border border-status-terbatas/35 bg-status-terbatasBg px-4 py-3 text-sm font-semibold text-status-terbatas" x-text="errorMessage"></div>
                </div>

                {{-- Kolom Mengetik Pertanyaan --}}
                <form
                    @submit.prevent="submitQuestionText(questionInput)"
                    class="border-t border-kertas-garis bg-kertas-gading/60 p-5 space-y-2.5"
                >
                    <label for="pertanyaan-asisten" class="block text-xs font-extrabold uppercase tracking-wide text-tinta-abu">
                        Tulis pertanyaan kamu di sini
                    </label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input
                            id="pertanyaan-asisten"
                            type="text"
                            x-model="questionInput"
                            :placeholder="userMode === 'anak' ? 'Tulis judul atau cerita seru yang kamu cari (misal: buku hewan)...' : 'Tulis judul buku, penulis, atau topik informasi yang dicari...'"
                            class="input-editorial flex-1 text-base"
                            :disabled="isLoading"
                        >
                        <button
                            type="submit"
                            :class="userMode === 'anak' ? 'bg-terakota hover:bg-[#D65535] text-white' : 'bg-pinus hover:bg-pinus-dark text-white'"
                            class="inline-flex items-center justify-center gap-2 rounded-xl px-7 py-3 text-base font-bold shadow-sm transition-all shrink-0 disabled:opacity-60"
                            :disabled="isLoading || !questionInput.trim()"
                        >
                            Kirim
                        </button>
                    </div>
                    <p class="text-xs font-medium text-tinta-abu">
                        Semua info buku dan E-book langsung diambil dari koleksi Perpustakaan Desa Kampung Taman Barang.
                    </p>
                </form>
            </section>
        </div>
    </div>
</x-public-layout>
