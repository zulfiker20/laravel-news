@extends('front.layouts.app')
@section('title', 'Search For Date')
@section('content')
    <div class="archive-page1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="archive-topAdd">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 col-md-8">
                    <div class="rachive-info-cats">
                        <a href=" "><i class="las la-home"></i> </a> <i class="las la-chevron-right"></i>
                        Search For Date : {{ $formatDate }}
                    </div>

                    <div class="row">
                        @foreach ($news as $item)
                            <div class="archive1-custom-col-3">
                                <div class="archive-item-wrpp2">
                                    <div class="archive-shadow arch_margin">
                                        <div class="archive1_image2">
                                            <a href=" "><img class="lazyload" src="{{ asset('storage/' . $item->image) }}"></a>
                                            <div class="archive1-meta">
                                                <a href=" "><i class="la la-tags"> </i>
                                                    {{ \Carbon\Carbon::parse($item->post_date)->format('l, dS F Y') }}
                                                </a>
                                            </div>
                                        </div>
                                        <div class="archive1-padding">
                                            <div class="archive1-title2"><a href=" ">
                                                    {{ $item->title }}
                                                </a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="archive1-margin">
                        <div class="archive-content">
                            <div class="row">
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <span aria-current="page" class="page-numbers current">1</span>
                            <a class="page-numbers" href=" ">2</a>
                            <a class="next page-numbers" href=" ">Next »</a>
                        </div>
                    </div>

                    <br><br>

                    <div class="row">
                        <div class="col-lg-12 col-md-12"></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                     <div class="recentPopular">
                        <ul class="nav nav-pills" id="recentPopular-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <div class="nav-link active" id="recent-tab" data-bs-toggle="pill"
                                    data-bs-target="#recent" role="tab" aria-controls="recent"
                                    aria-selected="false"> LATEST </div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="popular-tab" data-bs-toggle="pill" data-bs-target="#popular"
                                    role="tab" aria-controls="popular" aria-selected="false"> POPULAR </div>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane active show  fade" id="recent" role="tabpanel" aria-labelledby="recent">
                            <div class="news-titletab">
                                @php

                                    $newnewspost = App\Models\Post::orderBy('id', 'DESC')->limit(8)->get();

                                @endphp



                                @foreach ($newnewspost as $post)
                                    <div class="tab-image tab-border">

                                        <a href="{{ route('posts.details', $post->slug) }}">
                                            <img class="lazyload" src="{{ asset('storage/' . $post->image) }}"
                                                alt="{{ $post->title }}">
                                        </a>

                                        <h4 class="tab_hadding">
                                            <a href="{{ route('posts.details', $post->slug) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h4>

                                    </div>
                                @endforeach

                            </div>
                        </div>
                        <div class="tab-pane fade" id="popular" role="tabpanel" aria-labelledby="popular">
                            <div class="news-titletab">


                                @php

                                    $newspopular = App\Models\Post::orderBy('view_count', 'DESC')->limit(8)->get();
                                @endphp

                                @foreach ($newspopular as $post)
                                    <div class="tab-image tab-border">

                                        <a href="{{ route('posts.details', $post->slug) }}">
                                            <img class="lazyload" src="{{ asset('storage/' . $post->image) }}"
                                                alt="{{ $post->title }}">
                                        </a>

                                        <h4 class="tab_hadding">
                                            <a href="{{ route('posts.details', $post->slug) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h4>

                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
