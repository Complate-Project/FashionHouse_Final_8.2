<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ config('app.name') }} || @yield('title')</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('') }}Master/img/logo/favicon.ico">
    <!-- Google Fonts  -->
    <link href="https://fonts.googleapis.com/css?family=Play:400,700" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/bootstrap.min.css">
    {{-- <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css"> --}}
    <!-- Bootstrap CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/font-awesome.min.css">
    <!-- owl.carousel CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/owl.carousel.css">
    <link rel="stylesheet" href="{{ asset('') }}Master/css/owl.theme.css">
    <link rel="stylesheet" href="{{ asset('') }}Master/css/owl.transitions.css">
    <!-- animate CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/animate.css">
    <!-- normalize CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/normalize.css">
    <!-- meanmenu icon CSS -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/meanmenu.min.css">
    <!-- main CSS -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/main.css">
    <!-- morrisjs CSS -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/morrisjs/morris.css">
    <!-- mCustomScrollbar CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/scrollbar/jquery.mCustomScrollbar.min.css">
    <!-- metisMenu CSS -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/metisMenu/metisMenu.min.css">
    <link rel="stylesheet" href="{{ asset('') }}Master/css/metisMenu/metisMenu-vertical.css">
    <!-- calendar CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/calendar/fullcalendar.min.css">
    <link rel="stylesheet" href="{{ asset('') }}Master/css/calendar/fullcalendar.print.min.css">
    <!-- x-editor CSS -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/editor/select2.css">
    <link rel="stylesheet" href="{{ asset('') }}Master/css/editor/datetimepicker.css">
    <link rel="stylesheet" href="{{ asset('') }}Master/css/editor/bootstrap-editable.css">
    <link rel="stylesheet" href="{{ asset('') }}Master/css/editor/x-editor-style.css">
    <!-- normalize CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/data-table/bootstrap-table.css">
    <link rel="stylesheet" href="{{ asset('') }}Master/css/data-table/bootstrap-editable.css">
    <!-- modals CSS   -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/modals.css">
    <!-- style CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/style.css">
    <!-- responsive CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/responsive.css">
    <!-- summernote CSS -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/summernote/summernote.css">
    <!-- touchspin CSS  -->
    <link rel="stylesheet" href="{{ asset('') }}Master/css/touchspin/jquery.bootstrap-touchspin.min.css">
    <!-- Select Picker Style CDN -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.2/css/bootstrap-select.min.css">
</head>
<style>
    .form-rounded {
        border-radius: 1rem;
    }


    .list-group-item:hover {
        cursor: pointer;
        background-color: #24a0ed;
        color: #FFFFFF;
    }
</style>

<body>

    {{-- SideBar Start --}}
    @include('Master.sidebar')
    {{-- SideBar End --}}
    {{--  Start Welcome area --}}
    <div class="all-content-wrapper">
        {{-- Nav Header Start --}}
        @include('Master.header')
        {{-- Nav Header End --}}
        {{--  Mobile Menu start  --}}
        {{--  @include('Master.mobilemenu')  --}}
        {{--  Mobile Menu end   --}}
    </div>
    {{-- Body Start --}}
    @yield('content')
    {{-- Body End --}}
    {{-- Footer Start --}}
    @include('Master.footer')
    {{-- Footer End --}}
    </div>

    <!-- Select Picker JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.9/dist/js/bootstrap-select.min.js"></script>
    <!-- modernizr JS  -->
    <script src="{{ asset('') }}Master/js/vendor/modernizr-2.8.3.min.js"></script>
    <!-- jquery -->
    <script src="{{ asset('') }}Master/js/vendor/jquery-1.11.3.min.js"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script> --}}
    <!-- bootstrap JS  -->
    <script src="{{ asset('') }}Master/js/bootstrap.min.js"></script>
    <!-- wow JS -->
    <script src="{{ asset('') }}Master/js/wow.min.js"></script>
    <!-- price-slider JS -->
    <script src="{{ asset('') }}Master/js/jquery-price-slider.js"></script>
    <!-- meanmenu JS -->
    <script src="{{ asset('') }}Master/js/jquery.meanmenu.js"></script>
    <!-- owl.carousel JS  -->
    <script src="{{ asset('') }}Master/js/owl.carousel.min.js"></script>
    <!-- sticky JS -->
    <script src="{{ asset('') }}Master/js/jquery.sticky.js"></script>
    <!-- scrollUp JS -->
    <script src="{{ asset('') }}Master/js/jquery.scrollUp.min.js"></script>
    <!-- mCustomScrollbar JS -->
    <script src="{{ asset('') }}Master/js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="{{ asset('') }}Master/js/scrollbar/mCustomScrollbar-active.js"></script>
    <!-- metisMenu JS  -->
    <script src="{{ asset('') }}Master/js/metisMenu/metisMenu.min.js"></script>
    <script src="{{ asset('') }}Master/js/metisMenu/metisMenu-active.js"></script>
    <!-- morrisjs JS  -->
    <script src="{{ asset('') }}Master/js/morrisjs/raphael-min.js"></script>
    <script src="{{ asset('') }}Master/js/morrisjs/morris.js"></script>
    <script src="{{ asset('') }}Master/js/morrisjs/morris-active.js"></script>
    <!-- morrisjs JS  -->
    <script src="{{ asset('') }}Master/js/sparkline/jquery.sparkline.min.js"></script>
    <script src="{{ asset('') }}Master/js/sparkline/jquery.charts-sparkline.js"></script>
    <!-- data table JS  -->
    <script src="{{ asset('') }}Master/js/data-table/bootstrap-table.js"></script>
    <script src="{{ asset('') }}Master/js/data-table/tableExport.js"></script>
    <script src="{{ asset('') }}Master/js/data-table/data-table-active.js"></script>
    <script src="{{ asset('') }}Master/js/data-table/bootstrap-table-editable.js"></script>
    <script src="{{ asset('') }}Master/js/data-table/bootstrap-editable.js"></script>
    <script src="{{ asset('') }}Master/js/data-table/bootstrap-table-resizable.js"></script>
    <script src="{{ asset('') }}Master/js/data-table/colResizable-1.5.source.js"></script>
    <script src="{{ asset('') }}Master/js/data-table/bootstrap-table-export.js"></script>
    <!--  editable JS -->
    <script src="{{ asset('') }}Master/js/editable/jquery.mockjax.js"></script>
    <script src="{{ asset('') }}Master/js/editable/mock-active.js"></script>
    <script src="{{ asset('') }}Master/js/editable/select2.js"></script>
    <script src="{{ asset('') }}Master/js/editable/moment.min.js"></script>
    <script src="{{ asset('') }}Master/js/editable/bootstrap-datetimepicker.js"></script>
    <script src="{{ asset('') }}Master/js/editable/bootstrap-editable.js"></script>
    <script src="{{ asset('') }}Master/js/editable/xediable-active.js"></script>
    <!-- Chart JS  -->
    <script src="{{ asset('') }}Master/js/chart/jquery.peity.min.js"></script>
    <script src="{{ asset('') }}Master/js/peity/peity-active.js"></script>
    <!-- calendar JS  -->
    <script src="{{ asset('') }}Master/js/calendar/moment.min.js"></script>
    <script src="{{ asset('') }}Master/js/calendar/fullcalendar.min.js"></script>
    <script src="{{ asset('') }}Master/js/calendar/fullcalendar-active.js"></script>
    <!-- plugins JS  -->
    <script src="{{ asset('') }}Master/js/plugins.js"></script>
    <!-- main JS  -->
    <script src="{{ asset('') }}Master/js/main.js"></script>
    <!-- touchspin JS -->
    <script src="{{ asset('') }}Master/js/touchspin/jquery.bootstrap-touchspin.min.js"></script>
    <script src="{{ asset('') }}Master/js/touchspin/touchspin-active.js"></script>
    <!-- summernote JS  -->
    <script src="{{ asset('') }}Master/js/summernote/summernote.min.js"></script>
    <script src="{{ asset('') }}Master/js/summernote/summernote-active.js"></script>
</body>

</html>
