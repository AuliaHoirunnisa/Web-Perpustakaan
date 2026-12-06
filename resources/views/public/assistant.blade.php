<x-public-layout title="Tanya Petra — Asisten Perpustakaan Desa Kampung Taman Barang">
    <div
        x-data="{
            scenarios: @js($scenarios),
            askUrl: @js(route('public.assistant.ask', [], false)),
            csrfToken: document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '',
            conversations: [],
            activeConversationId: null,
            sidebarOpen: false,
            questionInput: '',
            isLoading: false,
            errorMessage: '',
            messages: [],
            init() {
                try {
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
                        time: 'Siap membantu',
                        intro: 'Halo! Silakan tulis judul buku, nama penulis, atau topik bacaan yang sedang kamu cari. Contohnya buku tentang hewan, dongeng anak, budidaya lele, atau sejarah Indonesia.',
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
                    time: 'Baru saja',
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
                        body: JSON.stringify({ pertanyaan: cleanText }),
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
                        const badgeText = data.source === 'groq_verified'
                            ? 'Groq LLM + Validasi Katalog'
                            : (data.source === 'catalog_not_found' ? 'Pencarian Katalog' : 'Verifikasi Katalog Database');

                        this.messages.push({
                            id: Date.now() + 1,
                            role: 'assistant',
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
        class="pb-14"
    >
        {{-- Tajuk Meja Bantuan Pustakawan --}}
        <section class="bg-terakota text-white border-b-4 border-tanah">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-10 sm:py-12 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-start sm:items-center gap-6 max-w-3xl">
                    <div class="hidden sm:flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/petra-avatar.png') }}" alt="Ikon Petra Asisten Perpustakaan" class="w-28 h-28 sm:w-32 sm:h-32 object-contain drop-shadow-[0_10px_18px_rgba(0,0,0,0.22)]">
                    </div>
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-tanah px-3.5 py-0.5 text-xs font-extrabold uppercase tracking-wider text-tinta">
                                Asisten Perpustakaan
                            </span>
                            <span class="rounded-full bg-white/20 px-3.5 py-0.5 text-xs font-bold text-white">
                                {{ $llmConfigured ? 'Groq API + Katalog Database Aktif' : 'Terhubung ke Katalog Database (Mode Fallback)' }}
                            </span>
                        </div>
                        <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
                            Tanya Petra
                        </h1>
                        <p class="text-base sm:text-lg font-medium leading-relaxed text-white/95">
                            Tulis buku atau topik yang ingin kamu baca dengan kalimat sehari-hari. Petra mengecek ketersediaan buku fisik di database dan mencarikan E-book pengganti jika bukunya sedang kosong atau belum tersedia.
                        </p>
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
                        class="btn-accent py-3 px-6 text-base"
                    >
                        Percakapan Baru
                    </button>
                </div>
            </div>
        </section>

        {{-- Tata Letak Utama --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pt-8 grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            {{-- Panel Samping: Riwayat Percakapan & Uji Kondisi --}}
            <aside
                :class="sidebarOpen ? 'block' : 'hidden lg:block'"
                class="lg:col-span-4 space-y-6"
                aria-label="Panel Riwayat Percakapan"
            >
                <div class="surface-card overflow-hidden">
                    <div class="bg-pinus px-5 py-3.5 flex items-center justify-between text-white">
                        <h2 class="font-serif text-lg font-bold text-white">Riwayat Percakapan</h2>
                        <span class="text-xs font-bold text-tanah">Sesi Browser</span>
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
                            Riwayat ini tersimpan di browser pengunjung (terpisah dari History Pencarian buku yang tidak ditemukan di dashboard Admin).
                        </p>
                    </div>
                </div>

                {{-- Pintasan Uji Pertanyaan --}}
                <div class="surface-card p-5 space-y-3">
                    <h2 class="font-serif text-lg font-bold text-tinta border-b border-kertas-garis pb-2">
                        Contoh Pencarian ke Database
                    </h2>
                    <p class="text-sm font-medium leading-relaxed text-tinta-abu">
                        Klik contoh di bawah untuk langsung menguji pencarian katalog nyata di backend:
                    </p>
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
            <section class="lg:col-span-8 surface-card overflow-hidden flex flex-col min-h-[600px]" aria-label="Area Percakapan Asisten Perpustakaan">
                <div class="border-b border-kertas-garis bg-tanah-soft px-5 sm:px-6 py-4 space-y-2.5">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-tanah-tua">
                        Contoh pertanyaan yang bisa langsung diklik:
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($quickQuestions as $q)
                            <button
                                type="button"
                                @click="submitQuestionText(@js($q['label']))"
                                class="rounded-xl border border-tanah/45 bg-white px-4 py-2 text-sm font-bold text-tinta shadow-sm transition-all hover:border-pinus hover:bg-pinus-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
                            >
                                {{ $q['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Daftar Pesan & Kartu Rekomendasi --}}
                <div x-ref="chatFeed" class="flex-1 p-5 sm:p-6 space-y-6 overflow-y-auto max-h-[580px]">
                    <template x-for="msg in messages" :key="msg.id">
                        <div>
                            <template x-if="msg.role === 'user'">
                                <div class="rounded-2xl border border-pinus/30 bg-pinus-soft px-5 py-4 space-y-1">
                                    <div class="flex items-center justify-between gap-2 text-xs font-bold text-pinus-dark">
                                        <span>Pertanyaan Kamu</span>
                                        <span x-text="msg.time"></span>
                                    </div>
                                    <p class="text-base sm:text-lg font-bold text-tinta" x-text="msg.text"></p>
                                </div>
                            </template>

                            <template x-if="msg.role === 'assistant'">
                                <div class="space-y-3 border-l-4 border-tanah pl-4 sm:pl-5">
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-bold text-tinta-abu">
                                        <span class="text-pinus-dark">Jawaban Tanya Petra</span>
                                        <span x-text="msg.time"></span>
                                    </div>

                                    <p class="text-base sm:text-lg font-medium leading-relaxed text-tinta" x-text="msg.intro"></p>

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
                            Asisten sedang mengecek katalog buku perpustakaan...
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
                            placeholder="Contoh: Ada buku cerita untuk anak SD?"
                            class="input-editorial flex-1 text-base"
                            :disabled="isLoading"
                        >
                        <button
                            type="submit"
                            class="btn-primary px-7 py-3 text-base shrink-0 disabled:opacity-60"
                            :disabled="isLoading || !questionInput.trim()"
                        >
                            Kirim
                        </button>
                    </div>
                    <p class="text-xs font-medium text-tinta-abu">
                        Pencarian dan pengecekan stok buku fisik diverifikasi langsung oleh backend dari database perpustakaan; pencarian alternatif E-book ditangani langsung oleh backend tanpa LLM.
                    </p>
                </form>
            </section>
        </div>
    </div>
</x-public-layout>
