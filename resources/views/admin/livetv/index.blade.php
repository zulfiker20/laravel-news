@extends('admin.layouts.app')
@section('title', 'Update Live Tv')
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

                                <li class="breadcrumb-item active">Update Live Tv</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Update Live Tv</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Form row -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <form id="myForm" method="post" action="{{ route('admin.livetv.update', $livetv->id) }}"
                                enctype="multipart/form-data">
                                @csrf

                              

                                <div class="row">
                                    <div class="form-group col-md-6 mb-3">
                                        <label for="inputEmail4" class="form-label">Live Url</label>
                                        <input type="text" name="live_url" class="form-control" id="inputEmail4"
                                            value="{{ $livetv->url }}">
                                    </div>

                                    <div class="form-group col-md-6 mb-3">
                                        <label for="inputEmail4" class="form-label">Live Image </label>
                                        <input type="file" name="live_image" class="form-control"id="image" va
                                        lue="{{ $livetv->image }}">
                                    </div>

                                    <div class="form-group col-md-6 mb-3">
                                        <label for="inputEmail4" class="form-label"> </label>
                                        <img id="showImage" src=""
                                            class="rounded-circle avatar-lg img-thumbnail" alt="profile-image">
                                    </div>





                                </div>



                                <button type="submit" class="btn btn-primary waves-effect waves-light">Save
                                    Changes</button>

                            </form>

                        </div> <!-- end card-body -->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->



        </div> <!-- container -->

    </div> <!-- content -->
@endsection
