
@extends('admin.layouts.app')
@section('title', 'Edit Multiple Images')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="container">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Edit Multi Image</h4>

                    <a href="{{ route('admin.multi_image.index') }}"
                       class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.multi_image.update', $image->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Current Image
                            </label>

                            <div class="mb-3">
                                <img src="{{ asset('storage/'.$image->photo_gallery) }}"
                                     width="180"
                                     height="130"
                                     style="object-fit: cover; border-radius: 5px;">
                            </div>

                            <label class="form-label">
                                Choose New Image
                            </label>

                            <input type="file"
                                   name="multi_image"
                                   class="form-control"
                                   accept="image/*">

                            @error('multi_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <small class="text-muted">
                                Allowed formats: JPG, JPEG, PNG, WEBP.
                                Maximum size: 2MB.
                            </small>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Image
                        </button>

                        <a href="{{ route('admin.multi_image.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
