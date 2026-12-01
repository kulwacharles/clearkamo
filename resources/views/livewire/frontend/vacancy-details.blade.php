
<div>
    <x-page-banner :title="$vacancy->title" :crumb="\App\Models\SiteContent::text('vacancy_crumb')" />
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 col-lg-8">
                    <div class="page-single mb-0">
                        <img src="{{ asset('storage/'.$vacancy->image) }}" alt="{{ $vacancy->title }}">
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-4">
                    <aside class="sidebar-area">
                        <div class="widget widget_info"><h3 class="widget_title">@txt('vacancy_box')</h3>
                            <div class="info-list">
                                <ul>
                                    <li>
                                        <div>
                                            <span class="text">@txt('vacancy_name_label')</span> 
                                            <strong class="title">{{$vacancy->title}}</strong>
                                        </div>
                                    </li>
                                     <li>
                                        <div>
                                            <span class="text">@txt('vacancy_department_label')</span> 
                                            <strong class="title">{{$vacancy->department}}</strong>
                                        </div>
                                    </li>
                                     <li>
                                        <div>
                                            <span class="text">@txt('vacancy_report_label')</span> 
                                            <strong class="title">{{$vacancy->report_to}}</strong>
                                        </div>
                                    </li>
                                    <li>
                                        <div>
                                            <span class="text">@txt('vacancy_positions_label')</span> 
                                            <strong class="title">{{$vacancy->positions}}</strong>
                                        </div>
                                    </li>
                                    <li>
                                        <div>
                                            <span class="text">@txt('vacancy_due_label')</span> 
                                            <strong class="title">{{ $vacancy->due_date ? date('d F, Y', strtotime($vacancy->due_date)) : '' }}</strong>
                                        </div>
                                    </li>
                                       <li>
                                        <div>
                                            <span class="text">@txt('vacancy_contract_label')</span> 
                                            <strong class="title">{{$vacancy->contract}}</strong>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </aside>
                </div>
                <div class="col-12">
                    <div class="page-single mb-40 mt-15">
                        <div class="page-content">
                            <h2 class="sec-title page-title h3">@txt('vacancy_overview')</h2>
                            <p class="">
                                {!! $vacancy->description !!}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
