
<div>
    <x-page-banner :title="\App\Models\SiteContent::text('news_page_title')" :crumb="\App\Models\SiteContent::text('news_page_title')" />
    
    <section class="th-blog-wrapper space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-40"> 
                @if($blogs->isNotEmpty())
                <div class="col-xxl-8 col-lg-7">
                   @foreach ($blogs as $blog)
                        <div class="th-blog blog-single has-post-thumbnail">
                        <div class="blog-img">
                            <a wire:navigate href="/news-and-updates/details/{{ $blog->slug }}">
                                <img src="{{ asset('storage/'.$blog->image) }}" alt="">
                            </a>
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a class="author" href="/news-and-updates/details/{{ $blog->slug }}">
                                    <i class="far fa-user"></i>@txt('posted_by')
                                </a>
                                 <a href="/news-and-updates/details/{{ $blog->slug }}">
                                    <i class="fa-light fa-calendar-days"></i>{{ $blog->date()?->format('d F, Y') }}
                                </a>
                               
                             </div>
                            <h2 class="blog-title">
                                <a wire:navigate href="/news-and-updates/details/{{ $blog->slug }}">{{$blog->title}}</a>
                            </h2>
                            <p class="blog-text">
                               {{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($blog->description)), \App\Models\SiteContent::number('news_chars'), '...') }}

                            </p>
                            <a wire:navigate href="/news-and-updates/details/{{ $blog->slug }}" class="th-btn">@txt('read_more')
                                <div class="icon">
                                    <i class="fa-solid fa-arrow-up-right ms-3"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                   @endforeach
                   

                    <div class="th-pagination">
                        {{-- <ul>
                             <li>
                                <a href="blog.html">
                                    <i class="far fa-arrow-left"></i>
                                </a>
                            </li>
                            <li>
                                <a href="blog.html">1</a>
                            </li>
                            <li>
                                <a href="blog.html">2</a>
                            </li>
                            <li>
                                <a href="blog.html">3</a>
                            </li>
                            <li>
                                <a href="blog.html">
                                    <i class="far fa-arrow-right"></i>
                                </a>
                            </li>
                        </ul> --}}
                        {{ $blogs->links() }}
                    </div>
                </div>
                @else
                <div class="col-xxl-8 col-lg-7">
                    @txt('news_empty')
                </div>
                @endif
                <div class="col-xxl-4 col-lg-5">
                    <aside class="sidebar-area">
                        {{-- <div class="widget widget_search">
                            <form class="search-form">
                                <input type="text" placeholder="Enter Keyword"> 
                                <button type="submit"><i class="far fa-search"></i></button>
                            </form>
                        </div> --}}
                         {{-- <div class="widget widget_categories">
                            <h3 class="widget_title">Post Categories</h3>
                            <ul>
                                <li>
                                    <a href="blog.html">Compliance Audits</a> 
                                    <span>(8)</span>
                                </li>
                                <li>
                                    <a href="blog.html">Employee Relations</a> <span>(10)</span>
                                </li>
                                <li>
                                    <a href="blog.html">HR Consulting</a> <span>(12)</span>
                                </li>
                                <li>
                                    <a href="blog.html">Legal Contract</a> <span>(6)</span>
                                </li>
                                <li>
                                    <a href="blog.html">Small Business HR</a> <span>(8)</span>
                                </li>
                                <li>
                                    <a href="blog.html">Business Management</a> <span>(11)</span>
                                </li>
                            </ul>
                         </div> --}}
                        <div class="widget">
                            
                            <h3 class="widget_title">@txt('news_recent')</h3>
                            <div class="recent-post-wrap">
                                @if($recents->isNotEmpty())
                                    @foreach ($recents as $recent)
                                    <div class="recent-post">
                                        <div class="media-img">
                                            <a wire:navigate href="/news-and-updates/details/{{ $recent->slug }}">
                                                <img src="{{ asset('storage/'.$recent->image) }}" alt="">
                                            </a>
                                        </div>
                                        <div class="media-body">
                                            <div class="recent-post-meta">
                                                <a wire:navigate href="/news-and-updates/details/{{ $recent->slug }}">
                                                    <i class="fa-light fa-calendar-days"></i>
                                                   {{ $recent->date()?->format('d F, Y') }}
                                                </a>
                                            </div>
                                            <h4 class="post-title">
                                                <a wire:navigate class="text-inherit" href="/news-and-updates/details/{{ $recent->slug }}">{{ $recent->title }}</a>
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
