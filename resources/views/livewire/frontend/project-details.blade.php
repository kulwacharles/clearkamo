
<div>
    <x-page-banner :title="$project->title" :crumb="\App\Models\SiteContent::text('project_crumb')" />
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 col-lg-8">
                    <div class="page-single mb-0">
                        <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}">
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-4">
                    <aside class="sidebar-area">
                        <div class="widget widget_info"><h3 class="widget_title">@txt('project_box')</h3>
                            <div class="info-list">
                                <ul>
                                    <li>
                                        <div>
                                            <span class="text">@txt('project_name_label')</span> 
                                            <strong class="title">{{$project->title}}</strong>
                                        </div>
                                    </li>
                                    <li>
                                        <div>
                                            <span class="text">@txt('project_amount_label')</span> 
                                            <strong class="title">{{$project->amount_funded}}</strong>
                                        </div>
                                    </li>
                                    <li>
                                        <div>
                                            <span class="text">@txt('project_dates_label')</span> 
                                            <strong class="title">{{ collect([$project->start_date, $project->end_date])->filter()->map(fn ($date) => date('Y', strtotime($date)))->unique()->implode(' - ') }}</strong>
                                        </div>
                                    </li>
                                       <li>
                                        <div>
                                            <span class="text">@txt('project_category_label')</span> 
                                            <strong class="title">{{$project->category}}</strong>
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
                            <h2 class="sec-title page-title h3">@txt('project_overview')</h2>
                            <p class="">
                                {!! $project->description !!}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
