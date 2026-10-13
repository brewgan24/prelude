import { loadModelViewer } from './model-viewer';

export default function menuBook(config) {
    return {
        view: 'cover',
        activeTab: config.currentTab || 'food',
        page: config.page,
        modalOpen: false,
        activeItem: {},
        is3DMode: false,
        loadPct: 0,
        loadErr: false,
        swipeStartX: 0,
        swipeStartY: 0,
        tap: null,
        busy: false,
        profile: 'high',
        quick: false,
        jump: false,
        pendingTab: null,
        init() {
            this.profile = this.detectProfile();
            const nav = performance.getEntriesByType ? performance.getEntriesByType('navigation')[0] : null;
            const isReload = nav ? nav.type === 'reload' : false;

            // Only a language switch restores the open book; refresh starts at the cover.
            const restoreOpenBook = sessionStorage.getItem('prelude-book-open') === '1';
            sessionStorage.removeItem('prelude-book-open');
            if (!isReload && restoreOpenBook) {
                this.view = 'menu';
            }
            window.preludeRememberBook = () => {
                if (this.view !== 'cover') {
                    sessionStorage.setItem('prelude-book-open', '1');
                } else {
                    sessionStorage.removeItem('prelude-book-open');
                }
            };
        },
        openModal(item) {
            this.activeItem = item;
            this.is3DMode = false;
            this.modalOpen = true;
            if (item.id) this.$wire.recordView(item.id).catch(() => {});
        },
        closeModal() {
            this.modalOpen = false;
            this.is3DMode = false;
            this.arPending = false;
            setTimeout(() => { this.activeItem = {}; }, 300);
        },
        ensureModelViewer() {
            this.loadPct = 0;
            this.loadErr = false;
            this.arPending = false;
            loadModelViewer().catch(() => {
                if (this.is3DMode || this.view === 'ar') this.loadErr = true;
            });
        },
        bookState: '',
        // Match the CSS delay: paint the cover before starting its close animation.
        closeDelay: 32,
        bookDuration(kind = 'open') {
            if (this.reduceMotion()) return 300;
            if (kind === 'close') return this.quick ? 420 : 520;
            if (this.jump) return 600;
            return this.quick ? 520 : 850;
        },
        bookStyle() {
            if (!this.bookState) return '';
            return '--book-dur:' + this.bookDuration(this.bookState === 'closing' ? 'close' : 'open') + 'ms';
        },
        detectProfile() {
            if (this.reduceMotion()) return 'reduced';
            const cores = navigator.hardwareConcurrency || 8;
            const memory = navigator.deviceMemory || 8;
            const conn = navigator.connection || {};
            const slowNet = ['slow-2g', '2g'].includes(conn.effectiveType);
            return (cores <= 4 || memory <= 3 || conn.saveData || slowNet) ? 'low' : 'high';
        },
        isLow() {
            return this.profile === 'low';
        },
        tempo() {
            return (this.isLow() ? 0.85 : 1) * (this.quick ? 0.75 : 1);
        },
        maxRiffleSheets() {
            return 2;
        },
        wait(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        },
        async openBook(page = null) {
            if (this.bookState || this.busy || this.view !== 'cover') return;
            // Mobile prepares the destination behind the cover before opening it.
            if (!this.isDesktopBook()) {
                this.busy = true;
                try {
                    if (page !== null && page !== this.page) await this.showPage(page);
                    this.jump = false;
                    this.bookState = 'opening';
                    this.view = 'menu';
                    await this.wait(this.bookDuration());
                } finally {
                    this.bookState = '';
                    this.busy = false;
                }
                return;
            }
            const jumping = page !== null && page !== this.page;
            this.jump = jumping;
            this.bookState = 'opening';
            this.view = 'menu';
            const opened = this.wait(this.bookDuration());
            let run = null;
            if (jumping) {
                await this.nextFrame();
                await this.nextFrame();
                const delay = Math.max(0, this.jumpDelay - 32);
                run = (this.isDesktopBook() && Math.abs(page - this.page) > 1)
                    ? this.runRiffle(page, { delay })
                    : this.wait(delay).then(() => this.flipTo(page));
            }
            await opened;
            this.bookState = '';
            this.jump = false;
            if (run) await run;
        },
        jumpDelay: 200,
        nextFrame() {
            return new Promise(resolve => requestAnimationFrame(() => resolve()));
        },
        async closeBook() {
            if (this.bookState || this.busy || this.view !== 'menu') return;
            this.bookState = 'closing';
            this.view = 'cover';
            await this.wait(this.bookDuration('close') + this.closeDelay);
            await this.showPage(1);
            this.bookState = '';
        },
        reduceMotion() {
            return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        },
        // All pages of the active tab are already rendered; page turns need no network.
        totalPages() {
            return Number(this.activeBook()?.dataset.total || 1);
        },
        rightEl(p = this.page) {
            return this.activeLayer()?.querySelector('.flip-target')?.querySelector(`:scope > [data-page='${p}']`);
        },
        leftEl(p = this.page) {
            return this.activeBook()?.querySelector(`:scope > [data-left='${p}']`);
        },
        scrollerOf(p = this.page) {
            return this.rightEl(p)?.querySelector('.page-scroller');
        },
        resetScroll() {
            const scroller = this.scrollerOf();
            if (scroller) scroller.scrollTop = 0;
        },
        showPage(p) {
            this.page = p;
            this.$wire.$set('page', p, false);
            return this.$nextTick().then(() => this.resetScroll());
        },
        revealItems(p = this.page) {
            const scroller = this.scrollerOf(p);
            const items = scroller ? scroller.querySelectorAll('.menu-item') : [];
            const max = Math.min(items.length, this.isLow() ? 4 : 6);
            const step = this.isLow() ? 20 : 30;
            for (let i = 0; i < max; i++) {
                items[i].animate([
                    { opacity: 0, transform: 'translateY(8px)' },
                    { opacity: 1, transform: 'translateY(0)' },
                ], { duration: this.isLow() ? 200 : 280, delay: 40 + i * step, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });
            }
        },
        ease: {
            up: 'cubic-bezier(.35,.1,.75,.55)',
            down: 'cubic-bezier(.25,.45,.45,1)',
        },
        // Static snapshots exclude bindings and offscreen items; rings remain stationary.
        snapshot(source, maxItems = 10) {
            const clone = source.cloneNode(true);
            clone.style.removeProperty('display');
            clone.removeAttribute('data-page');
            clone.removeAttribute('data-left');
            clone.querySelectorAll('.binder-rings').forEach(el => el.remove());
            const scroller = source.querySelector('.page-scroller');
            if (scroller) {
                const visible = scroller.offsetHeight > 0;
                const limit = scroller.scrollTop + scroller.clientHeight + 40;
                const originals = scroller.querySelectorAll('.menu-item');
                clone.querySelectorAll('.page-scroller .menu-item').forEach((copy, i) => {
                    if (visible ? originals[i].offsetTop > limit : i >= maxItems) copy.remove();
                });
            }
            [clone, ...clone.querySelectorAll('*')].forEach(el => {
                for (let i = el.attributes.length - 1; i >= 0; i--) {
                    if (/^(x-|@|:|wire:)/.test(el.attributes[i].name)) el.removeAttribute(el.attributes[i].name);
                }
            });
            return clone;
        },
        face(content) {
            const face = document.createElement('div');
            face.className = 'flip-face';
            const shade = document.createElement('div');
            shade.className = 'flip-shade';
            face.append(content, shade);
            return face;
        },
        place(el, box) {
            Object.assign(el.style, { left: box.left + 'px', top: box.top + 'px', width: box.width + 'px', height: box.height + 'px' });
            return el;
        },
        boxIn(layer, el) {
            const book = layer.parentElement.getBoundingClientRect();
            const r = el.getBoundingClientRect();
            return { left: r.left - book.left, top: r.top - book.top, width: r.width, height: r.height };
        },
        ringsFor(page, box) {
            const host = this.place(document.createElement('div'), box);
            host.className = 'flip-rings';
            const rings = page.querySelector('.binder-rings');
            if (rings) host.append(rings.cloneNode(true));
            return host;
        },
        spineFor(R) {
            const spine = document.createElement('div');
            spine.className = 'dflip-spine';
            Object.assign(spine.style, { left: (R.left - 45) + 'px', top: R.top + 'px', height: R.height + 'px' });
            return spine;
        },
        restoreScroll(clone, top) {
            const scroller = clone.querySelector('.page-scroller');
            if (scroller) scroller.scrollTop = top;
        },
        isDesktopBook() {
            return window.matchMedia('(min-width: 1024px)').matches;
        },
        async flipTo(next) {
            const from = this.page;
            const layer = this.activeLayer()?.querySelector('.flip-layer');
            this.busy = true;
            if (navigator.vibrate) navigator.vibrate(8);
            try {
                if (!layer || this.view !== 'menu' || this.reduceMotion() || !this.rightEl(from)) {
                    await this.showPage(next);
                    return;
                }
                layer.classList.toggle('is-lite', this.isLow());
                if (this.isDesktopBook()) await this.flipDesktop(from, next, layer);
                else await this.flipMobile(from, next, layer);
            } finally {
                if (layer) {
                    layer.replaceChildren();
                    layer.classList.remove('is-mobile-turn');
                }
                this.busy = false;
            }
        },
        pane(content, box, { origin = null, spine = null, sheet = false } = {}) {
            const el = this.place(document.createElement('div'), box);
            el.className = 'dflip-pane' + (spine ? ' dflip-spine-' + spine : '') + (sheet ? ' is-sheet' : '');
            if (origin) el.style.transformOrigin = origin + ' center';
            const shade = document.createElement('div');
            shade.className = 'flip-shade';
            el.append(content, shade);
            return el;
        },
        // Desktop lifts one face to 90 degrees, then lands the reverse face opposite it.
        async flipDesktop(from, next, layer) {
            const forward = next > from;
            const L = this.boxIn(layer, this.leftEl(from));
            const R = this.boxIn(layer, this.rightEl(from));
            const scrollTop = this.scrollerOf(from)?.scrollTop || 0;
            const oldRight = this.snapshot(this.rightEl(from));
            const oldLeft = this.snapshot(this.leftEl(from));
            const landContent = this.snapshot(forward ? this.leftEl(next) : this.rightEl(next));
            const stay = forward
                ? this.pane(oldLeft, L, { spine: 'right' })
                : this.pane(oldRight, R, { spine: 'left' });
            const cast = forward
                ? this.pane(document.createElement('div'), R, { spine: 'left' })
                : this.pane(document.createElement('div'), L, { spine: 'right' });
            cast.classList.add('dflip-cast');
            stay.classList.add('dflip-cast');
            const lifted = forward
                ? this.pane(oldRight, R, { origin: 'left', spine: 'left', sheet: true })
                : this.pane(oldLeft, L, { origin: 'right', spine: 'right', sheet: true });
            const landing = forward
                ? this.pane(landContent, L, { origin: 'right', spine: 'right', sheet: true })
                : this.pane(landContent, R, { origin: 'left', spine: 'left', sheet: true });
            const spine = this.spineFor(R);

            layer.replaceChildren(stay, cast, spine, lifted, landing, this.ringsFor(this.rightEl(from), R));
            this.restoreScroll(oldRight, scrollTop);

            const P = 'perspective(2600px) ';
            const half = Math.round(300 * this.tempo());
            const D = half * 2;
            const sign = forward ? -1 : 1;
            const up = { duration: half, easing: this.ease.up, fill: 'forwards' };
            const down = { duration: half, delay: half, easing: this.ease.down, fill: 'both' };

            lifted.animate([{ transform: P + 'rotateY(0deg)' }, { transform: P + 'rotateY(' + (sign * 90) + 'deg)' }], up);
            lifted.lastChild.animate([{ opacity: 0 }, { opacity: .5 }], up);
            const land = landing.animate([{ transform: P + 'rotateY(' + (-sign * 90) + 'deg)' }, { transform: P + 'rotateY(0deg)' }], down);
            landing.lastChild.animate([{ opacity: .5 }, { opacity: 0 }], down);
            cast.lastChild.animate([{ opacity: .6 }, { opacity: .25, offset: .5 }, { opacity: 0 }], { duration: D, easing: 'ease-out', fill: 'forwards' });
            stay.lastChild.animate([{ opacity: 0 }, { opacity: 0, offset: .5 }, { opacity: .5 }], { duration: D, easing: 'ease-in', fill: 'forwards' });
            spine.animate([{ opacity: 0 }, { opacity: 1, offset: .5 }, { opacity: 0 }], { duration: D, easing: 'ease-in-out', fill: 'forwards' });
            await this.showPage(next);
            if (forward) this.revealItems(next);
            await land.finished.catch(() => {});
        },
        // Mobile uses the cover rotation, reversed when navigating backwards.
        async flipMobile(from, next, layer) {
            const forward = next > from;
            const realPage = this.rightEl(from);
            const box = this.boxIn(layer, realPage);
            const scrollTop = this.scrollerOf(from)?.scrollTop || 0;
            const oldSnap = this.snapshot(realPage);
            const under = this.place(document.createElement('div'), box);
            under.className = 'flip-under';
            if (!forward) under.append(oldSnap);
            const cast = document.createElement('div');
            cast.className = 'flip-cast';
            under.append(cast);
            const content = forward ? oldSnap : this.snapshot(this.rightEl(next));
            const face = this.face(content);
            const sheet = this.place(document.createElement('div'), box);
            sheet.className = 'flip-sheet';
            sheet.append(face);

            layer.classList.add('is-mobile-turn');
            layer.replaceChildren(under, sheet, this.ringsFor(realPage, box));
            this.restoreScroll(oldSnap, scrollTop);
            if (!forward) this.restoreScroll(content, 0);

            const duration = this.bookDuration();
            const direction = forward ? 'normal' : 'reverse';
            const flip = sheet.animate([
                { transform: 'rotateY(0deg)', visibility: 'visible' },
                { transform: 'rotateY(-90deg)', visibility: 'hidden', offset: .5 },
                { transform: 'rotateY(-180deg)', visibility: 'hidden' },
            ], { duration, direction, easing: 'cubic-bezier(.55,.05,.35,1)', fill: 'both' });
            face.lastChild.animate([{ opacity: 0 }, { opacity: .3, offset: .6 }, { opacity: .5 }],
                { duration, direction, easing: 'ease-in', fill: 'both' });
            cast.animate([{ opacity: .55 }, { opacity: 0 }],
                { duration, direction, easing: 'ease', fill: 'both' });

            if (forward) await this.showPage(next);
            await flip.finished.catch(() => {});
            if (!forward) await this.showPage(next);
        },
        goToPage(next) {
            const current = this.page;
            if (this.busy || this.bookState || next === current || next < 1 || next > this.totalPages()) return;
            if (this.isDesktopBook() && Math.abs(next - current) > 1) return this.runRiffle(next);
            return this.flipTo(next);
        },
        riffleSteps(from, to) {
            const dir = to > from ? 1 : -1;
            const all = [];
            for (let p = from + dir; p !== to + dir; p += dir) all.push(p);
            const max = this.maxRiffleSheets();
            if (all.length <= max) return all;
            const picked = [];
            for (let i = 1; i <= max; i++) picked.push(all[Math.round(i * all.length / max) - 1]);
            return picked;
        },
        async runRiffle(to, { delay = 0 } = {}) {
            if (!this.isDesktopBook()) {
                if (delay > 0) await this.wait(delay);
                return this.flipTo(to);
            }
            const from = this.page;
            const steps = this.riffleSteps(from, to);
            if (!steps.length) return;
            const layer = this.activeLayer()?.querySelector('.flip-layer');
            this.busy = true;
            if (navigator.vibrate) navigator.vibrate([8, 40, 8]);
            try {
                if (!layer || this.view !== 'menu' || this.reduceMotion() || !this.rightEl(from)) {
                    await this.showPage(to);
                    return;
                }
                layer.classList.toggle('is-lite', this.isLow());
                const opts = { steps, from, forward: to > from, delay, layer };
                await this.riffleDesktop(opts);
            } finally {
                if (layer) layer.replaceChildren();
                this.busy = false;
            }
        },
        async riffleDesktop({ steps, from, forward, delay, layer }) {
            const n = steps.length;
            const target = steps[n - 1];
            const L = this.boxIn(layer, this.leftEl(from));
            const R = this.boxIn(layer, this.rightEl(from));
            const scrollTop = this.scrollerOf(from)?.scrollTop || 0;
            const t = this.tempo();
            const stagger = Math.round(90 * t), midHalf = Math.round(170 * t), lastHalf = Math.round(260 * t);
            const halfOf = i => (i === n - 1 ? lastHalf : midHalf);
            const startOf = i => delay + i * stagger;
            const finalStart = startOf(n - 1);
            const total = finalStart - delay + 2 * lastHalf;
            const liftBox = forward ? R : L;
            const landBox = forward ? L : R;
            const liftOpt = forward ? { origin: 'left', spine: 'left', sheet: true } : { origin: 'right', spine: 'right', sheet: true };
            const landOpt = forward ? { origin: 'right', spine: 'right', sheet: true } : { origin: 'left', spine: 'left', sheet: true };
            const liftEl = p => (forward ? this.rightEl(p) : this.leftEl(p));
            const landEl = p => (forward ? this.leftEl(p) : this.rightEl(p));

            const rightFrom = this.snapshot(this.rightEl(from));
            const leftFrom = this.snapshot(this.leftEl(from));
            const stay = this.pane(forward ? leftFrom : rightFrom, landBox, { spine: landOpt.spine });
            stay.classList.add('dflip-cast');
            const cast = this.pane(document.createElement('div'), liftBox, { spine: liftOpt.spine });
            cast.classList.add('dflip-cast');

            const lifts = [];
            const lands = [];
            steps.forEach((p, i) => {
                const isLast = i === n - 1;
                const liftContent = i === 0 ? (forward ? rightFrom : leftFrom) : this.snapshot(liftEl(steps[i - 1]), 8);
                const lift = this.pane(liftContent, liftBox, liftOpt);
                const land = this.pane(this.snapshot(landEl(p), isLast ? 10 : 8), landBox, landOpt);
                if (!isLast) {
                    lift.classList.add('is-mid');
                    land.classList.add('is-mid');
                }
                lifts.push(lift);
                lands.push(land);
            });
            const spine = this.spineFor(R);

            layer.replaceChildren(stay, cast, spine, ...[...lifts].reverse(), ...lands, this.ringsFor(this.rightEl(from), R));
            this.restoreScroll(rightFrom, scrollTop);

            const P = 'perspective(2600px) ';
            const sign = forward ? -1 : 1;
            const landAnims = steps.map((p, i) => {
                const h = halfOf(i);
                const s = startOf(i);
                const up = { duration: h, delay: s, easing: this.ease.up, fill: 'both' };
                const down = { duration: h, delay: s + h, easing: this.ease.down, fill: 'both' };
                lifts[i].animate([{ transform: P + 'rotateY(0deg)' }, { transform: P + 'rotateY(' + (sign * 90) + 'deg)' }], up);
                if (i === n - 1) {
                    lifts[i].lastChild.animate([{ opacity: 0 }, { opacity: .5 }], up);
                    lands[i].lastChild.animate([{ opacity: .5 }, { opacity: 0 }], down);
                }
                return lands[i].animate([{ transform: P + 'rotateY(' + (-sign * 90) + 'deg)' }, { transform: P + 'rotateY(0deg)' }], down);
            });
            cast.lastChild.animate([{ opacity: .6 }, { opacity: .3, offset: .6 }, { opacity: 0 }], { duration: total, delay, easing: 'ease-out', fill: 'both' });
            stay.lastChild.animate([{ opacity: 0 }, { opacity: .25, offset: .5 }, { opacity: .5 }], { duration: total, delay, easing: 'ease-in', fill: 'both' });
            spine.animate([{ opacity: 0 }, { opacity: 1, offset: .5 }, { opacity: 0 }], { duration: total, delay, easing: 'ease-in-out', fill: 'both' });
            await this.showPage(target);
            if (forward) this.wait(finalStart + lastHalf * .5).then(() => this.revealItems(target));
            await Promise.all(landAnims.map(a => a.finished.catch(() => {})));
        },
        goPage(delta) {
            if (this.modalOpen) return;
            this.goToPage(this.page + delta);
        },
        // Switch between the pre-rendered menu layers without a Livewire request.
        async changeTab(tab) {
            if (this.busy || this.bookState || tab === this.activeTab) return;
            this.busy = true;
            this.pendingTab = tab;
            const book = this.activeBook();
            const animate = book && this.view === 'menu' && !this.reduceMotion();
            const dim = .45;
            const out = animate
                ? book.animate(
                    [{ opacity: 1, transform: 'translateX(0)' }, { opacity: dim, transform: 'translateX(-10px)' }],
                    { duration: 120, easing: 'ease-out', fill: 'forwards' })
                : null;

            if (out) {
                await out.finished.catch(() => {});
                out.cancel();
            }

            this.activeTab = tab;
            this.page = 1;
            this.$wire.$set('currentTab', tab, false);
            this.$wire.$set('page', 1, false);
            this.syncTabUrl(tab);
            await this.$nextTick();
            this.resetScroll();
            this.pendingTab = null;

            const nextBook = this.activeBook();
            if (nextBook && animate) {
                const enter = nextBook.animate(
                    [{ opacity: dim, transform: 'translateX(10px)' }, { opacity: 1, transform: 'translateX(0)' }],
                    { duration: 180, easing: 'cubic-bezier(.2,.8,.2,1)' });
                this.revealItems();
                await enter.finished.catch(() => {});
            }
            this.busy = false;
        },
        activeLayer() {
            return this.$root.querySelector(`.menu-layer[data-menu-tab="${this.activeTab}"]`);
        },
        activeBook() {
            return this.activeLayer()?.querySelector('.book');
        },
        syncTabUrl(tab) {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tab);
            url.searchParams.delete('page');
            window.history.replaceState({}, '', url);
        },
        onSwipeStart(e) {
            this.swipeStartX = e.changedTouches[0].clientX;
            this.swipeStartY = e.changedTouches[0].clientY;
        },
        onSwipeEnd(e) {
            const dx = e.changedTouches[0].clientX - this.swipeStartX;
            const dy = e.changedTouches[0].clientY - this.swipeStartY;
            if (Math.abs(dx) < 60 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
            this.goPage(dx < 0 ? 1 : -1);
        },
        modelDown(e) { this.tap = { x: e.clientX, y: e.clientY, t: Date.now() }; },
        modelUp(e) {
            if (!this.tap) return;
            const moved = Math.hypot(e.clientX - this.tap.x, e.clientY - this.tap.y);
            const dt = Date.now() - this.tap.t;
            this.tap = null;
            if (moved > 8 || dt > 300) return;
            this.openAR();
        },
        arAlert: { open: false, title: '', message: '' },
        arPending: false,
        showArAlert(title, message) {
            this.arAlert = { open: true, title, message };
        },
        closeArAlert() {
            this.arAlert.open = false;
        },
        openFullscreen3D() {
            this.arAlert.open = false;
            this.is3DMode = false;
            this.modalOpen = false;
            this.arPending = false;
            this.view = 'ar';
        },
        closeFullscreen3D() {
            this.view = 'menu';
            this.modalOpen = true;
            this.is3DMode = true;
            this.arPending = false;
        },
        openAR() {
            const mv = this.$root.querySelector('#modal-model-viewer');
            if (!mv) return;
            if (!this.loadErr && this.loadPct < 100) {
                if (this.arPending) return;
                this.arPending = true;
                mv.addEventListener('load', () => { this.arPending = false; this.openAR(); }, { once: true });
                return;
            }
            if (mv.canActivateAR) {
                mv.activateAR();
                return;
            }
            const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent)
                || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
            if (isIOS && !this.activeItem.usdz) {
                this.showArAlert(config.messages.arNotAvailable, config.messages.arNoIosModel);
            } else {
                this.showArAlert(config.messages.arNotSupported, config.messages.arNotSupportedDesc);
            }
        },
        onArStatus(e) {
            if (e.detail && e.detail.status === 'failed') {
                this.showArAlert(config.messages.arNotSupported, config.messages.arNotSupportedDesc);
            }
        },
    };
}
