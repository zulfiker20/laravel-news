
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
                                                class="avatar avatar-96 photo" height="96" width="96"
                                                loading="lazy">
                                        </figure>
                                        <h1 class="authorPage-name">
                                            <a href=" "> Kazi Ariyan </a>
                                        </h1>
                                        <h6 class="authorPage-name">
                                            kazi@gmail.com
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
                                            Change Password </h4>
                                        <div role="form" class="wpcf7" id="wpcf7-f437-o1" lang="en-US"
                                            dir="ltr">
                                            <div class="screen-reader-response">
                                                <p role="status" aria-live="polite" aria-atomic="true"></p>
                                                <ul></ul>
                                            </div>
                                            <form action="{{ route('user.update.password') }}" method="post" class="wpcf7-form init"
                                                enctype="multipart/form-data" novalidate="novalidate" data-status="init">
                                                @csrf
                                                <div style="display: none;">

                                                </div>

                                                <div class="main_section">
                                                    <div class="row">


                                                        <div class="col-md-12 col-sm-12">
                                                            <div class="contact-title ">
                                                                Old Password *
                                                            </div>
                                                            <div class="contact-form">
                                                                <span class="wpcf7-form-control-wrap sub_title"><input
                                                                        type="password" name="old_password" name="sub_title"
                                                                        size="40" class="form-control" id="current_password"
                                                                        aria-invalid="false"></span>
                                                            </div>
                                                        </div>



                                                        <div class="col-md-12 col-sm-12">
                                                            <div class="contact-title ">
                                                                New Password *
                                                            </div>
                                                            <div class="contact-form">
                                                                <span class="wpcf7-form-control-wrap sub_title"><input
                                                                        type="password" name="new_password" id="new_password"
                                                                        size="40" class="form-control"
                                                                        aria-invalid="false"></span>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12 col-sm-12">
                                                            <div class="contact-title ">
                                                                Confirm Password *
                                                            </div>
                                                            <div class="contact-form">
                                                                <span class="wpcf7-form-control-wrap sub_title">
                                                                    <input type="password" name="new_password_confirmation"
                                                                        id="new_password_confirmation" size="40"
                                                                        class="form-control " aria-invalid="false"></span>
                                                            </div>
                                                        </div>



                                                    </div>




                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="contact-btn">
                                                                <input type="submit" value="Save Changes"
                                                                    class="wpcf7-form-control has-spinner wpcf7-submit"><span
                                                                    class="wpcf7-spinner"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="wpcf7-response-output" aria-hidden="true"></div>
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
