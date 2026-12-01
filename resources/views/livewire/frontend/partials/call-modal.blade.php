<div class="ckm ckm-modal" x-data="{ open: false }" x-effect="document.documentElement.classList.toggle('ckm-modal-open', open)" x-show="open" x-cloak style="display:none"
     x-on:open-call.window="open = true" x-on:keydown.escape.window="open = false" x-on:click.self="open = false"
     x-trap.noscroll="open" role="dialog" aria-modal="true" aria-labelledby="ckm-call-title">
    <div class="ckm-modal-box">
        <button type="button" class="ckm-close" aria-label="@txt('aria_close')" x-on:click="open = false"><x-ck-icon name="x" size="20" /></button>
        <div class="ckm-modal-head"><span class="ckm-iconbox"><x-ck-icon name="calendar" size="20" /></span><div><h2 id="ckm-call-title">{{ \App\Models\SiteContent::text('call_title') }}</h2><p class="ckm-sub">{{ \App\Models\SiteContent::text('call_text') }}</p></div></div>
        @livewire('frontend.inquiry-form', ['mode' => 'call'], key('call-form'))
    </div>
</div>
