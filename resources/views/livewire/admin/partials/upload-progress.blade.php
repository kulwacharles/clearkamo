{{-- Progress and errors for an admUpload file field (see the admin layout). --}}
<div class="adm-upload" x-show="busy || error" x-cloak role="status" aria-live="polite">
    <div class="adm-upload-bar" x-show="busy"><span x-bind:style="{ width: progress + '%' }"></span></div>
    <small x-show="busy" x-text="status"></small>
    <small class="text-danger" x-show="error" x-text="error"></small>
</div>
