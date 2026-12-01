@auth
    <div class="ckm-edits">@foreach(\App\Support\AdminContent::screens($section) as $label => $url)@include('livewire.frontend.partials.edit-link')@endforeach</div>
@endauth
