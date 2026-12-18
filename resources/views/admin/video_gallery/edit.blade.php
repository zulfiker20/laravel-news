@extends('admin.layouts.app')

@section('title', 'Edit Video Gallery')
@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="container">

            <div class="card">
                <div class="card-header">
                    <h4>Edit Video Gallery</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.video_gallery.update', $videoGallery->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        {{-- Title --}}
                        <div class="row mb-4 align-items-center">
                            <label for="title"
                                class="col-sm-2 col-form-label text-secondary">
                                Title
                            </label>

                            <div class="col-sm-10">
                                <input type="text"
                                    name="title"
                                    id="title"
                                    value="{{ old('title', $videoGallery->title) }}"
                                    class="form-control"
                                    placeholder="Enter video title">

                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Video URL --}}
                        <div class="row mb-4 align-items-center">
                            <label for="url"
                                class="col-sm-2 col-form-label text-secondary">
                                Video URL
                            </label>

                            <div class="col-sm-10">
                                <input type="url"
                                    name="url"
                                    id="url"
                                    value="{{ old('url', $videoGallery->url) }}"
                                    class="form-control"
                                    placeholder="Enter YouTube video URL">

                                @error('url')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Post Date --}}
                        <div class="row mb-4 align-items-center">
                            <label for="post_date"
                                class="col-sm-2 col-form-label text-secondary">
                                Post Date
                            </label>

                            <div class="col-sm-10">
                                <input type="date"
                                    name="post_date"
                                    id="post_date"
                                    value="{{ old('post_date', $videoGallery->post_date) }}"
                                    class="form-control">

                                @error('post_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Current Image --}}
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-2 col-form-label text-secondary">
                                Current Image
                            </label>

                            <div class="col-sm-10">
                                @if($videoGallery->image)
                                    <img src="{{ asset('storage/'.$videoGallery->image) }}"
                                        width="120"
                                        height="90"
                                        style="object-fit: cover;">
                                @else
                                    <span>No Image Available</span>
                                @endif
                            </div>
                        </div>

                        {{-- New Image --}}
                        <div class="row mb-4 align-items-center">
                            <label for="image"
                                class="col-sm-2 col-form-label text-secondary">
                                Change Image
                            </label>

                            <div class="col-sm-10">
                                <input type="file"
                                    name="image"
                                    id="image"
                                    class="form-control"
                                    accept="image/*">

                                <small class="text-muted">
                                    Leave empty to keep the current image.
                                </small>

                                @error('image')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="row">
                            <div class="col-sm-2"></div>

                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-primary">
                                    Update Video Gallery
                                </button>

                                <a href="{{ route('admin.video_gallery.index') }}"
                                    class="btn btn-secondary">
                                    Back
                                </a>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection