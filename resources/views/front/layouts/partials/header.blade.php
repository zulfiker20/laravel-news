  @php
      $cdate = new DateTime();
  @endphp


  <header class="themesbazar_header">
      <div class="container">
          <div class="row">
              <div class="col-lg-4 col-md-4">
                  <div class="date">
                      <i class="lar la-calendar"></i>
                      Dhaka, Saturday, 10th September 2022
                  </div>
              </div>
              <div class="col-lg-4 col-md-4">
                  <form class="header-search" action="{{ route('post.search') }}" method="post">
                        @csrf
                      <input type="text" name="search" placeholder="Search Here" value="{{ request('search') }}">
                      <button type="submit" value="Search"> <i class="las la-search"></i> </button>
                  </form>
              </div>
              <div class="col-lg-4 col-md-4">
                  <div class="header-social">
                      <ul>
                          <li> <a href="https://www.facebook.com/" target="_blank" title="facebook"><i
                                      class="lab la-facebook-f"></i> </a> </li>
                          <li><a href="https://twitter.com/" target="_blank" title="twitter"><i class="lab la-twitter">
                                  </i> </a></li>

                          @auth

                              <li><a href="{{ route('user.dashboard') }}"><b>Dashboard</b></a></li>
                              <li>
                                  <a href="{{ route('user.logout') }}"> <b>🟠 Logout </b> </a>
                              </li>
                          @else
                              <li><a href="{{ route('login') }}"><b>Login</b></a></li>
                              <li><a href="{{ route('register') }}"><b>Register</b></a></li>
                          @endauth
                      </ul>
                  </div>
              </div>
          </div>
      </div>

      <section class="logo-banner">
          <div class="container">
              <div class="row">
                  <div class="col-lg-4 col-md-4">
                      <div class="logo">
                          <a href=" " title="NewsFlash">
                              <img src="assets/images/logo.png" alt="NewsFlash" title="NewsFlash">
                          </a>
                      </div>
                  </div>
                  <div class="col-lg-8 col-md-8">
                      <div class="banner">
                          <a href=" " target="_blank">

                          </a>
                      </div>
                  </div>
              </div>
          </div>
      </section>

  </header>


  <div class="menu_section sticky" id="myHeader">
      <div class="container">
          <div class="row">
              <div class="col-lg-12 col-md-12">
                  <div class="mobileLogo">
                      <a href=" " title="NewsFlash">
                          <img src="assets/images/footer_logo.gif" alt="Logo" title="Logo">
                      </a>
                  </div>
                  <div class="stellarnav dark desktop"><a href="https://newssitedesign.com/newsflash/#"
                          class="menu-toggle full"><span class="bars"><span></span><span></span><span></span></span>
                      </a>
                      <ul id="menu-main-menu" class="menu">
                          <li id="menu-item-89"
                              class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-89">
                              <a href="https://newssitedesign.com/newsflash" aria-current="page"> <i
                                      class="fa-solid fa-house-user"></i> Home</a>
                          </li>
                          @php
                              $categories = App\Models\Category::orderBy('category_name', 'ASC')->limit(5)->get();
                          @endphp

                          @foreach ($categories as $category)
                              <li id="menu-item-291"
                                  class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-291 has-sub">
                                  <a href=" ">{{ $category->category_name }}</a>
                                  <ul class="sub-menu">
                                      @php
                                          $subcategories = App\Models\Subcategory::where('category_id', $category->id)
                                              ->orderBy('name', 'ASC')
                                              ->get();
                                      @endphp
                                      @foreach ($subcategories as $subcategory)
                                          <li id="menu-item-294"
                                              class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-294">
                                              <a href="">{{ $subcategory->name }}</a>
                                          </li>
                                      @endforeach
                                  </ul>
                                  <a class="dd-toggle" href=" "><span class="icon-plus"></span></a>
                              </li>
                          @endforeach



                      </ul>
                  </div>
              </div>
          </div>
      </div>
  </div>



  <div class="top-scroll-section5">
      <div class="container">
          <div class="alert" role="alert">
              <div class="scroll-section5">
                  <div class="row">
                      <div class="col-md-12 top_scroll2">
                          <div class="scroll5-left">
                              <div id="scroll5-left">
                                  <span> Breaking News :: </span>
                              </div>
                          </div>
                          <div class="scroll5-right">
                              <marquee direction="left" scrollamount="5px" onmouseover="this.stop()"
                                  onmouseout="this.start()">
                                  @php

                                      $breaking_news = App\Models\Post::where('status', 1)
                                          ->where('breaking_news', 1)
                                          ->limit(7)
                                          ->get();
                                  @endphp
                                  @foreach ($breaking_news as $news)
                                       <a href=" ">
                                      <img src="assets/images/favicon.gif" alt="Logo" title="Logo" width="30px"
                                          height="auto">
                                      {{ $news->title }}
                                      </a>
                                  @endforeach
                                      
                               
                                 

                              </marquee>
                          </div>
                          <div class="scroolbar5">
                              <button data-bs-dismiss="alert" aria-label="Close"><span
                                      aria-hidden="true">×</span></button>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
