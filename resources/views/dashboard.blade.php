@extends('front.layouts.app')
@section('content')
    <div class="contact-page">
        <div class="container">


            <div class="row">
                <div class="col-md-4">

                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="contact-wrpp">

                                <figure class="authorPage-image">
                                    <img alt="" src="{{ !empty($adminData->photo) ? url('upload/admin_images/' . $adminData->photo) : url('upload/no_image.jpg') }}"
                                        height="96" width="96" loading="lazy">
                                </figure>
                                <h1 class="authorPage-name">
                                    <a href=" "> {{ $adminData->name }} </a>
                                </h1>
                                <h6 class="authorPage-name">
                                    {{ $adminData->email }}
                                </h6>

                                <ul>
                                    <li><a href="{{ route('user.dashboard') }}"><b>🟢 Your Profile </b></a> </li>
                                    <li> <a href="{{ route('user.change.password') }}"> <b>🔵 Change Password </b> </a> </li>
                                    <li> <a href=""> <b>🟠 Read Later List </b> </a> </li>
                                    <li> <a href="{{ route('user.logout') }}"> <b>🟠 Logout </b> </a> </li>
                                </ul>

                            </div>
                        </div>
                    </div>


                </div>

                <div class="col-md-8">


                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="contact-wrpp">
                                <h4 class="contactAddess-title text-center">
                                    User Account </h4>
                                <div role="form" class="wpcf7" id="wpcf7-f437-o1" lang="en-US" dir="ltr">
                                    <div class="screen-reader-response">
                                        <p role="status" aria-live="polite" aria-atomic="true"></p>
                                        <ul></ul>
                                    </div>
                                    <form action="{{ route('user.profile.update') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div style="display: none;">

                                        </div>

                                        <div class="main_section">
                                            <div class="row">


                                                <div class="col-md-12 col-sm-12">
                                                    <div class="contact-title ">
                                                        User Name *
                                                    </div>
                                                    <div class="contact-form">
                                                        <span class="wpcf7-form-control-wrap sub_title"><input
                                                                type="text" name="name" size="40"
                                                                value="{{ $adminData->name }}"
                                                                class="wpcf7-form-control wpcf7-text" aria-invalid="false"
                                                                placeholder="Email"></span>
                                                    </div>
                                                </div>



                                                <div class="col-md-12 col-sm-12">
                                                    <div class="contact-title ">
                                                        Email *
                                                    </div>
                                                    <div class="contact-form">
                                                        <span class="wpcf7-form-control-wrap sub_title"><input
                                                                type="text" name="email" size="40"
                                                                value="{{ $adminData->email }}"
                                                                class="wpcf7-form-control wpcf7-text" aria-invalid="false"
                                                                placeholder="Email"></span>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 col-sm-12">
                                                    <div class="contact-title ">
                                                        Phone *
                                                    </div>
                                                    <div class="contact-form">
                                                        <span class="wpcf7-form-control-wrap sub_title"><input
                                                                type="text" name="phone" size="40"
                                                                value="{{ $adminData->phone }}"
                                                                class="wpcf7-form-control wpcf7-text" aria-invalid="false"
                                                                placeholder="Phone"></span>
                                                    </div>
                                                </div>


                                                <div class="col-md-12 col-sm-12">
                                                    <div class="contact-title ">
                                                        Photo *
                                                    </div>
                                                    <div class="contact-form">
                                                        <span class="wpcf7-form-control-wrap sub_title"><input
                                                                type="file" name="photo" size="40"
                                                                class="wpcf7-form-control wpcf7-text"
                                                                aria-invalid="false" value="{{ $adminData->photo }}"></span>
                                                    </div>
                                                </div>



                                            </div>




                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="contact-btn">
                                                        <button type="submit">Save Changes</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>




                </div>

            </div> <!--  // end row -->




        </div>
    </div>
@endsection
