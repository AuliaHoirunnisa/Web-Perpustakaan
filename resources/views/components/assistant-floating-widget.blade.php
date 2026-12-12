@if(! request()->routeIs('public.assistant'))
    <div
        x-data="{
            open: false,
            askUrl: @js(route('public.assistant.ask', [], false)),
            csrfToken: document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '',
            mode: 'anak',
            question: '',
            isLoading: false,
            errorMessage: '',
            messages: [
                {
                    id: 1,
                    role: 'assistant',
                    mode: 'anak',
                    intro: 'Hai! Pilih Mode Anak atau Mode Umum, lalu tanya judul atau cerita seru yang lagi kamu cari ya!',
                    payload: null,
                }
            ],
            setMode(nextMode) {
                this.mode = nextMode === 'anak' ? 'anak' : 'umum';
                if (this.messages.length === 1 && !this.messages[0].payload) {
                    this.messages[0].mode = this.mode;
                    this.messages[0].intro = this.mode === 'anak'
                        ? 'Hai! Kamu sedang di Mode Anak. Ketik judul atau cerita seru yang kamu suka ya!'
                        : 'Halo! Anda sedang di Mode Umum. Ketik judul, penulis, atau topik untuk melihat detail stok & lokasi rak.';
                }
            },
            async sendQuestion(text) {
                const clean = (text || '').trim();
                if (!clean || this.isLoading) return;

                this.errorMessage = '';
                this.messages.push({ id: Date.now(), role: 'user', text: clean });
                this.question = '';
                this.isLoading = true;
                this.scrollBottom();

                try {
                    const res = await fetch(this.askUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                        body: JSON.stringify({ pertanyaan: clean, mode: this.mode }),
                    });

                    let data = null;
                    try { data = await res.json(); } catch (_) {}

                    if (!res.ok || !data) {
                        this.errorMessage = res.status === 419
                            ? 'Sesi kedaluwarsa, silakan muat ulang halaman.'
                            : (data?.message || 'Maaf, pertanyaan gagal diproses.');
                    } else {
                        this.messages.push({
                            id: Date.now() + 1,
                            role: 'assistant',
                            mode: data.mode || this.mode,
                            intro: data.jawaban_pengantar,
                            payload: data,
                        });
                    }
                } catch (_) {
                    this.errorMessage = 'Gagal terhubung ke server Asisten Perpustakaan.';
                } finally {
                    this.isLoading = false;
                    this.scrollBottom();
                }
            },
            scrollBottom() {
                this.$nextTick(() => {
                    const box = this.$refs.miniFeed;
                    if (box) box.scrollTop = box.scrollHeight;
                });
            }
        }"
        class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-3"
    >
        {{-- Panel Obrolan Mengambang --}}
        <section
            x-show="open"
            x-cloak
            x-transition.origin.bottom.right
            aria-label="Asisten Perpustakaan"
            :class="mode === 'anak'
                ? 'rounded-3xl border-[3px] border-tanah bg-[#FFFDF7]'
                : 'rounded-xl border border-pinus/40 bg-white'"
            class="w-[calc(100vw-2.5rem)] sm:w-[410px] shadow-buku-hover overflow-hidden flex flex-col max-h-[78vh] transition-all"
        >
            <div
                :class="mode === 'anak'
                    ? 'bg-gradient-to-r from-[#EE6C45] to-[#F4A62A] border-tanah'
                    : 'bg-gradient-to-r from-[#134E42] to-[#1D4E6E] border-pinus-gelap'"
                class="text-white px-4 py-3.5 flex items-center justify-between gap-2 border-b-2 transition-colors"
            >
                <div class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('images/petra-avatar.png') }}" alt="Petra" class="h-11 w-11 shrink-0 object-contain drop-shadow-sm">
                    <div class="min-w-0">
                        <h2 class="font-serif text-base font-bold text-white leading-tight">Tanya Petra</h2>
                        <p class="text-[11px] font-medium text-white/90 truncate" x-text="mode === 'anak' ? 'Mode Anak • Bahasa Santai & Ceria' : 'Mode Umum • Info Lengkap'"></p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a
                        href="{{ route('public.assistant') }}"
                        class="rounded-lg bg-white/20 px-2.5 py-1 text-[11px] font-bold text-white hover:bg-white/30"
                    >
                        Layar Penuh
                    </a>
                    <button
                        type="button"
                        @click="open = false"
                        aria-label="Tutup asisten"
                        class="rounded-lg p-1 text-white/90 hover:bg-white/20"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div
                :class="mode === 'anak' ? 'bg-tanah-soft/80' : 'bg-pinus-soft/65'"
                class="border-b border-kertas-garis px-3.5 py-2.5 space-y-2 transition-colors"
            >
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-extrabold text-tinta-abu uppercase tracking-wider">Mode Bahasa:</span>
                    <div class="inline-flex rounded-lg bg-white p-0.5 border border-kertas-garis">
                        <button
                            type="button"
                            @click="setMode('anak')"
                            :class="mode === 'anak' ? 'bg-terakota text-white' : 'text-tinta-abu hover:text-tinta'"
                            class="rounded-md px-2.5 py-1 text-[11px] font-extrabold transition-colors"
                        >
                            Mode Anak
                        </button>
                        <button
                            type="button"
                            @click="setMode('umum')"
                            :class="mode === 'umum' ? 'bg-pinus text-white' : 'text-tinta-abu hover:text-tinta'"
                            class="rounded-md px-2.5 py-1 text-[11px] font-extrabold transition-colors"
                        >
                            Mode Umum
                        </button>
                    </div>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="sendQuestion(mode === 'anak' ? 'Mau baca buku yang seru dong!' : 'Ada buku tentang budidaya atau pertanian?')" class="rounded-lg border border-tanah/50 bg-white px-2.5 py-1 text-xs font-bold text-tinta hover:border-pinus" x-text="mode === 'anak' ? 'Buku seru' : 'Pertanian'"></button>
                    <button type="button" @click="sendQuestion('Ada buku tentang hewan?')" class="rounded-lg border border-tanah/50 bg-white px-2.5 py-1 text-xs font-bold text-tinta hover:border-pinus">
                        Buku hewan
                    </button>
                    <button type="button" @click="sendQuestion(mode === 'anak' ? 'Ada cerita anak atau dongeng?' : 'Ada buku wawasan sejarah?')" class="rounded-lg border border-tanah/50 bg-white px-2.5 py-1 text-xs font-bold text-tinta hover:border-pinus" x-text="mode === 'anak' ? 'Cerita anak' : 'Sejarah'"></button>
                </div>
            </div>

            <div
                x-ref="miniFeed"
                :class="mode === 'anak' ? 'bg-[#FFF9E8]' : 'bg-[#F2F6F5]'"
                class="flex-1 p-3.5 space-y-3.5 overflow-y-auto max-h-[340px] transition-colors"
            >
                <template x-for="msg in messages" :key="msg.id">
                    <div>
                        <template x-if="msg.role === 'user'">
                            <div
                                :class="mode === 'anak'
                                    ? 'rounded-2xl border-2 border-terakota/40 bg-[#FFE9C7]'
                                    : 'rounded-xl border border-pinus/30 bg-[#EAF4F1]'"
                                class="ml-8 px-3.5 py-2.5 text-sm font-bold text-tinta"
                                x-text="msg.text"
                            ></div>
                        </template>
                        <template x-if="msg.role === 'assistant'">
                            <div class="space-y-2 border-l-4 border-tanah pl-3">
                                <p class="text-sm font-medium leading-relaxed text-tinta" x-text="msg.intro"></p>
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

                <div x-show="isLoading" x-cloak class="border-l-4 border-pinus pl-3 text-xs font-bold text-pinus-dark">
                    Sedang mencari di katalog perpustakaan...
                </div>

                <div x-show="errorMessage" x-cloak class="rounded-xl border border-status-terbatas/35 bg-status-terbatasBg px-3 py-2 text-xs font-semibold text-status-terbatas" x-text="errorMessage"></div>
            </div>

            <form @submit.prevent="sendQuestion(question)" class="border-t border-kertas-garis bg-kertas-putih p-3 flex items-center gap-2">
                <input
                    type="text"
                    x-model="question"
                    placeholder="Tanya judul atau topik buku..."
                    class="input-editorial py-2 px-3 text-sm flex-1"
                    :disabled="isLoading"
                >
                <button
                    type="submit"
                    class="btn-primary py-2 px-4 text-sm shrink-0 disabled:opacity-60"
                    :disabled="isLoading || !question.trim()"
                >
                    Kirim
                </button>
            </form>
        </section>

        {{-- Tombol Ikon Mengambang Tanya Petra di Pojok Kanan Bawah --}}
        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-label="Tanya Petra — Asisten Perpustakaan"
            class="group relative inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-langit focus-visible:ring-offset-2 focus-visible:ring-offset-kertas rounded-full transition-transform duration-200 hover:scale-105 active:scale-95"
        >
            <img
                src="{{ asset('images/tanya-petra.png') }}"
                alt="Tanya Petra — Asisten Perpustakaan"
                class="h-24 sm:h-[108px] w-auto drop-shadow-[0_12px_22px_rgba(28,101,140,0.34)]"
            >
            <span class="sr-only">Tanya Petra — Asisten Perpustakaan</span>
        </button>
    </div>
@endif
