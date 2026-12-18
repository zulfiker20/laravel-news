@extends('admin.layouts.app')
@section('title', 'Profile')
@section('content')
    <div class="content">

        <!-- Start Content-->
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">UBold</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Contacts</a></li>
                                <li class="breadcrumb-item active">Profile</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Profile</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-4 col-xl-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <!-- প্রোফাইল ছবি (যদি ডাটাবেসে ছবি না থাকে তবে ডিফল্ট ছবি দেখাবে) -->
                            <img src="{{ !empty($adminData->photo) ? url('upload/admin_images/' . $adminData->photo) : url('upload/no_image.jpg') }} "
                                class="rounded-circle avatar-lg img-thumbnail" alt="profile-image">

                            <h4 class="mb-0">{{ $adminData->name }}</h4>
                            <p class="text-muted">{{ $adminData->email }}</p>

                            <button type="button"
                                class="btn btn-success btn-xs waves-effect mb-2 waves-light">Follow</button>
                            <button type="button"
                                class="btn btn-danger btn-xs waves-effect mb-2 waves-light">Message</button>

                            <div class="text-start mt-3">
                                <h4 class="font-13 text-uppercase">About Me :</h4>
                                <p class="text-muted font-13 mb-3">
                                    {{ $adminData->about ?? 'No bio added yet.' }}
                                </p>

                                <p class="text-muted mb-2 font-13">
                                    <strong>Full Name :</strong>
                                    <span class="ms-2">{{ $adminData->name }}</span>
                                </p>

                                <p class="text-muted mb-2 font-13">
                                    <strong>Mobile :</strong>
                                    <span class="ms-2">{{ $adminData->phone ?? 'N/A' }}</span>
                                </p>

                                <p class="text-muted mb-2 font-13">
                                    <strong>Email :</strong>
                                    <span class="ms-2">{{ $adminData->email }}</span>
                                </p>

                                <p class="text-muted mb-1 font-13">
                                    <strong>Location :</strong>
                                    <span class="ms-2">{{ $adminData->address ?? 'N/A' }}</span>
                                </p>
                            </div>

                            <ul class="social-list list-inline mt-3 mb-0">
                                <li class="list-inline-item">
                                    <a href="javascript: void(0);" class="social-list-item border-primary text-primary"><i
                                            class="mdi mdi-facebook"></i></a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="javascript: void(0);" class="social-list-item border-danger text-danger"><i
                                            class="mdi mdi-google"></i></a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="javascript: void(0);" class="social-list-item border-info text-info"><i
                                            class="mdi mdi-twitter"></i></a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="javascript: void(0);"
                                        class="social-list-item border-secondary text-secondary"><i
                                            class="mdi mdi-github"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div> <!-- end card -->
                </div> <!-- end col-->

                <div class="col-lg-8 col-xl-8">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="firstname" class="form-label">User Name</label>
                                <input type="text" name="username" class="form-control" id="firstname"
                                    value="{{ $adminData->username }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="lastname" class="form-label"> Name</label>
                                <input type="text" name="name" class="form-control" id="lastname"
                                    value="{{ $adminData->name }}">
                            </div>
                        </div> <!-- end col -->

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="lastname" class="form-label"> Email </label>
                                <input type="email" name="email" class="form-control" id="lastname"
                                    value="{{ $adminData->email }}">
                            </div>
                        </div> <!-- end col -->

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="lastname" class="form-label"> Phone </label>
                                <input type="text" name="phone" class="form-control" id="lastname"
                                    value="{{ $adminData->phone }}">
                            </div>
                        </div> <!-- end col -->

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="example-fileinput" class="form-label">Admin Photo</label>
                                <input type="file" name="photo" id="example-fileinput" class="form-control">
                            </div>
                        </div> <!-- end col -->

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="example-fileinput" class="form-label"> </label>
                                <img src="{{ !empty($adminData->photo) ? url('upload/admin_images/' . $adminData->photo) : url('upload/no_image.jpg') }} "
                                    class="rounded-circle avatar-lg img-thumbnail" alt="profile-image">
                            </div>
                        </div> <!-- end col -->

                        <div class="col-md-12">
                            <div class="text-end">
                                <button type="submit" class="btn btn-success waves-effect waves-light"><i
                                        class="mdi mdi-content-save"></i> Save</button>
                            </div>
                        </div> <!-- end col -->
                    </form>

                </div> <!-- end row -->
            </div> <!-- end row -->

        </div>
        <!-- end row-->


    </div> <!-- container -->

    </div> <!-- content -->
@endsection
