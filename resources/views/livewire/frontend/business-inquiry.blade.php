<div>
    <x-page-banner :title="\App\Models\SiteContent::text('biz_title')" :crumb="\App\Models\SiteContent::text('biz_crumb')" />

    <section class="space-top space-bottom">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-5">
                    <div class="contact-form-v1 bg-smoke h-100">
                        {{-- <h3 class="fs-32 mb-3 mt-n2">How can W</h3> --}}
                        <p class="mb-3">
                            @txt('biz_text')
                        </p>
                        <ul class="list-unstyled mb-0">
                            @foreach(\App\Models\SiteContent::lines('biz_points') as $point)<li class="mb-2"><i class="fa-light fa-circle-check me-2"></i>{{ $point }}</li>@endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-xl-7">
                    <div class="contact-form-v1 bg-smoke" data-bg-src="assets/img/bg/contact_bg_2.jpg">
                        <h3 class="fs-32 mb-30 mt-n2">@txt('biz_form_title')</h3>

                        @if($submitted)
                            <div class="alert alert-success mb-4">
                                @txt('biz_thanks')
                            </div>
                        @endif

                        <form wire:submit.prevent="submit" class="contact-form">
                            <div class="row">
                                <div class="form-group col-md-6 style-white">
                                    <input type="text" class="form-control" wire:model.defer="full_name" placeholder="@txt('biz_name')" aria-label="@txt('biz_name')">
                                    @error('full_name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-group col-md-6 style-white">
                                    <input type="email" class="form-control" wire:model.defer="email" placeholder="@txt('biz_email')" aria-label="@txt('biz_email')">
                                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-group col-md-6 style-white">
                                    <input type="text" class="form-control" wire:model.defer="phone" placeholder="@txt('biz_phone')" aria-label="@txt('biz_phone')">
                                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-group col-md-6 style-white">
                                    <input type="text" class="form-control" wire:model.defer="company_name" placeholder="@txt('biz_company')" aria-label="@txt('biz_company')">
                                    @error('company_name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-group col-12 style-white">
                                    <textarea class="form-control" rows="4" wire:model.defer="business_summary" placeholder="@txt('biz_summary')" aria-label="@txt('biz_summary')"></textarea>
                                    @error('business_summary') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-btn col-12">
                                    <button class="th-btn w-100" type="submit">@txt('biz_submit')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
