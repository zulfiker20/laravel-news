@extends('admin.layouts.app')
@section('title', 'banner update')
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

                                <li class="breadcrumb-item active">Update Banner </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Update Banner</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Form row -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="post" action="{{ route('admin.banner.update', $banner->id) }}" enctype="multipart/form-data">
                                @csrf



                                <div class="row">


                                    <div class="form-group col-md-6 mb-3">
                                        <label for="example-fileinput" class="form-label">Home Banner One</label>
                                        <input type="file" name="home_one" id="image" class="form-control">
                                    </div>




                                    <div class="form-group col-md-6 mb-3">
                                        <label for="example-fileinput" class="form-label">Home Banner Two</label>
                                        <input type="file" name="home_two" id="image2" class="form-control">
                                    </div>

                                   



                                    <div class="form-group col-md-6 mb-3">
                                        <label for="example-fileinput" class="form-label">Home Banner Three</label>
                                        <input type="file" name="home_three" id="image3" class="form-control">
                                    </div>





                                    <div class="form-group col-md-6 mb-3">
                                        <label for="example-fileinput" class="form-label">Home Banner Four</label>
                                        <input type="file" name="home_four" id="image4" class="form-control">
                                    </div>

                                  
                                    <div class="form-group col-md-6 mb-3">
                                        <label for="example-fileinput" class="form-label">News Category Banner</label>
                                        <input type="file" name="news_category_one" id="image5" class="form-control">
                                    </div>



                                    <div class="form-group col-md-6 mb-3">
                                        <label for="example-fileinput" class="form-label">News Details Banner</label>
                                        <input type="file" name="news_details_one" id="image6" class="form-control">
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
