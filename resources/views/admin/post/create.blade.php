@extends('admin.layouts.app')
@section('title', 'Create Post')
@push('css')
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css">
@endpush

@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="container">

            <div class="card">

                <div class="card-header">
                    <h4>Add Post</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('post.store') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        {{-- Category --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Category
                            </label>

                            <div class="col-sm-10">

                                <select name="category_id" class="form-control">

                                    <option value="">Select Category</option>

                                    @foreach($categories as $category)

                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>

                                            {{ $category->category_name }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('category_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>

                        {{-- Subcategory --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Subcategory
                            </label>

                            <div class="col-sm-10">

                                <select name="subcategory_id" class="form-control">

                                    <option value="">Select Subcategory</option>

                                    @foreach($subcategories as $subcategory)

                                        <option value="{{ $subcategory->id }}"
                                            {{ old('subcategory_id') == $subcategory->id ? 'selected' : '' }}>

                                            {{ $subcategory->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                        {{-- Title --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Title
                            </label>

                            <div class="col-sm-10">

                                <input type="text"
                                    name="title"
                                    value="{{ old('title') }}"
                                    class="form-control"
                                    placeholder="Enter Post Title">

                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>

                        {{-- Slug --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Slug
                            </label>

                            <div class="col-sm-10">

                                <input type="text"
                                    name="slug"
                                    value="{{ old('slug') }}"
                                    class="form-control"
                                    placeholder="Enter Slug (Optional)">

                            </div>

                        </div>

                        {{-- Image --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Image
                            </label>

                            <div class="col-sm-10">

                                <input type="file"
                                    name="image"
                                    class="form-control">

                            </div>

                        </div>

                        {{-- Details --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Details
                            </label>

                            <div class="col-sm-10">

                                <textarea name="details"
                                    class="form-control"
                                    rows="6"
                                    placeholder="Enter Post Details">{{ old('details') }}</textarea>

                                @error('details')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>

                        {{-- Tags --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Tags
                            </label>

                            <div class="col-sm-10">

                                <input type="text"
                                    name="tags"
                                    data-role="tagsinput"
                                    value="{{ old('tags') }}"
                                    class="form-control"
                                    placeholder="Enter Tags">

                            </div>

                        </div>

                        {{-- Post Date --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Post Date
                            </label>

                            <div class="col-sm-10">

                                <input type="date"
                                    name="post_date"
                                    value="{{ old('post_date', date('Y-m-d')) }}"
                                    class="form-control">

                            </div>

                        </div>

                        {{-- Post Month --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Post Month
                            </label>

                            <div class="col-sm-10">

                                <input type="text"
                                    name="post_month"
                                    value="{{ old('post_month', date('F Y')) }}"
                                    class="form-control">

                            </div>

                        </div>

                        {{-- News Options --}}
                        <div class="row mb-4">

                            <label class="col-sm-2 col-form-label text-secondary">
                                News Options
                            </label>

                            <div class="col-sm-10">

                                <div class="form-check mb-2">

                                    <input type="checkbox"
                                        name="breaking_news"
                                        value="1"
                                        class="form-check-input"
                                        id="breaking_news"
                                        {{ old('breaking_news') ? 'checked' : '' }}>

                                    <label for="breaking_news" class="form-check-label">
                                        Breaking News
                                    </label>

                                </div>

                                <div class="form-check mb-2">

                                    <input type="checkbox"
                                        name="top_slider"
                                        value="1"
                                        class="form-check-input"
                                        id="top_slider"
                                        {{ old('top_slider') ? 'checked' : '' }}>

                                    <label for="top_slider" class="form-check-label">
                                        Top Slider
                                    </label>

                                </div>

                                <div class="form-check mb-2">

                                    <input type="checkbox"
                                        name="first_section_three"
                                        value="1"
                                        class="form-check-input"
                                        id="first_section_three"
                                        {{ old('first_section_three') ? 'checked' : '' }}>

                                    <label for="first_section_three" class="form-check-label">
                                        First Section Three
                                    </label>

                                </div>

                                <div class="form-check mb-2">

                                    <input type="checkbox"
                                        name="first_section_nine"
                                        value="1"
                                        class="form-check-input"
                                        id="first_section_nine"
                                        {{ old('first_section_nine') ? 'checked' : '' }}>

                                    <label for="first_section_nine" class="form-check-label">
                                        First Section Nine
                                    </label>

                                </div>

                            </div>

                        </div>

                        {{-- Status --}}
                        <div class="row mb-4 align-items-center">

                            <label class="col-sm-2 col-form-label text-secondary">
                                Status
                            </label>

                            <div class="col-sm-10">

                                <select name="status" class="form-control">

                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                        </div>

                        {{-- Buttons --}}
                        <div class="row">

                            <div class="col-sm-2"></div>

                            <div class="col-sm-10">

                                <button type="submit" class="btn btn-primary">
                                    Save Post
                                </button>

                                <a href="{{ route('post.index') }}"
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
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
<script>
    $(document).ready(function () {
        $('#tags').tagsinput({
            trimValue: true,
            confirmKeys: [13, 44],
            maxTags: 10
        });
    });
</script>
@endpush


@endsection