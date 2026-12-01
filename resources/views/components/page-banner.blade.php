@props(['title', 'crumb'])
@php
    $photo = \App\Support\Photo::url(\App\Models\SiteContent::text('page_banner'), 1600);
@endphp
<div @class(['breadcumb-wrapper', 'has-photo' => $photo]) @if($photo) style="--page-banner: url('{{ $photo }}')" @endif>
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">{{ $title }}</h1>
            <ul class="breadcumb-menu">
                <li><a wire:navigate href="/">@txt('home_label')</a></li>
                <li>{{ $crumb }}</li>
            </ul>
        </div>
    </div>
</div>
