
<div>
    <x-page-banner :title="$blog->title" :crumb="\App\Models\SiteContent::text('news_crumb')" />
    <section class="th-blog-wrapper blog-details space-top space-extra2-bottom">
        <div class="container">
            <div class="row gx-10">
                <div class="col-xxl-8 col-md-8 col-lg-8">
                    <div class="th-blog blog-single">
                        <div class="blog-img">
                            <img src="{{ asset('storage/'.$blog->image) }}" alt="">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a class="author" href="#">
                                    <i class="far fa-user">
                                        </i>
                                        @txt('posted_by')
                                </a> 
                                <a href="#">
                                    <i class="fa-light fa-calendar-days"></i>
                                    {{ $blog->date()?->format('d F, Y') }}
                                </a> 
                                {{-- <a href="/news-and-updates/details/{{ $blog->id }}">
                                    <i class="far fa-comments"></i>
                                    Comments 03
                                </a> --}}
                            </div>
                            <h2 class="blog-title">{{ $blog->title }}</h2>
                            <p>{!! $blog->description !!}</p>

                        

                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-md-4 col-lg-4">
                    <aside class="sidebar-area">

                        <div class="widget">
                            <h3 class="widget_title">@txt('news_recent')</h3>
                            <div class="recent-post-wrap">
                                @if($others && $others->isNotEmpty())
                                    @foreach ($others as $other)
                                        <div class="recent-post">
                                        <div class="media-img">
                                            <a wire:navigate href="/news-and-updates/details/{{ $other->slug }}">
                                                <img src="{{ asset('storage/'.$other->image) }}" alt="">
                                            </a>
                                        </div>
                                        <div class="media-body">
                                            <div class="recent-post-meta">
                                                <a wire:navigate href="/news-and-updates/details/{{ $other->slug }}"><i class="fa-light fa-calendar-days"></i>{{ $other->date()?->format('d F, Y') }}</a>
                                            </div>
                                            <h4 class="post-title">
                                                <a wire:navigate class="text-inherit" href="/news-and-updates/details/{{ $other->slug }}">{{ $other->title }}</a>
                                            </h4>
                                        </div>
                                    </div>
                                    @endforeach
                                    
                                @else
                                    @txt('news_recent_empty')
                                @endif
                            </div>
                        </div>
                      </aside>
                    </div>
                </div>
            </div>
        </section>
</div>
