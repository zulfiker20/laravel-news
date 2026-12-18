@extends('admin.layouts.app')
@section('title', 'Create Admin')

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

                    <h4 class="page-title">Add Admin</h4>

                </div>
            </div>
        </div>

        {{-- Create Admin Form --}}
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="header-title mb-4">Admin Information</h4>

                        <form action="{{ route('admin.store') }}"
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
                                        placeholder="Enter admin name"
                                        value="{{ old('name') }}">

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
                                        placeholder="Enter email address"
                                        value="{{ old('email') }}">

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
                                        placeholder="Enter username"
                                        value="{{ old('username') }}">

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
                                        placeholder="Enter phone number"
                                        value="{{ old('phone') }}">

                                    @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                           
                           

                            {{-- Password --}}
                            <div class="row mb-3">
                                <label class="col-md-2 col-form-label">
                                    Password
                                </label>

                                <div class="col-md-10">
                                    <input type="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Enter password">

                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                           

                            {{-- Buttons --}}
                            <div class="row">
                                <div class="col-md-10 offset-md-2">

                                    <button type="submit"
                                        class="btn btn-primary waves-effect waves-light">
                                        <i class="fas fa-save"></i> Save Admin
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
