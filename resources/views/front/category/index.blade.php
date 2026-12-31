@extends('front.layouts.app')
@section('title', 'Category')
@section('content')

<div class="container">

    <div class="row">

        <div class="col-md-12">

            <h2 class="mb-4">
                {{ $category->category_name }}
            </h2>

            <div class="row">

                @forelse($posts as $post)

                    <div class="col-md-4 mb-4">

                        <div class="card">

                            @if($post->image)
                                <img
                                    src="{{ asset('storage/' . $post->image) }}"
                                    class="card-img-top"
                                    alt="{{ $post->title }}"
                                    style="height:200px; object-fit:cover;"
                                >
                            @endif

                            <div class="card-body">

                                <h5 class="card-title">
                                    {{ $post->title }}
                                </h5>

                                <p class="card-text">
                                    {{ Str::limit(strip_tags($post->details), 100) }}
                                </p>

                                <small>
                                    {{ $post->post_date }}
                                </small>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-md-12">
                        <h4>No Posts Found!</h4>
                    </div>

                @endforelse

            </div>

            <div class="mt-4">
                {{ $posts->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
