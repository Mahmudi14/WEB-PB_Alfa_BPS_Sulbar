/* PB Alfa: isolated hero reveal and virtual 3D cylinder. No dependencies. */
(() => {
    "use strict";
    const motion = window.matchMedia("(prefers-reduced-motion: reduce)");
    const hover = window.matchMedia("(hover: hover)");
    const mod = (v, n) => ((v % n) + n) % n;
    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
    const ease = (t) => t * t * (3 - 2 * t);
    const profileOpen = () =>
        Boolean(
            document.querySelector(
                "#player-profile-dialog[open], [data-home-announcement][open]",
            ),
        );

    // A broken or not-yet-uploaded photo always falls back to the initials.
    document.querySelectorAll(".pb-champ-avatar img").forEach((img) => {
        const fallback = () => {
            img.hidden = true;
        };
        img.addEventListener("error", fallback, { once: true });
        if (img.complete && !img.naturalWidth) fallback();
    });

    // Run timers only while visible, including when the tab is backgrounded.
    function clock(root, step) {
        let visible = !("IntersectionObserver" in window);
        let request = 0,
            last = 0,
            stopped = false,
            observer;
        function stop() {
            stopped = true;
            if (request) cancelAnimationFrame(request);
            request = 0;
            last = 0;
            observer?.disconnect();
            document.removeEventListener("visibilitychange", sync);
        }
        function tick(now) {
            request = 0;
            if (stopped || !visible || document.hidden) {
                last = 0;
                return;
            }
            const dt = last ? Math.min(now - last, 80) : 0;
            last = now;
            if (step(dt) === false) {
                stop();
                return;
            }
            if (!stopped) request = requestAnimationFrame(tick);
        }
        function sync() {
            if (stopped) return;
            if (visible && !document.hidden) {
                if (!request) {
                    last = 0;
                    request = requestAnimationFrame(tick);
                }
            } else if (request) {
                cancelAnimationFrame(request);
                request = 0;
                last = 0;
            }
        }
        if ("IntersectionObserver" in window) {
            observer = new IntersectionObserver(
                (entries) => {
                    visible = entries[0].isIntersecting;
                    sync();
                },
                { threshold: 0.1 },
            );
            observer.observe(root);
        }
        document.addEventListener("visibilitychange", sync);
        sync();
        return stop;
    }

    function initHero(root) {
        const tabs = [...root.querySelectorAll("[data-champ-gender]")];
        const panels = [...root.querySelectorAll("[data-champ-panel]")];
        if (!panels.length) return;
        let index = 0,
            finished = false;
        let stopClock = () => {};
        let phase = "waiting",
            elapsed = 0,
            cursor = 0,
            queue = [],
            entering = null;
        const initialDelay = 750,
            riseDuration = 1200,
            gap = 450,
            celebration = 1600;
        function hide(el) {
            el.classList.remove("is-revealed", "is-entering");
            el.tabIndex = -1;
            el.setAttribute("aria-hidden", "true");
        }
        function reveal(el) {
            el.classList.add("is-revealed");
            el.classList.remove("is-entering");
            el.tabIndex = 0;
            el.removeAttribute("aria-hidden");
        }
        function select(i, animate = false) {
            index = mod(i, panels.length);
            root.classList.remove("is-celebrating");
            root.classList.toggle("is-animating", animate);
            panels.forEach((panel, j) => {
                panel.hidden = j !== index;
                panel.querySelectorAll("[data-champ-reveal]").forEach((el) => {
                    if (j === index && !animate) reveal(el);
                    else hide(el);
                });
            });
            tabs.forEach((tab, j) => {
                tab.setAttribute("aria-pressed", String(j === index));
                // Do not interrupt the single opening ceremony with a category change.
                tab.disabled = animate;
            });
            root.classList.add("is-ready");
        }
        function finish() {
            if (finished) return;
            finished = true;
            panels[index]
                .querySelectorAll("[data-champ-reveal]")
                .forEach(reveal);
            root.classList.remove("is-animating", "is-celebrating");
            tabs.forEach((tab) => {
                tab.disabled = false;
            });
            stopClock();
        }
        tabs.forEach((tab, i) =>
            tab.addEventListener("click", () => {
                if (!finished || i === index) return;
                select(i);
            }),
        );
        motion.addEventListener("change", () => {
            if (motion.matches) finish();
        });
        select(0, !motion.matches);
        if (motion.matches) {
            finish();
            return;
        }
        // A queue, not parallel timestamps: each player must finish before the next starts.
        queue = [3, 2, 1]
            .map((rank) =>
                panels[index].querySelector(`[data-champ-reveal="${rank}"]`),
            )
            .filter(Boolean);
        if (!queue.length) {
            finish();
            return;
        }
        stopClock = clock(root, (dt) => {
            if (finished) return false;
            if (profileOpen()) return;
            elapsed += dt;
            if (
                phase === "waiting" &&
                elapsed >= (cursor === 0 ? initialDelay : gap)
            ) {
                entering = queue[cursor];
                entering.classList.add("is-entering");
                phase = "rising";
                elapsed = 0;
            } else if (phase === "rising" && elapsed >= riseDuration) {
                reveal(entering);
                entering = null;
                cursor++;
                elapsed = 0;
                if (cursor < queue.length) phase = "waiting";
                else if (
                    panels[index].querySelector('[data-champ-reveal="1"]')
                ) {
                    root.classList.add("is-celebrating");
                    phase = "celebrating";
                } else {
                    finish();
                    return false;
                }
            } else if (phase === "celebrating" && elapsed >= celebration) {
                finish();
                return false;
            }
        });
    }

    function initLegacy(root) {
        const stage = root.querySelector("[data-legacy-stage]");
        if (!stage) return;
        const cards = [...stage.querySelectorAll("[data-legacy-card]")];
        if (!cards.length) return;
        const controls = root.querySelector("[data-legacy-controls]");
        const prev = root.querySelector("[data-legacy-prev]");
        const next = root.querySelector("[data-legacy-next]");
        const counter = root.querySelector("[data-legacy-counter]");
        let index = 0,
            center = 0,
            push = 1,
            elapsed = 0,
            direction = 1;
        let phase = "hold",
            swipeX = null,
            swipeY = null;
        const duration = {
            retract: 360,
            rotate: 780,
            advance: 430,
            hold: 2800,
        };
        stage.classList.add("is-orbit");
        controls.hidden = false;
        function render() {
            const n = cards.length;
            if (!n) return;
            const w = stage.clientWidth || 300;
            const radius = clamp(w * 0.36, 88, 340);
            const advance = w <= 420 ? 32 : 64;
            // A fixed-size virtual cylinder prevents thousands of archived cards
            // from making the ring unreadably large. Cards wrap on its hidden back.
            const step = n <= 3 ? 360 / n : 48;
            cards.forEach((card, i) => {
                const delta = mod(i - center + n / 2, n) - n / 2;
                const angle = delta * step;
                const rad = (angle * Math.PI) / 180;
                const depth = (Math.cos(rad) + 1) / 2;
                const front = Math.abs(delta) < 0.001;
                const active = front && phase === "hold";
                const backEdge = n > 3 ? Math.min(115, (n * step) / 2) : 181;
                const opacity =
                    n <= 3
                        ? 0.3 + 0.7 * depth
                        : clamp((backEdge - Math.abs(angle)) / 27, 0, 1) *
                          (0.32 + 0.68 * depth);
                const shown = Math.abs(angle) < backEdge && opacity > 0.015;
                const x = radius * Math.sin(rad);
                const z =
                    radius * (Math.cos(rad) - 1) + (front ? advance * push : 0);
                const maxTilt = w <= 420 ? 38 : 50;
                const tilt = clamp(angle, -maxTilt, maxTilt);
                card.style.transform = `translate3d(${x.toFixed(2)}px,0,${z.toFixed(2)}px) rotateY(${tilt.toFixed(2)}deg)`;
                card.style.opacity = shown ? String(opacity) : "0";
                card.style.visibility = shown ? "visible" : "hidden";
                card.style.zIndex = String(
                    Math.round(depth * 100) + (front ? 100 : 0),
                );
                card.classList.toggle("is-front", active);
                card.tabIndex = active ? 0 : -1;
                if (active) card.removeAttribute("aria-hidden");
                else card.setAttribute("aria-hidden", "true");
            });
            counter.textContent = `${index + 1} / ${n}`;
        }
        function go(dir) {
            if (cards.length < 2 || phase !== "hold") return;
            direction = dir;
            if (motion.matches) {
                index = mod(index + dir, cards.length);
                center = index;
                push = 1;
                elapsed = 0;
                render();
                return;
            }
            phase = "retract";
            elapsed = 0;
        }
        prev.addEventListener("click", () => go(-1));
        next.addEventListener("click", () => go(1));
        stage.addEventListener(
            "touchstart",
            (event) => {
                swipeX = event.changedTouches[0].clientX;
                swipeY = event.changedTouches[0].clientY;
            },
            { passive: true },
        );
        stage.addEventListener(
            "touchend",
            (event) => {
                if (swipeX === null) return;
                const dx = event.changedTouches[0].clientX - swipeX,
                    dy = event.changedTouches[0].clientY - swipeY;
                swipeX = swipeY = null;
                if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy))
                    go(dx < 0 ? 1 : -1);
            },
            { passive: true },
        );
        root.addEventListener("keydown", (event) => {
            if (event.target.matches("select,input,textarea")) return;
            if (event.key === "ArrowLeft" || event.key === "ArrowRight") {
                event.preventDefault();
                // Keep keyboard focus on the navigation controls, never on a disappearing card.
                (event.key === "ArrowLeft" ? prev : next).focus();
                go(event.key === "ArrowLeft" ? -1 : 1);
            }
        });
        window.addEventListener("resize", render);
        motion.addEventListener("change", () => {
            center = index;
            phase = "hold";
            push = 1;
            elapsed = 0;
            render();
        });
        prev.disabled = next.disabled = cards.length < 2;
        render();
        if (cards.length < 2) return;
        clock(root, (dt) => {
            if (cards.length < 2 || motion.matches || profileOpen()) return;
            if (phase === "hold") {
                if (
                    (hover.matches && stage.querySelector(".is-front:hover")) ||
                    root.contains(document.activeElement)
                )
                    return;
                elapsed += dt;
                if (elapsed >= duration.hold) go(1);
                return;
            }
            // Finish each transition before waiting on the next card.
            elapsed += dt;
            const t = clamp(elapsed / duration[phase], 0, 1);
            if (phase === "retract") push = 1 - ease(t);
            else if (phase === "rotate") {
                center = index + direction * ease(t);
                push = 0;
            } else if (phase === "advance") push = ease(t);
            if (t >= 1) {
                if (phase === "retract") {
                    phase = "rotate";
                    push = 0;
                } else if (phase === "rotate") {
                    index = mod(index + direction, cards.length);
                    center = index;
                    phase = "advance";
                } else {
                    phase = "hold";
                    push = 1;
                }
                elapsed = 0;
            }
            render();
        });
    }
    document.querySelectorAll("[data-champ-hero]").forEach(initHero);
    document.querySelectorAll("[data-champ-legacy]").forEach(initLegacy);
})();
