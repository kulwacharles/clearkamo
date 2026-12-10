<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $usesTawkChat = \App\Support\Tawk::mode() === 'tawk';
        $canChat = (bool) auth()->user()?->canAccess('admin.chat');
        $initialUnreadChats = $usesTawkChat
            ? 0
            : \App\Models\ChatMessage::where('sender_type', 'user')
                ->where('is_read', false)
                ->distinct('session_id')
                ->count('session_id');

        $initialLatestUserMessageId = $usesTawkChat
            ? 0
            : (\App\Models\ChatMessage::where('sender_type', 'user')->max('id') ?? 0);

        $routeName = request()->route()?->getName();
        $currentPageTitle = match ($routeName) {
            'admin.change-password' => 'Change Password',
            default => collect(\App\Support\AdminContent::menu())->collapse()->search(fn ($link) => $link[0] === url()->current()) ?: 'Dashboard',
        };
        $group = collect(\App\Support\AdminContent::menu())->search(fn ($links) => isset($links[$currentPageTitle]));
        $adminName = auth()->user()?->name ?? 'Administrator';
        $initials = collect(preg_split('/\s+/', trim($adminName)))->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
    @endphp
    <title>{{ $currentPageTitle }} | @txt('site_name')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script data-navigate-once>
        // Theme and hidden menu are remembered on this device.
        window.adminShell = {
            apply() {
                const root = document.documentElement;
                try {
                    root.dataset.adminTheme = localStorage.getItem('admin-theme') || 'light';
                    root.dataset.adminMenu = localStorage.getItem('admin-menu') || 'shown';
                } catch (e) { root.dataset.adminTheme = 'light'; }
                delete root.dataset.adminDrawer;
                document.querySelector('.adm-nav [aria-current]')?.scrollIntoView({ block: 'nearest' });
            },
            theme() { this.save('admin-theme', document.documentElement.dataset.adminTheme === 'dark' ? 'light' : 'dark'); },
            menu() {
                if (matchMedia('(max-width: 991px)').matches) { document.documentElement.toggleAttribute('data-admin-drawer'); return; }
                this.save('admin-menu', document.documentElement.dataset.adminMenu === 'hidden' ? 'shown' : 'hidden');
            },
            trap(box, event) {
                const items = [...box.querySelectorAll('a[href], button:not([disabled]), input:not([type=hidden]), select, textarea, [contenteditable=true]')].filter(el => el.offsetParent);
                if (! items.length) return;
                if (event.shiftKey && (document.activeElement === items[0] || document.activeElement === box)) { event.preventDefault(); items.at(-1).focus(); }
                else if (! event.shiftKey && document.activeElement === items.at(-1)) { event.preventDefault(); items[0].focus(); }
            },
            close() { document.documentElement.removeAttribute('data-admin-drawer'); },
            save(key, value) { try { localStorage.setItem(key, value); } catch (e) {} this.apply(); },
        };
        adminShell.apply();
        document.addEventListener('alpine:init', () => {
            // File fields. Photos upload as the original. Only a photo larger than the
            // server accepts is reduced, at high quality and just enough to fit.
            // Shows progress and a clear error.
            const admUploadLimit = {{ \App\Support\UploadLimit::bytes() }};
            Alpine.data('admUpload', (model, shrink) => ({
                busy: false, progress: 0, status: '', error: '',
                async pick(event) {
                    const input = event.target, picked = input.files[0];
                    this.error = '';
                    if (!picked) return;
                    this.busy = true; this.progress = 0;
                    let file = picked;
                    if (shrink) {
                        this.status = 'Preparing photo…';
                        try { file = await this.smaller(picked); } catch (e) { file = picked; }
                    }
                    if (file.size > admUploadLimit) {
                        this.busy = false; input.value = '';
                        this.error = 'This file is ' + this.mb(file.size) + '. The server accepts files up to ' + this.mb(admUploadLimit) + '.';
                        return;
                    }
                    this.status = 'Uploading ' + this.mb(file.size) + '…';
                    this.$wire.upload(model, file,
                        () => { this.busy = false; this.status = ''; },
                        () => { this.busy = false; input.value = ''; this.error = 'The upload did not finish. Check your internet connection and try again.'; },
                        e => { this.progress = e.detail.progress; this.status = 'Uploading ' + this.mb(file.size) + '… ' + e.detail.progress + '%'; },
                    );
                },
                mb(bytes) { return bytes < 1048576 ? Math.max(1, Math.round(bytes / 1024)) + ' KB' : (bytes / 1048576).toFixed(1) + ' MB'; },
                async smaller(file) {
                    const target = Math.min(admUploadLimit, 10 * 1048576) * 0.95;
                    if (file.size <= target || !/^image\/(jpeg|png|webp)$/.test(file.type)) return file;
                    const bitmap = await createImageBitmap(file);
                    const long = Math.max(bitmap.width, bitmap.height);
                    const canvas = document.createElement('canvas'), ctx = canvas.getContext('2d');
                    const blob = (type, quality) => new Promise(done => canvas.toBlob(done, type, quality));
                    // JPEG photos stay JPEG; PNG/WebP may be see-through, so they become WebP (PNG if the browser can't).
                    const type = file.type === 'image/jpeg' ? 'image/jpeg' : 'image/webp';
                    let out = null;
                    for (const [edge, quality] of [[long, 0.95], [long, 0.92], [4000, 0.92], [3200, 0.92], [2560, 0.9], [2048, 0.88], [1600, 0.85]]) {
                        const scale = Math.min(1, edge / long);
                        canvas.width = Math.round(bitmap.width * scale); canvas.height = Math.round(bitmap.height * scale);
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                        ctx.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
                        out = await blob(type, quality);
                        if (out && out.type !== type) out = await blob('image/png');
                        if (out && out.size <= target) break;
                    }
                    bitmap.close?.();
                    if (!out || out.size >= file.size) return file;
                    const ext = { 'image/jpeg': 'jpg', 'image/webp': 'webp', 'image/png': 'png' }[out.type];
                    return new File([out], file.name.replace(/\.[^.]+$/, '') + '.' + ext, { type: out.type });
                },
            }));
            Alpine.data('admDialog', close => ({
                dirty: false, from: null,
                init() {
                    this.from = document.activeElement;
                    document.documentElement.classList.add('adm-locked');
                    this.$nextTick(() => (this.$refs.box.querySelector('.adm-dialog-body :is(input, select, textarea):not([type=hidden])') || this.$refs.box).focus({ preventScroll: true }));
                },
                destroy() {
                    document.documentElement.classList.remove('adm-locked');
                    if (this.from && this.from.isConnected) this.from.focus({ preventScroll: true });
                },
                leave() {
                    if (document.querySelector('.adm-confirm.is-open')) return;
                    if (! this.dirty) return this.$wire.call(close);
                    window.dispatchEvent(new CustomEvent('ask', { detail: { title: 'Discard changes?', text: 'What you typed has not been saved.', button: 'Discard', run: () => this.$wire.call(close) } }));
                },
                trap(event) { adminShell.trap(this.$refs.box, event); },
            }));
            Alpine.data('admTable', size => ({
                size, query: '', page: 0, total: 0, pages: 1,
                init() { this.apply(); },
                apply() {
                    const needle = this.query.trim().toLowerCase();
                    const rows = [...this.$refs.body.querySelectorAll(':scope > [data-row]')];
                    const found = rows.filter(row => ! needle || row.textContent.toLowerCase().includes(needle));
                    this.total = found.length;
                    this.pages = Math.max(1, Math.ceil(found.length / this.size));
                    this.page = Math.max(0, Math.min(this.page, this.pages - 1));
                    const shown = new Set(found.slice(this.page * this.size, (this.page + 1) * this.size));
                    rows.forEach(row => { row.hidden = ! shown.has(row); });
                },
            }));
            Alpine.data('admMenu', () => ({
                open: false, place: '',
                toggle() {
                    if (this.open) return this.hide();
                    this.open = true;
                    requestAnimationFrame(() => requestAnimationFrame(() => {
                        const button = this.$refs.button.getBoundingClientRect(), menu = this.$refs.menu;
                        const below = button.bottom + 4 + menu.offsetHeight <= innerHeight;
                        this.place = 'top:' + Math.max(8, below ? button.bottom + 4 : button.top - 4 - menu.offsetHeight) + 'px;left:' + Math.max(8, Math.min(button.right - menu.offsetWidth, innerWidth - menu.offsetWidth - 8)) + 'px';
                        menu.querySelector('button:not(:disabled)')?.focus({ preventScroll: true });
                    }));
                },
                hide() { if (this.open) { this.open = false; this.$refs.button.focus({ preventScroll: true }); } },
                step(by) {
                    const items = [...this.$refs.menu.querySelectorAll('button:not(:disabled)')];
                    items[(items.indexOf(document.activeElement) + by + items.length) % items.length]?.focus();
                },
            }));
            Alpine.data('admConfirm', () => ({
                open: false, ask: {}, from: null,
                show(detail) { this.ask = detail; this.from = document.activeElement; this.open = true; this.$nextTick(() => this.$refs.cancel.focus()); },
                hide() { this.open = false; if (this.from && this.from.isConnected) this.from.focus({ preventScroll: true }); },
                go() { this.open = false; this.ask.run(); },
                trap(event) { adminShell.trap(this.$refs.box, event); },
            }));
            Alpine.data('admToasts', () => ({
                items: [], next: 0,
                add(detail) {
                    const item = { id: ++this.next, text: detail.message, type: detail.type || 'success' };
                    this.items.push(item);
                    setTimeout(() => { this.items = this.items.filter(other => other.id !== item.id); }, 4000);
                },
            }));
        });
        document.addEventListener('livewire:init', () => Livewire.hook('morphed', () => window.dispatchEvent(new Event('adm-refresh'))));
        document.addEventListener('click', event => {
            const button = event.target.closest('.adm-expand');
            if (button) button.setAttribute('aria-expanded', button.closest('tr').classList.toggle('is-open'));
        });
        ['livewire:navigated', 'DOMContentLoaded'].forEach(name => document.addEventListener(name, () => adminShell.apply()));
        document.addEventListener('keydown', event => { if (event.key === 'Escape') adminShell.close(); });
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/bootstrap1.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/themefy_icon/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/font_awesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ @filemtime(public_path('assets/css/admin.css')) }}">
    <script src="{{ asset('js/jquery1-3.4.1.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('js/bootstrap1.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('js/chart.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('js/ckeditor-classic.js') }}" data-navigate-once></script>
    <script data-navigate-once>
        Chart.defaults.global.defaultFontFamily = '"Plus Jakarta Sans", sans-serif';
        Chart.defaults.global.defaultFontColor = '#64748b';
        Chart.defaults.global.legend.display = false;
        Object.assign(Chart.defaults.doughnut.legend = Chart.defaults.doughnut.legend || {}, { display: true, position: 'bottom' });
        Chart.scaleService.updateScaleDefaults('linear', { ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: 'rgba(100, 116, 139, .18)' } });
        Chart.scaleService.updateScaleDefaults('category', { gridLines: { display: false } });
    </script>
    @livewireStyles
</head>
<body class="adm">
    @livewire('sidebar')
    <div class="adm-overlay" onclick="adminShell.close()"></div>

    @if($canChat)<a href="{{ route('admin.chat') }}" id="admin-chat-pop" class="admin-chat-pop">
        <p class="title">New chat message</p>
        <p class="meta" id="admin-chat-pop-name">Customer</p>
        <p class="text" id="admin-chat-pop-text">You have a new incoming message.</p>
    </a>@endif

    <div class="adm-main">
        <header class="adm-topbar">
            <button type="button" class="adm-iconbtn" onclick="adminShell.menu()" aria-label="Show or hide the menu" aria-controls="adm-sidebar"><x-admin-icon name="menu" size="20" /></button>
            <nav class="adm-crumbs" aria-label="Breadcrumb">
                <a wire:navigate href="{{ route('admin.dashboard') }}">Home</a>
                @if($group)<span>/</span><span>{{ $group }}</span>@endif
                <span>/</span><strong>{{ $currentPageTitle }}</strong>
            </nav>
            <div class="adm-actions">
                <a class="adm-iconbtn" href="{{ route('home') }}" target="_blank" rel="noopener" title="View website" aria-label="View website"><x-admin-icon name="external-link" size="18" /></a>
                <button type="button" class="adm-iconbtn" onclick="adminShell.theme()" title="Light or dark" aria-label="Switch between light and dark"><x-admin-icon name="moon" size="18" class="adm-moon" /><x-admin-icon name="sun" size="18" class="adm-sun" /></button>
                @if($canChat)<a class="adm-iconbtn" href="{{ route('admin.chat') }}" title="{{ $usesTawkChat ? 'Open Tawk inbox' : 'Open chat inbox' }}" aria-label="Chat inbox"><x-admin-icon name="messages-square" size="18" />@unless($usesTawkChat)<span id="admin-chat-badge" class="adm-count" data-count="{{ $initialUnreadChats }}">{{ $initialUnreadChats }}</span>@endunless</a>@endif
                <details class="adm-profile" x-data x-on:click.outside="$el.open = false">
                    <summary><span class="adm-avatar">{{ $initials ?: 'A' }}</span><span class="adm-who"><strong>{{ $adminName }}</strong><small>{{ auth()->user()?->role?->name ?? 'No role' }}</small></span><x-admin-icon name="chevron-down" size="14" /></summary>
                    <div>
                        <p>{{ auth()->user()?->email }}</p>
                        <a wire:navigate href="{{ route('admin.change-password') }}"><x-admin-icon name="key-round" /> Change password</a>
                        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit"><x-admin-icon name="log-out" /> Sign out</button></form>
                    </div>
                </details>
            </div>
        </header>
        <main class="adm-page">
            <div class="adm-head"><h1 class="adm-title">{{ $currentPageTitle }}</h1><p>{{ \App\Support\AdminContent::ABOUT[$currentPageTitle] ?? '' }}</p></div>
            <div class="row">{{ $slot }}</div>
        </main>
        @livewire('footer')
    </div>
    @stack('modals')
    <div class="adm-dialog adm-confirm" x-data="admConfirm" x-on:ask.window="show($event.detail)" x-on:keydown.escape.window.stop="open && hide()" x-on:keydown.tab="trap($event)" x-show="open" x-bind:class="open && 'is-open'" style="display:none">
        <div class="adm-dialog-box is-sm" role="alertdialog" aria-modal="true" aria-labelledby="adm-ask-title" x-ref="box">
            <header><h2 id="adm-ask-title" x-text="ask.title"></h2><p x-text="ask.text"></p></header>
            <footer><button type="button" class="btn btn-secondary" x-ref="cancel" x-on:click="hide()">Cancel</button><button type="button" class="btn btn-danger" x-on:click="go()" x-text="ask.button"></button></footer>
        </div>
    </div>
    <div class="adm-toasts" role="status" aria-live="polite" x-data="admToasts" x-on:toast.window="add($event.detail)" x-on:notify.window="add($event.detail)">
        <template x-for="item in items" x-bind:key="item.id"><p x-bind:class="'is-' + item.type" x-text="item.text"></p></template>
    </div>
    <script>
        (function () {
            @if(! $usesTawkChat && $canChat)
                    const badgeEl = document.getElementById('admin-chat-badge');
                    const popEl = document.getElementById('admin-chat-pop');
                    const popNameEl = document.getElementById('admin-chat-pop-name');
                    const popTextEl = document.getElementById('admin-chat-pop-text');
                    const realtimeUrl = "{{ route('admin.chat.realtime') }}";
                    const isOnChatPage = "{{ request()->routeIs('admin.chat') ? '1' : '0' }}" === '1';
                    let lastSeenMessageId = Number("{{ $initialLatestUserMessageId }}") || 0;
                    let hideTimer = null;

                    const showPopup = (name, text) => {
                        if (!popEl || isOnChatPage) {
                            return;
                        }

                        popNameEl.textContent = name || 'Customer';
                        popTextEl.textContent = text || 'You have a new incoming message.';
                        popEl.classList.add('active');

                        if (hideTimer) {
                            clearTimeout(hideTimer);
                        }

                        hideTimer = setTimeout(() => {
                            popEl.classList.remove('active');
                        }, 4500);
                    };

                    const refreshChatMeta = () => {
                        fetch(realtimeUrl, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin',
                        })
                            .then((response) => response.json())
                            .then((data) => {
                                if (badgeEl && typeof data.unread_chats !== 'undefined') {
                                    badgeEl.textContent = badgeEl.dataset.count = data.unread_chats;
                                }

                                const latestId = Number(data.latest_user_message_id || 0);
                                if (latestId > lastSeenMessageId) {
                                    showPopup(data.latest_user_name, data.latest_user_message);
                                    lastSeenMessageId = latestId;
                                }
                            })
                            .catch(() => {});
                    };

                    refreshChatMeta();
                    clearInterval(window.adminChatTimer);
                    window.adminChatTimer = setInterval(refreshChatMeta, 8000);
                @endif
        })();
    </script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
