import * as pdfjsLib from 'pdfjs-dist/build/pdf.js';
import pdfWorkerUrl from 'pdfjs-dist/build/pdf.worker.min.js?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfWorkerUrl;

export default function inlinePdfReader(initialUrl) {
    return {
        pdfUrl: initialUrl,
        loading: true,
        error: '',
        totalPages: 0,
        zoom: 1,
        _pdfDoc: null,
        _observer: null,
        _loadingTask: null,
        _destroyed: false,

        init() {
            this.$watch('pdfUrl', (nextUrl) => {
                if (nextUrl) {
                    this.loadPdf(nextUrl);
                }
            });

            this.$nextTick(() => {
                if (this.pdfUrl) {
                    this.loadPdf(this.pdfUrl);
                }
            });
        },

        destroy() {
            this._destroyed = true;
            this.cleanup();
        },

        cleanup() {
            if (this._observer) {
                this._observer.disconnect();
                this._observer = null;
            }
            if (this._loadingTask) {
                try {
                    this._loadingTask.destroy();
                } catch (_) {}
                this._loadingTask = null;
            }
            if (this._pdfDoc) {
                try {
                    this._pdfDoc.destroy();
                } catch (_) {}
                this._pdfDoc = null;
            }
        },

        async loadPdf(url) {
            this.cleanup();
            this.loading = true;
            this.error = '';
            this.totalPages = 0;

            const container = this.$refs.pagesContainer;
            if (container) {
                container.innerHTML = '';
            }

            try {
                const task = pdfjsLib.getDocument({ url });
                this._loadingTask = task;
                const pdf = await task.promise;

                if (this._destroyed || this.pdfUrl !== url) {
                    pdf.destroy();
                    return;
                }

                this._pdfDoc = pdf;
                this.totalPages = pdf.numPages;

                const firstPage = await pdf.getPage(1);
                const firstViewport = firstPage.getViewport({ scale: 1 });
                const defaultAspect = firstViewport.width / firstViewport.height;

                // Tunggu satu frame agar lebar container modal sudah terhitung penuh
                await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));

                if (this._destroyed || !this.$refs.pagesContainer) return;

                const host = this.$refs.pagesContainer;
                host.innerHTML = '';

                const wrappers = [];
                for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                    const card = document.createElement('div');
                    card.dataset.page = String(pageNum);
                    card.className = 'relative mx-auto overflow-hidden rounded-lg bg-white shadow-sm border border-kertas-garis/80 flex items-center justify-center';
                    card.style.width = '100%';
                    card.style.aspectRatio = String(defaultAspect);

                    const badge = document.createElement('span');
                    badge.className = 'text-xs font-semibold text-tinta-abu';
                    badge.textContent = `Memuat halaman ${pageNum}...`;
                    card.appendChild(badge);

                    host.appendChild(card);
                    wrappers.push(card);
                }

                this._observer = new IntersectionObserver(
                    (entries) => {
                        for (const entry of entries) {
                            if (entry.isIntersecting) {
                                this.renderPage(entry.target);
                            }
                        }
                    },
                    {
                        root: host,
                        rootMargin: '450px 0px',
                    }
                );

                for (const el of wrappers) {
                    this._observer.observe(el);
                }

                this.loading = false;
            } catch (_) {
                if (this._destroyed) return;
                this.loading = false;
                this.error = 'Pratinjau halaman tidak dapat dimuat langsung di browser ini. Anda tetap bisa membacanya lewat tombol "Buka PDF di Tab Baru".';
            }
        },

        async renderPage(card) {
            if (!this._pdfDoc || card.dataset.rendering === '1' || card.dataset.rendered === '1') {
                return;
            }
            card.dataset.rendering = '1';

            const pageNum = Number(card.dataset.page);
            try {
                const page = await this._pdfDoc.getPage(pageNum);
                if (this._destroyed) return;

                const baseViewport = page.getViewport({ scale: 1 });
                const hostWidth = this.$refs.pagesContainer?.clientWidth || card.clientWidth || 340;
                const availableWidth = Math.max(240, hostWidth - 28);
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                const cssScale = (availableWidth / baseViewport.width) * this.zoom;
                const renderViewport = page.getViewport({ scale: cssScale * dpr });

                const cssWidth = Math.round(renderViewport.width / dpr);
                const canvas = document.createElement('canvas');
                canvas.width = Math.floor(renderViewport.width);
                canvas.height = Math.floor(renderViewport.height);
                canvas.style.width = `${cssWidth}px`;
                canvas.style.height = 'auto';
                canvas.className = 'block';

                const ctx = canvas.getContext('2d');
                await page.render({ canvasContext: ctx, viewport: renderViewport }).promise;

                if (this._destroyed) return;

                card.style.width = `${cssWidth}px`;
                card.style.aspectRatio = `${baseViewport.width} / ${baseViewport.height}`;
                card.innerHTML = '';
                card.appendChild(canvas);
                card.dataset.rendered = '1';

                if (this._observer) {
                    this._observer.unobserve(card);
                }
            } catch (_) {
                card.dataset.rendering = '';
            }
        },

        setZoom(nextZoom) {
            this.zoom = Math.min(1.8, Math.max(0.8, Number(nextZoom.toFixed(2))));
            const host = this.$refs.pagesContainer;
            if (!host || !this._pdfDoc) return;

            for (const card of host.children) {
                delete card.dataset.rendered;
                delete card.dataset.rendering;
                card.style.width = this.zoom > 1 ? `${Math.round(this.zoom * 100)}%` : '100%';
                if (this._observer) {
                    this._observer.observe(card);
                }
            }
        },
    };
}
