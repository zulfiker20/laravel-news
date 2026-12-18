@extends('admin.layouts.app')
@section('title', 'Edit Admin')
@section('content')

<div class="content">

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <a href="{{ route('admin.all') }}"
                                class="btn btn-secondary waves-effect waves-light">
                                Back to Admin List
                            </a>
                        </ol>
                    </div>

                    <h4 class="page-title">Edit Admin</h4>

                </div>
            </div>
        </div>

        {{-- Edit Admin Form --}}
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="header-title mb-4">Update Admin Information</h4>

                        <form action="{{ route('admin.update', $admin->id) }}"
                            method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            {{-- Name --}}
                            <div class="row mb-3">
                                <label class="col-md-2 col-form-label">
                                    Name
                                </label>

                                <div class="col-md-10">
                                    <input type="text"
                                        name="name"
                                        class="form-control"
                                        value="{{ old('name', $admin->name) }}"
                                        placeholder="Enter admin name">

                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="row mb-3">
                                <label class="col-md-2 col-form-label">
                                    Email
                                </label>

                                <div class="col-md-10">
                                    <input type="email"
                                        name="email"
                                        class="form-control"
                                        value="{{ old('email', $admin->email) }}"
                                        placeholder="Enter email address">

                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Username --}}
                            <div class="row mb-3">
                                <label class="col-md-2 col-form-label">
                                    Username
                                </label>

                                <div class="col-md-10">
                                    <input type="text"
                                        name="username"
                                        class="form-control"
                                        value="{{ old('username', $admin->username) }}"
                                        placeholder="Enter username">

                                    @error('username')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Phone --}}
                            <div class="row mb-3">
                                <label class="col-md-2 col-form-label">
                                    Phone
                                </label>

                                <div class="col-md-10">
                                    <input type="text"
                                        name="phone"
                                        class="form-control"
                                        value="{{ old('phone', $admin->phone) }}"
                                        placeholder="Enter phone number">

                                    @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>


                            {{-- Buttons --}}
                            <div class="row">
                                <div class="col-md-10 offset-md-2">

                                    <button type="submit"
                                        class="btn btn-primary waves-effect waves-light">
                                        <i class="fas fa-save"></i> Update Admin
                                    </button>

                                    <a href="{{ route('admin.all') }}"
                                        class="btn btn-secondary waves-effect">
                                        Cancel
                                    </a>

                                </div>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection