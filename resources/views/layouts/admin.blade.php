<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" ng-app="LaravelCRUD">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="shortcut icon" href="{{asset('common/icon.ico')}}" />
  <title>Kadsons @yield('title')</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('admin_theme/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bbootstrap 4 -->
  <link rel="stylesheet" href="{{asset('admin_theme/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
  <!-- iCheck -->
  <link rel="stylesheet" href="{{asset('admin_theme/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <!-- JQVMap -->
  <link rel="stylesheet" href="{{asset('admin_theme/plugins/jqvmap/jqvmap.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('admin_theme/dist/css/adminlte.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('admin_theme/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{asset('admin_theme/plugins/daterangepicker/daterangepicker.css')}}">
  <!-- summernote -->
  <link rel="stylesheet" href="{{asset('admin_theme/plugins/summernote/summernote-bs4.css')}}">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <!-- jQuery -->
  <script src="{{asset('admin_theme/plugins/jquery/jquery.min.js')}}"></script>

  <link rel="stylesheet" href="{{asset('admin_theme/dist/css/datatables.min.css')}}">

  <link rel="stylesheet" href="{{asset('admin_theme/plugins/toastr/toastr.min.css')}}">

  <link rel="stylesheet" href="{{asset('admin_theme/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css')}}">

  <link rel="stylesheet" href="{{asset('admin_theme/dist/css/style.css')}}">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
  <script src="{{asset('frontend_theme/js/jquery.barrating.min.js')}}"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/jquery-bar-rating/1.2.1/themes/fontawesome-stars.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/jquery-bar-rating/1.2.1/themes/bars-reversed.min.css" rel="stylesheet" />

  <style>
    /* Make tables scrollable on mobile devices */
    @media (max-width: 768px) {
      /* Make all table containers scrollable */
      .card-body,
      .container,
      .container-fluid,
      section.content .container-fluid,
      section.content .container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Ensure tables maintain minimum width and don't break layout */
      .card-body table,
      .container table,
      .container-fluid table,
      section.content table,
      #small-table,
      #dataTable {
        min-width: 600px;
        width: 100%;
        display: table;
      }
      
      /* Ensure DataTables wrapper is scrollable */
      .dataTables_wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        display: block;
      }
      
      .dataTables_wrapper .dataTables_scroll {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Prevent table from breaking out of container */
      table.table,
      table.table-bordered {
        table-layout: auto;
      }
    }
  </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-dark navbar-danger">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
      </ul>
      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
        <!-- Messages Dropdown Menu -->

        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-user"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-item dropdown-header">{{ Auth::user()->name }}</span>
            <div class="dropdown-divider"></div>
            <?php if (Auth::user()->id == 1) { ?>
              <a href="{{ route('users.edit',1) }}" class="dropdown-item" style="text-align: center;">
                <i class="fas fa-key mr-2"></i> Change Password
              </a>
            <?php } ?>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item dropdown-footer" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
              <i class="fa fa-power-off"></i> {{ __('Sign Out') }}
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </div>
        </li>
        <!-- <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li> -->
      </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar elevation-4 sidebar-light-indigo">
      <!-- Brand Logo -->
      <a href="{{ url('/web-admin') }}" class="brand-link" style="text-align: center;">
        <img src="{{asset('common/logo.jpeg')}}" alt="AdminLTE Logo" class="img-responsive" style="width: 35%;">
        <!-- <span class="brand-text font-weight-light">AL AREEN</span> -->
      </a>

      <!-- Sidebar -->
      <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="image">
            <img src="{{asset('common/logo.jpeg')}}" class="img-circle elevation-2" alt="User Image">
          </div>
          <div class="info">
            <a href="{{ url('/web-admin') }}" class="d-block">{{ Auth::user()->name }}</a>
          </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

            <li class="nav-item">
              <a href="{{ url('/web-admin') }}" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  Dashboard
                </p>
              </a>
            </li>

            {{--
            @can('seo')
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-flag"></i>
                <p>
                  SEO & Marketing
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                @can('meta-tags-list')
                <li class="nav-item">
                  <a href="{{route('meta-tags.index')}}" class="nav-link">
                    <i class="fas fa-tag"></i>
                    <p>Meta Tags</p>
                  </a>
                </li>
                @endcan
                @can('enquiry')
                <li class="nav-item">
                  <a href="{{route('enquiry.index')}}" class="nav-link">
                    <i class="fas fa-envelope"></i>
                    <p>Enquiry</p>
                  </a>
                </li>
                @endcan
              </ul>
            </li>
            @endcan
            --}}

            @can('enquiry')
            <li class="nav-item">
              <a href="{{route('enquiry.index')}}" class="nav-link">
                <i class="nav-icon fas fa-envelope"></i>
                <p>Enquiries</p>
              </a>
            </li>
            @endcan

            @can('blogs-management')
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-blog"></i>
                <p>
                  Blogs Management
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                @can('blog-category-list')
                <li class="nav-item">
                  <a href="{{route('blog_cat.index')}}" class="nav-link">
                    <i class="fas fa-layer-group"></i>
                    <p>Blog Category</p>
                  </a>
                </li>
                @endcan
                @can('blogs-list')
                <li class="nav-item">
                  <a href="{{route('blogs.index')}}" class="nav-link">
                    <i class="fas fa-blog"></i>
                    <p>Blog</p>
                  </a>
                </li>
                @endcan
              </ul>
            </li>
            @endcan

            @can('cms')
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-bars"></i>
                <p>
                  CMS
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                @can('banners-list')
                <li class="nav-item">
                  <a href="{{route('banners.index')}}" class="nav-link">
                    <i class="fas fa-images"></i>
                    <p>Main Banners</p>
                  </a>
                </li>
                @endcan


                <!-- <li class="nav-item">
                  <a href="{{route('sticky-images.index')}}" class="nav-link">
                    <i class="fas fa-images"></i>
                    <p>Recently Rented Products</p>
                  </a>
                </li> -->


                @can('general')
                <li class="nav-item">
                  <a href="{{route('general.index')}}" class="nav-link">
                    <i class="fas fa-laptop-house"></i>
                    <p> Generals</p>
                  </a>
                </li>
                @endcan
                @can('brands-list')
                <li class="nav-item">
                  <a href="{{route('brands.index')}}" class="nav-link">
                    <i class="fas fa-tags"></i>
                    <p>Brands</p>
                  </a>
                </li>
                @endcan
                @can('contact-social-media')
                <li class="nav-item">
                  <a href="{{route('contact-details.index')}}" class="nav-link">
                    <i class="fas fa-address-book"></i>
                    <p> Contact & Social Media</p>
                  </a>
                </li>
                @endcan


                @can('testimonials-list')
                <li class="nav-item">
                  <a href="{{route('testimonials.index')}}" class="nav-link">
                    <i class="fas fa-book-open"></i>
                    <p>Testimonials</p>
                  </a>
                </li>
                @endcan




              </ul>
            </li>
            @endcan

            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-dolly"></i>
                <p>
                  Products Management

                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{route('categories.index')}}" class="nav-link">
                    <i class="fas fa-layer-group"></i>
                    <p>Main Categories</p>
                  </a>
                </li>
                {{--
                <li class="nav-item">
                  <a href="{{route('sub-categories.index')}}" class="nav-link">
                    <i class="fas fa-sitemap"></i>
                    <p>Sub Categories</p>
                  </a>
                </li>
                --}}


                <li class="nav-item">
                  <a href="{{route('product-items.index')}}" class="nav-link">
                    <i class="fas fa-dolly-flatbed"></i>
                    <p>Products</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{route('service-pages.index')}}" class="nav-link">
                    <i class="fas fa-concierge-bell"></i>
                    <p>Services</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{route('catalogues.index')}}" class="nav-link">
                    <i class="fas fa-file-pdf"></i>
                    <p>Catalogues</p>
                  </a>
                </li>

                {{--
                <li class="nav-item">
                  <a href="{{route('featured-products.index')}}" class="nav-link">
                    <i class="fas fa-dolly-flatbed"></i>
                    <p> Products Categorization</p>
                  </a>
                </li>
                --}}


              </ul>
            </li>






            @can('masters')
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-lock"></i>
                <p>
                  Masters
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                @can('user-list')
                <li class="nav-item">
                  <a href="{{route('users.index')}}" class="nav-link">
                    <i class="far fa fa-users nav-icon"></i>
                    <p>Users Management</p>
                  </a>
                </li>
                @endcan
                @can('role-list')
                <li class="nav-item">
                  <a href="{{route('roles.index')}}" class="nav-link">
                    <i class="far fa fa-users nav-icon"></i>
                    <p>Roles Management</p>
                  </a>
                </li>
                @endcan
              </ul>
            </li>
            @endcan

            <li class="nav-item">
              <a href="{{ asset('CMS_Training_Document_Kadsons.pdf') }}" class="nav-link" target="_blank" rel="noopener noreferrer">
                <i class="nav-icon fas fa-book"></i>
                <p>
                   Training Documentation
                </p>
              </a>
            </li>







            <!-- <li class="nav-header">MISCELLANEOUS</li>
          <li class="nav-item">
            <a href="https://adminlte.io/docs/3.0" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>Documentation</p>
            </a>
          </li> -->

          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
    </aside>

    @yield('content')

    <!-- /.content-wrapper -->
    <footer class="main-footer">
      <strong>Copyright &copy; <?= date('Y') ?> </strong>
      All rights reserved.
      <div class="float-right d-none d-sm-inline-block">
        Developed By <b>Pure Magic IT Services</b>
      </div>
    </footer>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
  </div>
  <!-- ./wrapper -->


  <!-- jQuery UI 1.11.4 -->
  <script src="{{asset('admin_theme/plugins/jquery-ui/jquery-ui.min.js')}}"></script>
  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>
  <!-- Bootstrap 4 -->
  <script src="{{asset('admin_theme/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <!-- ChartJS -->
  <script src="{{asset('admin_theme/plugins/chart.js/Chart.min.js')}}"></script>
  <!-- Sparkline -->
  <script src="{{asset('admin_theme/plugins/sparklines/sparkline.js')}}"></script>

  <!-- jQuery Knob Chart -->
  <script src="{{asset('admin_theme/plugins/jquery-knob/jquery.knob.min.js')}}"></script>
  <!-- daterangepicker -->
  <script src="{{asset('admin_theme/plugins/moment/moment.min.js')}}"></script>
  <script src="{{asset('admin_theme/plugins/daterangepicker/daterangepicker.js')}}"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="{{asset('admin_theme/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
  <!-- Summernote -->
  <script src="{{asset('admin_theme/plugins/summernote/summernote-bs4.min.js')}}"></script>
  <!-- overlayScrollbars -->
  <script src="{{asset('admin_theme/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
  <!-- AdminLTE App -->
  <script src="{{asset('admin_theme/dist/js/adminlte.js')}}"></script>
  <!-- AdminLTE dashboard demo (This is only for demo purposes) -->

  <!-- AdminLTE for demo purposes -->
  <script src="{{asset('admin_theme/dist/js/demo.js')}}"></script>
  <script src="{{asset('admin_theme/dist/js/master_nav.js')}}"></script>
  <script src="{{asset('admin_theme/dist/js/datatables.min.js')}}"></script>
  <script src="{{asset('admin_theme/ckeditor/ckeditor.js')}}"></script>
  <script src="{{asset('admin_theme/plugins/toastr/toastr.min.js')}}"></script>
  <script src="{{asset('admin_theme/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
  <script src="{{asset('admin_theme/plugins/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

  <script type="text/javascript">
    var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });

    function status_alert(icon, title) {
      Toast.fire({
        icon: icon,
        title: title
      })
    }
  </script>


</body>

</html>