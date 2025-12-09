<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-compact layout-menu-fixed" dir="ltr"
    data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>{{ trans('panel.site_title') }}</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/avatars/site-logo.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}">

    <!-- Select 2 -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2-bootstrap-5-theme.min.css') }}">

    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatable/dataTable.css') }}">

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles')
    <!-- Page CSS -->
    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>

    {{-- Filepond --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/filepond/filepond.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/filepond/filepond-plugin-image-preview.css') }}" />

    {{-- Sweet-alert2 --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweet-alert2/sweetalert2.min.css') }}">

    <style>
        .card-title {
            color: #fff !important;
            background-color: #384551 !important;
            padding: 0.5rem 1rem;
        }
    </style>
</head>

<body>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('partials.menu')
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                <nav class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm text-white"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- Place this tag where you want the button to render. -->
                            <li class="nav-item lh-1 me-3 text-white">
                                <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                            </li>

                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('assets/img/avatars/profile.png') }}" alt
                                            class="w-100 rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    @if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php')))
                                        <li>
                                            <a class="dropdown-item" href="{{ route('profile.password.edit') }}">
                                                <i class="bx bx-user me-2"></i>
                                                <span class="align-middle">My Profile</span>
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#"
                                            onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                                            <i class="bx bx-power-off me-2"></i>
                                            Logout
                                        </a>
                                        <form id="logoutform" action="{{ route('logout') }}" method="POST"
                                            style="display: none;">
                                            {{ csrf_field() }}
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                    </div>
                </nav>

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <div class="container-fluid flex-grow-1 container-p-y">
                        <!-- Content -->
                        <section class="content">
                            {{-- @if (session('message'))
                                <div class="row mb-2">
                                    <div class="col-lg-12">
                                        <div class="alert alert-success" role="alert">{{ session('message') }}</div>
                                    </div>
                                </div>
                            @endif --}}
                            {{-- @if ($errors->count() > 0)
                                <div class="alert alert-danger">
                                    <ul class="list-unstyled">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger">
                                    <ul class="list-unstyled">
                                        {{ session('error') }}
                                    </ul>
                                </div>
                            @endif  --}}
                            @yield('content')
                        </section>
                        <!-- / Content -->
                    </div>

                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    {{-- <script src="{{ asset('assets/vendor/js/bootstrap.bundle.min.js') }}"></script> --}}
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

    <!-- DataTables -->
    <script src="{{ asset('assets/vendor/libs/datatable/dataTable.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatable/dataTable.bootstrap.js') }}"></script>

    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>

    {{-- Filepond --}}
    <script src="{{ asset('assets/vendor/libs/filepond/filepond.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/filepond/filepond-plugin-file-validate-type.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/filepond/filepond-plugin-file-validate-size.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/filepond/filepond-plugin-image-preview.js') }}"></script>

    {{-- Sweet-alert2 --}}
    <script src="{{ asset('assets/vendor/libs/sweet-alert2/sweetalert2.all.min.js') }}"></script>

    @yield('scripts')
    {{-- Allert Message --}}
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-right',
            iconColor: 'white',
            customClass: {
                popup: 'colored-toast',
            },
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>
    @if (session('success'))
        <script>
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}",
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}",
            })
        </script>
    @endif
    <script>
        FilePond.registerPlugin(
            FilePondPluginFileValidateType,
            FilePondPluginImagePreview,
            FilePondPluginFileValidateSize
        );

        $('.select-all').click(function() {
            let $select2 = $(this).parent().siblings('.select2')
            $select2.find('option').prop('selected', 'selected')
            $select2.trigger('change')
        })
        $('.deselect-all').click(function() {
            let $select2 = $(this).parent().siblings('.select2')
            $select2.find('option').prop('selected', '')
            $select2.trigger('change')
        })

        $('.select2').select2({
            theme: 'bootstrap-5',
        });
        $('.select2.read-only').select2({
            theme: 'bootstrap-5',
        }).on('select2:opening', function(e) {
            e.preventDefault();
        });
        $('.select2-bootstrap').select2({
            theme: 'bootstrap-5',
        });

        $('.delete-form').on('submit', function(e) {
            e.preventDefault(); // Prevent the form from submitting
            const form = this;
            Swal.fire({
                title: "Are you sure you want to delete?",
                showCancelButton: true,
                confirmButtonText: "Ok",
                icon: "info",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        $("#filterBtn").on('click', function(e) {
            e.preventDefault();
            // alert('Filter button clicked');
            $('.filterForm').toggleClass('d-none');
        })
        // new DataTable('.datatable');
    </script>
</body>

</html>
