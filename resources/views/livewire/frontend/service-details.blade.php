<div>
    <x-page-banner :title="\App\Models\SiteContent::text('service_crumb')" :crumb="\App\Models\SiteContent::text('service_crumb')" />
    <section class="th-blog-wrapper blog-details space-top space-extra2-bottom">
        <div class="container">
            <div class="row gx-10">
                <div class="col-xxl-8 col-md-8 col-lg-8">
                    <div class="th-blog blog-single">
                        <div class="blog-img">
                            <img src="{{ asset('storage/'.$service->image) }}" alt="">
                        </div>
                        <div class="blog-content">
                            {{-- <div class="blog-meta">
                                <a class="author" href="blog.html">
                                    <i class="far fa-user">
                                        </i>
                                        Post By Admin
                                </a> 
                                <a href="blog.html">
                                    <i class="fa-light fa-calendar-days"></i>
                                    {{ $service->updated_at->format('d F, Y') }}
                                </a> 
                                <a href="blog-details.html">
                                    <i class="far fa-comments"></i>
                                    Comments 03
                                </a>
                            </div> --}}
                            <h2 class="blog-title">{{ $service->title }}</h2>
                            <p>{!! $service->description !!}</p>

                        

                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-md-3 col-lg-3">
                    <aside class="sidebar-area">

                        <div class="widget">
                            <h3 class="widget_title">@txt('service_others')</h3>
                            <div class="recent-post-wrap">
                                @foreach($otherServices as $otherService)
                                <div class="recent-post">
                                    <div class="media-img">
                                        <a wire:navigate href="/service/details/{{ $otherService->slug }}">
                                            <img src="{{ asset('storage/'.$otherService->image) }}" alt="{{ $otherService->title }}">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="post-title">
                                            <a class="text-inherit" wire:navigate href="/service/details/{{ $otherService->slug }}">
                                                {{ $otherService->title }}
                                            </a>
                                        </h4>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                      </aside>
                    </div>
                </div>
            </div>
        </section>
</div>
