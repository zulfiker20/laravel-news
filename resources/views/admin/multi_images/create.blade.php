
@extends('admin.layouts.app')
@section('title', 'Create Multiple Images')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="container">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Add Multiple Images</h4>

                    <a href="{{ route('admin.multi_image.index') }}"
                       class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.multi_image.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Select Multiple Images
                            </label>

                            <input type="file"
                                   name="multi_images[]"
                                   class="form-control"
                                accept="image/*"
                                   multiple
                                   required>

                            @error('multi_images')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                            @error('multi_images.*')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <small class="text-muted">
                                Allowed formats: JPG, JPEG, PNG, WEBP.
                                Maximum size: 2MB per image.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Upload Images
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
