/**
 * Pelacak paparan media sesi (Layar 20).
 *
 * - Video YouTube: IFrame API; video lain: <video>. Podcast: <audio>.
 * - Infografis: dianggap selesai setelah digulir sampai akhir DAN dibaca minimal N detik.
 * - Detik aktif hanya dihitung saat tab terlihat dan media sedang diputar/dibaca.
 * - Persentase dikirim tiap 30 detik, dan langsung saat media dijeda/selesai atau infografis selesai dibaca; status "selesai" tetap diputuskan server.
 */
const SEND_EVERY_MS = 30000;

function youtubeId(url) {
    const m = String(url).match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([\w-]{11})/);
    return m ? m[1] : null;
}

function loadYouTubeApi() {
    if (window.YT?.Player) return Promise.resolve(window.YT);
    return new Promise((resolve) => {
        const previous = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = () => { previous?.(); resolve(window.YT); };
        const s = document.createElement('script');
        s.src = 'https://www.youtube.com/iframe_api';
        document.head.appendChild(s);
    });
}

function setupTracker(root) {
    const trackUrl = root.dataset.trackUrl;
    const trackable = root.dataset.trackable === '1';
    const type = root.dataset.type;
    const src = root.dataset.src;
    const bar = document.querySelector('[data-media-bar]');
    const label = document.querySelector('[data-media-label]');
    const activeEl = document.querySelector('[data-active-seconds]');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    let pct = Number(root.dataset.pct || 0);
    let unsentSeconds = 0;
    let totalActive = Number(activeEl?.dataset.activeSeconds || 0);
    let isActive = () => false;
    let currentPct = () => pct;

    const render = () => {
        const shown = Math.round(Math.max(pct, currentPct()) * 100);
        if (bar) bar.style.width = `${shown}%`;
        if (label) label.textContent = `${shown}%`;
        if (activeEl) activeEl.textContent = `${String(Math.floor(totalActive / 60)).padStart(2, '0')}m ${String(totalActive % 60).padStart(2, '0')}d`;
    };

    const send = async (useBeacon = false) => {
        if (!trackable) return;
        const body = { pct: Math.min(1, Math.max(pct, currentPct())), active_seconds: Math.min(300, unsentSeconds) };
        if (body.active_seconds === 0 && body.pct <= pct && !useBeacon) return;
        unsentSeconds = 0;
        pct = body.pct;
        if (useBeacon) {
            const data = new FormData();
            data.append('_token', csrf);
            data.append('pct', body.pct);
            data.append('active_seconds', body.active_seconds);
            navigator.sendBeacon(trackUrl, data);
            return;
        }
        try {
            const res = await fetch(trackUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify(body),
            });
            const json = await res.json();
            if (json.media_completed && !root.dataset.reloaded) {
                root.dataset.reloaded = '1';
                window.location.reload(); // tampilkan tahap 01 selesai
            }
        } catch (e) { /* dicoba lagi pada interval berikutnya */ }
    };

    // Detik aktif: tab terlihat + media berjalan/dibaca.
    setInterval(() => {
        if (document.visibilityState === 'visible' && isActive()) {
            unsentSeconds += 1;
            totalActive += 1;
        }
        render();
    }, 1000);
    setInterval(() => send(), SEND_EVERY_MS);
    document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'hidden') send(true); });

    if (!src) return;

    if (type === 'video') {
        const holder = root.querySelector('[data-player]');
        const id = youtubeId(src);
        if (id) {
            let player;
            loadYouTubeApi().then((YT) => {
                player = new YT.Player(holder, {
                    videoId: id,
                    width: '100%',
                    height: '100%',
                    playerVars: { cc_load_policy: 1, rel: 0 },
                    events: {
                        onStateChange: (e) => {
                            if (e.data === YT.PlayerState.ENDED || e.data === YT.PlayerState.PAUSED) {
                                send();
                            }
                        },
                    },
                });
                let maxSeen = 0;
                isActive = () => player?.getPlayerState?.() === YT.PlayerState.PLAYING;
                currentPct = () => {
                    if (player?.getPlayerState?.() === YT.PlayerState.ENDED) return 1;
                    const d = player?.getDuration?.() || 0;
                    if (d > 0) maxSeen = Math.max(maxSeen, (player.getCurrentTime?.() || 0) / d);
                    return maxSeen;
                };
            });
        } else {
            const video = document.createElement('video');
            Object.assign(video, { src, controls: true, preload: 'metadata', className: 'h-full w-full' });
            if (root.dataset.poster) video.poster = root.dataset.poster;
            if (root.dataset.subtitle) {
                const track = document.createElement('track');
                Object.assign(track, { kind: 'subtitles', srclang: 'id', label: 'Indonesia', src: root.dataset.subtitle, default: true });
                video.appendChild(track);
            }
            holder.replaceWith(video);
            trackMediaElement(video);
        }
    } else if (type === 'podcast') {
        const audio = root.querySelector('[data-player]');
        trackMediaElement(audio);

        const ui = root.querySelector('[data-podcast-ui]');
        if (ui && audio) {
            const toggle = ui.querySelector('[data-pod-toggle]');
            const playIcon = ui.querySelector('[data-pod-play]');
            const pauseIcon = ui.querySelector('[data-pod-pause]');
            const seek = ui.querySelector('[data-pod-seek]');
            const curEl = ui.querySelector('[data-pod-current]');
            const durEl = ui.querySelector('[data-pod-duration]');
            const backBtn = ui.querySelector('[data-pod-back]');
            const rateBtn = ui.querySelector('[data-pod-rate]');
            const muteBtn = ui.querySelector('[data-pod-mute]');
            const volOn = ui.querySelector('[data-pod-vol-on]');
            const volOff = ui.querySelector('[data-pod-vol-off]');
            const rates = [1, 1.25, 1.5];
            let rateIdx = 0;

            const fmt = (sec) => {
                if (!Number.isFinite(sec) || sec < 0) return '--:--';
                const m = Math.floor(sec / 60);
                const s = Math.floor(sec % 60);
                return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
            };

            const syncPlayState = () => {
                const playing = !audio.paused && !audio.ended;
                playIcon?.classList.toggle('hidden', playing);
                pauseIcon?.classList.toggle('hidden', !playing);
                toggle?.setAttribute('aria-label', playing ? 'Jeda podcast' : 'Putar podcast');
            };

            const syncTime = () => {
                if (curEl) curEl.textContent = fmt(audio.currentTime);
                if (durEl && Number.isFinite(audio.duration)) durEl.textContent = fmt(audio.duration);
                if (seek && audio.duration > 0) {
                    seek.value = String(Math.round((audio.currentTime / audio.duration) * 1000));
                }
            };

            toggle?.addEventListener('click', () => (audio.paused ? audio.play() : audio.pause()));
            audio.addEventListener('play', syncPlayState);
            audio.addEventListener('pause', syncPlayState);
            audio.addEventListener('ended', syncPlayState);
            audio.addEventListener('loadedmetadata', syncTime);
            audio.addEventListener('timeupdate', syncTime);

            seek?.addEventListener('input', () => {
                if (audio.duration > 0) {
                    audio.currentTime = (Number(seek.value) / 1000) * audio.duration;
                    syncTime();
                }
            });

            backBtn?.addEventListener('click', () => {
                audio.currentTime = Math.max(0, audio.currentTime - 15);
                syncTime();
            });

            rateBtn?.addEventListener('click', () => {
                rateIdx = (rateIdx + 1) % rates.length;
                audio.playbackRate = rates[rateIdx];
                rateBtn.textContent = `${rates[rateIdx]}x`;
            });

            muteBtn?.addEventListener('click', () => {
                audio.muted = !audio.muted;
                volOn?.classList.toggle('hidden', audio.muted);
                volOff?.classList.toggle('hidden', !audio.muted);
            });
        }
    } else {
        // Infografis (tunggal atau carousel multi-panel)
        const minSeconds = Number(root.dataset.minSeconds || 45);
        const carousel = root.querySelector('[data-infographic-carousel]');
        let readSeconds = 0;
        let visible = false;
        let sentComplete = false;
        const checkInfographicDone = () => {
            if (!sentComplete && currentPct() >= 1) {
                sentComplete = true;
                send();
            }
        };

        new IntersectionObserver((entries) => entries.forEach((e) => { visible = e.isIntersecting; }), { threshold: 0.3 }).observe(root.querySelector('[data-player]'));
        isActive = () => visible;
        setInterval(() => {
            if (visible && document.visibilityState === 'visible') {
                readSeconds += 1;
                checkInfographicDone();
            }
        }, 1000);

        if (carousel) {
            const track = carousel.querySelector('[data-carousel-track]');
            const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
            const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
            const prevBtn = carousel.querySelector('[data-carousel-prev]');
            const nextBtn = carousel.querySelector('[data-carousel-next]');
            const status = carousel.querySelector('[data-carousel-status]');
            const visited = new Set([0]);
            let currentIndex = 0;

            const syncUi = (idx) => {
                currentIndex = Math.max(0, Math.min(slides.length - 1, idx));
                visited.add(currentIndex);
                if (status) status.textContent = `Panel ${currentIndex + 1} / ${slides.length}`;
                if (prevBtn) prevBtn.disabled = currentIndex === 0;
                if (nextBtn) nextBtn.disabled = currentIndex === slides.length - 1;
                dots.forEach((dot, i) => {
                    const active = i === currentIndex;
                    dot.setAttribute('aria-selected', active ? 'true' : 'false');
                    dot.className = active
                        ? 'h-2.5 w-7 rounded-full bg-primary transition-all'
                        : `h-2.5 w-2.5 rounded-full transition-all ${visited.has(i) ? 'bg-brand/45' : 'bg-ink/20 hover:bg-ink/40'}`;
                });
                checkInfographicDone();
            };

            const goTo = (idx) => {
                const target = Math.max(0, Math.min(slides.length - 1, idx));
                const slide = slides[target];
                if (slide && track) {
                    track.scrollTo({ left: slide.offsetLeft, behavior: 'smooth' });
                }
                syncUi(target);
            };

            prevBtn?.addEventListener('click', () => goTo(currentIndex - 1));
            nextBtn?.addEventListener('click', () => goTo(currentIndex + 1));
            dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));
            track?.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowRight') { e.preventDefault(); goTo(currentIndex + 1); }
                if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(currentIndex - 1); }
            });

            if (track && slides.length > 0) {
                const slideObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting && entry.intersectionRatio >= 0.6) {
                            const idx = Number(entry.target.dataset.carouselSlide || 0);
                            syncUi(idx);
                        }
                    });
                }, { root: track, threshold: 0.6 });
                slides.forEach((s) => slideObserver.observe(s));
            }

            currentPct = () => {
                const panelRatio = visited.size / Math.max(1, slides.length);
                const timeRatio = Math.min(1, readSeconds / Math.max(1, minSeconds));
                return visited.size >= slides.length && timeRatio >= 1
                    ? 1
                    : Math.min(0.95, panelRatio * 0.5 + timeRatio * 0.45);
            };
        } else {
            const end = root.querySelector('[data-infographic-end]');
            let reachedEnd = false;
            new IntersectionObserver((entries) => entries.forEach((e) => {
                if (e.isIntersecting) {
                    reachedEnd = true;
                    checkInfographicDone();
                }
            }), { threshold: 1 }).observe(end);
            currentPct = () => (reachedEnd && readSeconds >= minSeconds ? 1 : Math.min(0.9, readSeconds / minSeconds * 0.9));
        }
    }

    function trackMediaElement(el) {
        let maxSeen = 0;
        isActive = () => !el.paused && !el.ended;
        currentPct = () => {
            if (el.duration > 0) maxSeen = Math.max(maxSeen, el.currentTime / el.duration);
            return el.ended ? 1 : maxSeen;
        };
        el.addEventListener('pause', () => send());
        el.addEventListener('ended', () => send());
    }
}

document.querySelectorAll('[data-session-media]').forEach(setupTracker);
