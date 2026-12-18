@extends('admin.layouts.app')
@section('title', 'All Video Gallery')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="container">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Video Gallery List</h4>

                    <a href="{{ route('admin.video_gallery.create') }}"
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Video Gallery
                    </a>
                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="datatable"
                            class="table table-bordered table-striped dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                            <thead>
                                <tr>
                                    <th style="width: 60px;">SL</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Video URL</th>
                                    <th>Post Date</th>
                                    <th style="width: 150px;">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($videoGalleries as $videoGallery)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            @if($videoGallery->image)
                                                <img src="{{ asset('storage/'.$videoGallery->image) }}"
                                                    width="80" height="60"
                                                    style="object-fit: cover;">
                                            @else
                                                No Image
                                            @endif
                                        </td>

                                        <td>{{ $videoGallery->title }}</td>

                                        <td>
                                            @if($videoGallery->url)
                                                <a href="{{ $videoGallery->url }}"
                                                   target="_blank">
                                                    View Video
                                                </a>
                                            @endif
                                        </td>

                                        <td>{{ $videoGallery->post_date }}</td>

                                        <td>
                                            <a href="{{ route('admin.video_gallery.edit', $videoGallery->id) }}"
                                                class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.video_gallery.delete', $videoGallery->id) }}"
                                                method="POST"
                                                style="display: inline-block;">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this video gallery?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection