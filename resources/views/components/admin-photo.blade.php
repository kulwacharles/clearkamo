@props(['label', 'model', 'current' => null, 'file' => null])
@php
    $preview = null;
    try {
        $preview = $file?->temporaryUrl();
    } catch (\Throwable) {
        // Not a picture that can be previewed; validation explains it on save.
    }
    $preview ??= $current;
@endphp
<div class="adm-field" x-data="admUpload(@js($model), true)">
    <label class="form-label" for="p-{{ $model }}">{{ $label }}</label>
    @if($preview)<img class="adm-photo" src="{{ $preview }}" alt="Current picture">@endif
    <input class="form-control" type="file" id="p-{{ $model }}" accept=".jpg,.jpeg,.png,.webp" x-on:change="pick($event)" x-bind:disabled="busy">
    @include('livewire.admin.partials.upload-progress')
    @error($model)<small class="text-danger">{{ $message }}</small>@enderror
</div>
