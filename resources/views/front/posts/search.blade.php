@extends('front.layouts.app')
@section('title', 'Search Page')
@section('content')
    @foreach ($posts as $item)
        <div class="archive1-custom-col-3">
            <div class="archive-item-wrpp2">
                <div class="archive-shadow arch_margin">
                    <div class="archive1_image2">
                        <a href=" "><img class="lazyload" src="{{ asset('storage/' . $item->image) }}"></a>
                        <div class="archive1-meta">
                            <a href=" "><i class="la la-tags"> </i>
                                {{ $item->created_at->format('M d Y') }}
                            </a>
                        </div>
                    </div>
                    <div class="archive1-padding">
                        <div class="archive1-title2"><a
                                href="">{{ $item->title,  }}
                            </a></div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection
