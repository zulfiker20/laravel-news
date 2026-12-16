@php
    $id = Auth::user()->id;
    $userid = App\Models\User::find($id);
    $status = $userid->status;

@endphp

<div class="left-side-menu">

    <div class="h-100" data-simplebar>

        <!-- User box -->
        <div class="user-box text-center">
            <img src="assets/images/users/user-1.jpg" alt="user-img" title="Mat Helme" class="rounded-circle avatar-md">
            <div class="dropdown">
                <a href="javascript: void(0);" class="text-dark dropdown-toggle h5 mt-2 mb-1 d-block"
                    data-bs-toggle="dropdown">Geneva Kennedy</a>
                <div class="dropdown-menu user-pro-dropdown">

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-user me-1"></i>
                        <span>My Account</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-settings me-1"></i>
                        <span>Settings</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-lock me-1"></i>
                        <span>Lock Screen</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-log-out me-1"></i>
                        <span>Logout</span>
                    </a>

                </div>
            </div>
            <p class="text-muted">Admin Head</p>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <ul id="side-menu">

                <li class="menu-title">Navigation</li>

                <li>
                    <a href="#sidebarDashboards" data-bs-toggle="collapse">
                        <i class="mdi mdi-view-dashboard-outline"></i>
                        <span> Dashboards </span>
                    </a>

                </li>



                @if ($status == 'active')
                    <li>
                        <a href="#sidebarpost" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Post Setting </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarpost">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('post.index') }}">All POST Settings</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li class="menu-title mt-2">Components</li>

                    <li>
                        <a href="#sidebarCategory" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Category </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarCategory">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('admin.category.index') }}">All Categories</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.category.create') }}">Create Category</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="#sidebarSubcategory" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Subcategory </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarSubcategory">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('admin.subcategory.index') }}">All Subcategories</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.subcategory.create') }}">Create Subcategory</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="#sidebarAdmin" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Admin </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarAdmin">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('admin.all') }}">All Admins</a>
                                </li>
                                <li>
                                    <a href="">Create Admin</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="#sidebarBanner" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Banner </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarBanner">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('admin.banner.index') }}">All Banners</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="#sidebarvideo" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> video gallery </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarvideo">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('admin.video_gallery.index') }}">All Video Galleries</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="#sidebarTv" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Tv Setting </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarTv">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('admin.livetv.index') }}">All Tv Settings</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="#sidebarReview" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Review Setting </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarReview">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('pending.review') }}">Pending</a>
                                </li>
                                <li>
                                    <a href="{{ route('published.review') }}">Approve</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="#sidebarSeo" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Seo Setting </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarSeo">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('admin.seo.index') }}">All Seo Settings</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="#sidebarPhoto" data-bs-toggle="collapse">
                            <i class="mdi mdi-black-mesa"></i>
                            <span> Photo Setting </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarPhoto">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('admin.multi_image.index') }}">All Photo Settings</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                @else
                @endif

            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>
