@extends('admin.layouts.app')
@section('title', 'Edit Category')
@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <div class="container">

                <div class="card">
                    <div class="card-header">
                        <h4>Edit Category</h4>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.category.update', $category->id) }}"
                            method="POST">

                            @csrf

                            {{-- Category Name --}}
                            <div class="row mb-4 align-items-center">
                                <label for="category_name"
                                    class="col-sm-2 col-form-label text-secondary">
                                    Category Name
                                </label>

                                <div class="col-sm-10">
                                    <input type="text"
                                        name="category_name"
                                        id="category_name"
                                        value="{{ old('category_name', $category->category_name) }}"
                                        class="form-control"
                                        placeholder="Enter category name">

                                    @error('category_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                           
                            {{-- Buttons --}}
                            <div class="row">
                                <div class="col-sm-2"></div>

                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">
                                        Update Category
                                    </button>

                                    <a href="{{ route('admin.category.index') }}"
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