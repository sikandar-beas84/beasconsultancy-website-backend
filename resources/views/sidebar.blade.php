<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Beas</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="{{ asset('assets/img/logo/favicon.ico') }}" type="image/x-icon" />

  <!-- Fonts and icons -->
  <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
  <script>
    WebFont.load({
      google: { families: ["Public Sans:300,400,500,600,700"] },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["{{ asset('assets/css/fonts.min.css') }}"],
      },
      active: function () {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/summernote.min.css') }}" />
  
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
</head>

@php
    $role = auth()->user()->role->name;
@endphp

<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="{{ url('/dashboard') }}" class="logo">
                <img src="{{ asset('assets/img/logo/beas_consultancy_and_services_logo.png') }}" alt="navbar brand" class="navbar-brand" height="26" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
            </div>
            <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
        </div>
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                
                <!-- Dashboard (All roles) -->
                <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                    <a href="{{ url('/dashboard') }}" class="collapsed"><i class="fas fa-home"></i><p>Dashboard</p></a>
                </li>

                <!-- User Management (superadmin only) -->
                @if($role == 'superadmin')
                <li class="nav-item {{ request()->is('users','role') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#tables">
                        <i class="fa fa-users"></i>
                        <p>User Management</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ request()->is('users','role') ? 'show' : '' }}" id="tables">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->is('users') ? 'active' : '' }}">
                                <a href="{{ url('/users') }}"><span class="sub-item">Users</span></a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif

                <!-- Content Management (superadmin only) -->
                @if($role == 'superadmin')
                <li class="nav-item {{ request()->is('careers','careers/*','gallery','gallery/*','menus','menus/*','banners','banners/*','blogs','blogs/*') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#careers">
                        <i class="fas fa-table"></i>
                        <p>Content Management</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ request()->is('careers','careers/*','gallery','gallery/*','menus','menus/*','banners','banners/*','blogs','blogs/*') ? 'show' : '' }}" id="careers">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->is('menus','menus/*') ? 'active' : '' }}">
                                <a href="{{ route('menus.index') }}"><span class="sub-item">Menus</span></a>
                            </li>
                            <li class="{{ request()->is('careers','careers/*') ? 'active' : '' }}">
                                <a href="{{ url('/careers') }}"><span class="sub-item">Careers</span></a>
                            </li>
                            <li class="{{ request()->is('gallery','gallery/*') ? 'active' : '' }}">
                                <a href="{{ url('/gallery') }}"><span class="sub-item">Gallery</span></a>
                            </li>
                            <li class="{{ request()->is('banners','banners/*') ? 'active' : '' }}">
                                <a href="{{ url('/banners') }}"><span class="sub-item">Banners</span></a>
                            </li>
                            <li class="{{ request()->is('blogs','blogs/*') ? 'active' : '' }}">
                                <a href="{{ url('/blogs') }}"><span class="sub-item">Blog</span></a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Testimonials, Technologies, Clients, Projects (superadmin only) -->
                <li class="nav-item {{ request()->is('testimonials','testimonial/*') ? 'active' : '' }}">
                    <a href="{{ url('/testimonials') }}" class="collapsed"><i class="fa fa-comments"></i><p>Testimonials</p></a>
                </li>
                <li class="nav-item {{ request()->is('technologies','technology/*') ? 'active' : '' }}">
                    <a href="{{ url('/technologies') }}" class="collapsed"><i class="fa fa-language"></i><p>Technologies</p></a>
                </li>
                <li class="nav-item {{ request()->is('clients','clients/*') ? 'active' : '' }}">
                    <a href="{{ url('/clients') }}" class="collapsed"><i class="fa fa-user"></i><p>Clients & Partner</p></a>
                </li>
                <li class="nav-item {{ request()->is('projects','projects/*') ? 'active' : '' }}">
                    <a href="{{ url('/projects') }}" class="collapsed"><i class="fas fa-file-alt"></i><p>Project</p></a>
                </li>
                @endif

                <!-- Applicants & Enquiries (superadmin & admin) -->
                @if($role == 'superadmin' || $role == 'admin')
                    <li class="nav-item {{ request()->is('applicants','applicants/*') ? 'active' : '' }}">
                        <a href="{{ url('/applicants') }}" class="collapsed"><i class="fas fa-file-alt"></i><p>Applicants</p></a>
                    </li>
                    <li class="nav-item {{ request()->is('enquiries','enquiries/*') ? 'active' : '' }}">
                        <a href="{{ url('/enquiries') }}" class="collapsed"><i class="fas fa-file-alt"></i><p>Enquiries</p></a>
                    </li>
                @endif

                <!-- Settings Menu -->
                @if($role == 'superadmin' || $role == 'user')
                    <li class="nav-item {{ request()->is('contactuses','contactuses/*','logos','logos/*','experts','experts/*','common','common/*','seometas','seometas/*','socials','socials/*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#contctus">
                            <i class="fa fa-cogs"></i>
                            <p>Settings</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->is('contactuses','contactuses/*','logos','logos/*','experts','experts/*','common','common/*','seometas','seometas/*','socials','socials/*') ? 'show' : '' }}" id="contctus">
                            <ul class="nav nav-collapse">
                                @if($role == 'superadmin')
                                    <li><a href="{{ url('/contactuses') }}"><span class="sub-item">Contact Us</span></a></li>
                                    <li><a href="{{ url('/logos') }}"><span class="sub-item">Logo</span></a></li>
                                    <li><a href="{{ url('/experts') }}"><span class="sub-item">Expert</span></a></li>
                                    <li><a href="{{ url('/common') }}"><span class="sub-item">Common</span></a></li>
                                    <li><a href="{{ url('/seometas') }}"><span class="sub-item">SEO</span></a></li>
                                    <li><a href="{{ url('/socials') }}"><span class="sub-item">Socials</span></a></li>
                                    <li><a href="{{ url('/visitor') }}"><span class="sub-item">Visitor</span></a></li>
                                @elseif($role == 'user')
                                    <li><a href="{{ url('/seometas') }}"><span class="sub-item">SEO</span></a></li>
                                    <li><a href="{{ url('/visitor') }}"><span class="sub-item">Visitor</span></a></li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif

            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->

