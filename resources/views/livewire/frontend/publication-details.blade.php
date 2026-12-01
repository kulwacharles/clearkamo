
<div>
    <x-page-banner :title="\App\Models\SiteContent::text('pub_crumb')" :crumb="\App\Models\SiteContent::text('pub_crumb')" />
    <section class="th-blog-wrapper blog-details space-top space-extra2-bottom">
        <div class="container">
            <div class="row gx-10">
                <div class="col-xxl-8 col-md-12 col-lg-8">
                    <div class="th-blog blog-single">
                        <div class="blog-img">
                            <img src="{{ asset('storage/'.$publication->image) }}" alt="">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a class="author">
                                    <i class="far fa-user">
                                        </i>
                                        @txt('posted_by')
                                </a> 
                                <a>
                                    <i class="fa-light fa-calendar-days"></i>
                                    {{ $publication->year }}
                                </a>
                            </div>
                            <h2 class="blog-title">{{ $publication->title }}</h2>
                            @if(!empty($publication->link))
                                <a href="{{ $publication->link }}" target="_blank" rel="noopener noreferrer" class="th-btn style3 mt-2">
                                    @txt('pub_open') <i class="fas fa-arrow-up-right-from-square ms-2"></i>
                                </a>
                            @endif

                        

                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-md-12 col-lg-4">
                    <aside class="sidebar-area">

                        <div class="widget">
                            <h3 class="widget_title">@txt('pub_others')</h3>
                            <div class="recent-post-wrap">
                                @forelse($otherPublications as $otherPublication)
                                    <div class="recent-post">
                                        <div class="media-img">
                                            <a wire:navigate href="/publication/details/{{ $otherPublication->slug }}">
                                                <img src="{{ asset('storage/'.$otherPublication->image) }}" alt="{{ $otherPublication->title }}">
                                            </a>
                                        </div>
                                        <div class="media-body">
                                            <div class="recent-post-meta">
                                                <a wire:navigate href="/publication/details/{{ $otherPublication->slug }}">
                                                    <i class="fa-light fa-calendar-days"></i>{{ $otherPublication->year }}
                                                </a>
                                            </div>
                                            <h4 class="post-title">
                                                <a class="text-inherit" wire:navigate href="/publication/details/{{ $otherPublication->slug }}">
                                                    {{ $otherPublication->title }}
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                @empty
                                    <p class="mb-0">@txt('pub_none')</p>
                                @endforelse
                            </div>
                        </div>
                      </aside>
                    </div>
                </div>
            </div>
        </section>
</div>
