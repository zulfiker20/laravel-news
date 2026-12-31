@extends('front.layouts.app')
@section('title', 'Post Detail')
@section('content')
    <section class="single-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8">

                    <div class="single-add">
                    </div>

                    <div class="single-cat-info">
                        <div class="single-home">
                            <i class="la la-home"> </i><a href=" "> HOME </a>
                        </div>
                        <div class="single-cats">
                            <i class="la la-bars"></i> <a href=" "
                                rel="category tag">{{ $posts->category->category_name }}</a>, @if ($posts->subcategory_id == null)
                                <a href="" rel="category tag"> </a>
                            @else
                                <a href=" " rel="category tag">{{ $posts->subcategory->name }}</a>
                            @endif
                        </div>
                    </div>

                    <h1 class="single-page-title">
                        {{ $posts->title }}
                    </h1>
                    <div class="row g-2">
                        <div class="col-lg-1 col-md-2 ">
                            <div class="reportar-image">
                                <img src="assets/images/lazy.jpg">
                            </div>
                        </div>
                        <div class="col-lg-11 col-md-10">
                            <div class="reportar-title">
                                <h4> <a href="{{ route('reporter.all.news', $posts->user_id) }}"> {{ $posts->user->name }}
                                    </a> </h4>
                            </div>
                            <div class="viwe-count">
                                <ul>
                                    <li><i class="la la-clock-o"></i> {{ $posts->created_at->format('d M Y') }}</li>
                                    </li>
                                    <li> / <i class="la la-eye"></i>
                                        {{ $posts->view_count }}
                                        Read
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="single-image">
                        <a href=" "><img class="lazyload" src="{{ asset('storage/' . $posts->image) }}"></a>
                        <h2 class="single-caption2">
                            Caption Caption Caption Caption Caption
                        </h2>
                    </div>

                   
                    <div class="single-details">
                        <p>
                            {{ $posts->details }}
                        </p>
                    </div>
                    <div class="singlePage2-tag">
                        <span> Tags : </span>
                        <a href=" " rel="tag">{{ $posts->tags }}</a>
                    </div>

                    <div class="single-add">
                        <div class="themesBazar_widget">
                            <div class="textwidget">
                                <p><img loading="lazy" class="aligncenter size-full wp-image-74"
                                        src="assets/images/biggapon-1.gif" alt="" width="100%" height="auto">
                                </p>
                            </div>
                        </div>
                    </div>

                    <h3 class="single-social-title">
                        Share News </h3>
                    {{-- <div class="single-page-social">
                        <a href=" " target="_blank" title="Facebook"><i class="lab la-facebook-f"></i></a><a
                            href=" " target="_blank"><i class="lab la-twitter"></i></a><a href=" "
                            target="_blank"><i class="lab la-linkedin-in"></i></a><a href=" " target="_blank"><i
                                class="lab la-digg"></i></a><a href=" " target="_blank"><i
                                class="lab la-pinterest-p"></i></a><a onclick="printFunction()" target="_blank"><i
                                class="las la-print"></i>
                            <script>
                                function printFunction() {
                                    window.print();
                                }
                            </script>
                        </a>
                    </div> --}}

                    @php
    $shareUrl = urlencode(url()->current());
    $shareTitle = urlencode($posts->title ?? '');
    $shareImage = urlencode(asset($posts->image ?? ''));
@endphp

<h3 class="single-social-title">
    Share News
</h3>
<div class="single-page-social">
    <!-- Facebook -->
    <a href="https://facebook.com{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" title="Facebook">
        <i class="lab la-facebook-f"></i>
    </a>

    <!-- Twitter / X -->
    <a href="https://twitter.com{{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" title="Twitter">
        <i class="lab la-twitter"></i>
    </a>

    <!-- LinkedIn -->
    <a href="https://linkedin.com{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" title="LinkedIn">
        <i class="lab la-linkedin-in"></i>
    </a>

    <!-- Digg -->
    <a href="https://digg.com{{ $shareUrl }}&title={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" title="Digg">
        <i class="lab la-digg"></i>
    </a>

    <!-- Pinterest -->
    <a href="https://pinterest.com{{ $shareUrl }}&media={{ $shareImage }}&description={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" title="Pinterest">
        <i class="lab la-pinterest-p"></i>
    </a>

    <!-- Print -->
    <a href="#" onclick="window.print(); return false;" title="Print">
        <i class="las la-print"></i>
    </a>
</div>


                   
                        @foreach ($reviews as $review)
                        @if ($review->status == 0)
                            
                        @else
                            <div class="author2">
                                <div class="author-content2">
                                    <h6 class="author-caption2">
                                        <span>Comment</span>
                                    </h6>
                                    <div class="author-image2">
                                        <img alt="" src="{{ asset('front/assets/images/lazy.jpg') }}"
                                            class="avatar avatar-96 photo" height="96" width="96" loading="lazy">
                                    </div>
                                    <div class="authorContent">
                                        <h1 class="author-name2">
                                            <a href=" "> {{ $review->user->name }} </a>
                                        </h1>
                                       
                                        <div class="author-date2">
                                            {{ Carbon\Carbon::parse($review->created_at)->diffForHumans() }}
                                        </div>
                                        <div class="author-details">
                                            <p>{{ $review->comment }}</p>
                                        </div>
                                    </div>

                                </div>
                            </div> 
                        @endif
                            
                        @endforeach
                    




                    <hr>
                    {{-- @guest
    @else  
@endguest --}}
                    <form action="{{ route('store.review', $posts->id) }}" method="post">
                        @csrf
                        <div style="display: none;">

                        </div>
                        <div class="main_section">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="contact-title">
                                        Comments *
                                    </div>
                                    <div class="contact-form">
                                        <span class="wpcf7-form-control-wrap news_details">
                                            <textarea name="comment" cols="20" rows="5"
                                                class="wpcf7-form-control wpcf7-textarea wpcf7-validates-as-required" aria-required="true" aria-invalid="false"
                                                placeholder="News Details...."></textarea>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="contact-btn">
                                    <input type="submit" value="Submit Comments"
                                        class="wpcf7-form-control has-spinner wpcf7-submit"><span
                                        class="wpcf7-spinner"></span>
                                </div>
                            </div>
                        </div>

                        <div class="wpcf7-response-output" aria-hidden="true"></div>
                    </form>




                    <div class="single_relatedCat">
                        <a href=" ">Related News </a>
                    </div>
                    <div class="row">
                        @foreach ($relatedPosts as $post)
                            <div class="themesBazar-3 themesBazar-m2">
                                <div class="related-wrpp">
                                    <div class="related-image">
                                        <a href="{{ route('posts.details', $post->slug) }}"><img class="lazyload"
                                                src="{{ asset('storage/' . $post->image) }}"></a>
                                    </div>
                                    <h4 class="related-title">
                                        <a href="{{ route('posts.details', $post->slug) }}">{{ $post->title }}</a>
                                    </h4>
                                    <div class="related-meta">
                                        <a href="{{ route('posts.details', $post->slug) }}"><i class="la la-tags"> </i>
                                            {{ $post->created_at->format('l, jS F Y') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="sitebar-fixd" style="position: sticky; top: 0;">
                        <div class="siteber-add">
                            <div class="themesBazar_widget">
                                <div class="textwidget">
                                    <p><img loading="lazy" class="aligncenter size-full wp-image-74"
                                            src="assets/images/biggapon-1.gif" alt="" width="100%"
                                            height="auto"></p>
                                </div>
                            </div>
                        </div>
                        <div class="singlePopular">
                            <ul class="nav nav-pills" id="singlePopular-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <div class="nav-link active" data-bs-toggle="pill"
                                        data-bs-target="#archiveTab_recent" role="tab" aria-controls="archiveRecent"
                                        aria-selected="true"> LATEST </div>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <div class="nav-link" data-bs-toggle="pill" data-bs-target="#archiveTab_popular"
                                        role="tab" aria-controls="archivePopulars" aria-selected="false"> POPULAR
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="pills-tabContentarchive">
                            <div class="tab-pane fade active show" id="archiveTab_recent" role="tabpanel"
                                aria-labelledby="archiveRecent">

                                <div class="archiveTab-sibearNews">

                                    @foreach ($newnewspost as $key => $post)
                                        <div class="archive-tabWrpp archiveTab-border">
                                            <div class="archiveTab-image ">
                                                <a href="{{ route('posts.details', $post->slug) }}"><img class="lazyload"
                                                        src="{{ asset('storage/' . $post->image) }}"></a>
                                            </div>
                                            <a href="{{ route('posts.details', $post->slug) }}"
                                                class="archiveTab-icon2"><i class="la la-play"></i></a>
                                            <h4 class="archiveTab_hadding"><a
                                                    href="{{ route('posts.details', $post->slug) }}"> {{ $post->title }}
                                                </a>
                                            </h4>
                                            <div class="archive-conut">
                                                {{ $key + 1 }}
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                            <div class="tab-pane fade" id="archiveTab_popular" role="tabpanel"
                                aria-labelledby="archivePopulars">
                                <div class="archiveTab-sibearNews">

                                    @foreach ($newspopular as $key => $post)
                                        <div class="archive-tabWrpp archiveTab-border">
                                            <div class="archiveTab-image ">
                                                <a href="{{ route('posts.details', $post->slug) }}"><img class="lazyload"
                                                        src="{{ asset('storage/' . $post->image) }}"></a>
                                            </div>
                                            <a href="{{ route('posts.details', $post->slug) }}"
                                                class="archiveTab-icon2"><i class="la la-play"></i></a>
                                            <h4 class="archiveTab_hadding"><a
                                                    href="{{ route('posts.details', $post->slug) }}"> {{ $post->title }}
                                                </a>
                                            </h4>
                                            <div class="archive-conut">
                                                {{ $key + 1 }}
                                            </div>

                                        </div>
                                    @endforeach


                                </div>
                            </div>
                        </div>
                        <div class="siteber-add2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
@endsection
