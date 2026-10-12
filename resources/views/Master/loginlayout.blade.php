<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>
        {{ config('app.name') }} || @yield('title')
    </title>

    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon"
          type="image/x-icon"
          href="{{ asset('Master/img/logo/favicon.ico') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Play:400,700"
          rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/bootstrap.min.css') }}">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/font-awesome.min.css') }}">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/owl.carousel.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/owl.theme.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/owl.transitions.css') }}">

    <!-- Animate CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/animate.css') }}">

    <!-- Normalize CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/normalize.css') }}">

    <!-- Meanmenu CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/meanmenu.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/main.css') }}">

    <!-- MorrisJS CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/morrisjs/morris.css') }}">

    <!-- mCustomScrollbar CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/scrollbar/jquery.mCustomScrollbar.min.css') }}">

    <!-- MetisMenu CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/metisMenu/metisMenu.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/metisMenu/metisMenu-vertical.css') }}">

    <!-- Calendar CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/calendar/fullcalendar.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/calendar/fullcalendar.print.min.css') }}">

    <!-- X-Editor CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/editor/select2.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/editor/datetimepicker.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/editor/bootstrap-editable.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/editor/x-editor-style.css') }}">

    <!-- Forms CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/form/all-type-forms.css') }}">

    <!-- Data Table CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/data-table/bootstrap-table.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/data-table/bootstrap-editable.css') }}">

    <!-- Modals CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/modals.css') }}">

    <!-- Touchspin CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/touchspin/jquery.bootstrap-touchspin.min.css') }}">

    <!-- Datepicker CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/datapicker/datepicker3.css') }}">

    <!-- Style CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/style.css') }}">

    <!-- Colorpicker CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/colorpicker/colorpicker.css') }}">

    <!-- Select2 CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/select2/select2.min.css') }}">

    <!-- Chosen CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/chosen/bootstrap-chosen.css') }}">

    <!-- IonRangeSlider CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/ionRangeSlider/ion.rangeSlider.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Master/css/ionRangeSlider/ion.rangeSlider.skinFlat.css') }}">

    <!-- Responsive CSS -->
    <link rel="stylesheet"
          href="{{ asset('Master/css/responsive.css') }}">

</head>

<body>

    <div class="color-line"></div>

    @yield('content')


    <!-- Modernizr JS -->
    <script src="{{ asset('Master/js/vendor/modernizr-2.8.3.min.js') }}"></script>

    <!-- jQuery -->
    <script src="{{ asset('Master/js/vendor/jquery-1.11.3.min.js') }}"></script>

    <!-- Bootstrap JS -->
    <script src="{{ asset('Master/js/bootstrap.min.js') }}"></script>

    <!-- WOW JS -->
    <script src="{{ asset('Master/js/wow.min.js') }}"></script>

    <!-- Price Slider JS -->
    <script src="{{ asset('Master/js/jquery-price-slider.js') }}"></script>

    <!-- Meanmenu JS -->
    <script src="{{ asset('Master/js/jquery.meanmenu.js') }}"></script>

    <!-- Owl Carousel JS -->
    <script src="{{ asset('Master/js/owl.carousel.min.js') }}"></script>

    <!-- Sticky JS -->
    <script src="{{ asset('Master/js/jquery.sticky.js') }}"></script>

    <!-- ScrollUp JS -->
    <script src="{{ asset('Master/js/jquery.scrollUp.min.js') }}"></script>

    <!-- mCustomScrollbar JS -->
    <script src="{{ asset('Master/js/scrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script>

    <script src="{{ asset('Master/js/scrollbar/mCustomScrollbar-active.js') }}"></script>

    <!-- MetisMenu JS -->
    <script src="{{ asset('Master/js/metisMenu/metisMenu.min.js') }}"></script>

    <script src="{{ asset('Master/js/metisMenu/metisMenu-active.js') }}"></script>

    <!-- Tab JS -->
    <script src="{{ asset('Master/js/tab.js') }}"></script>

    <!-- iCheck JS -->
    <script src="{{ asset('Master/js/icheck/icheck.min.js') }}"></script>

    <script src="{{ asset('Master/js/icheck/icheck-active.js') }}"></script>

    <!-- Plugins JS -->
    <script src="{{ asset('Master/js/plugins.js') }}"></script>

    <!-- MorrisJS -->
    <script src="{{ asset('Master/js/morrisjs/raphael-min.js') }}"></script>

    <script src="{{ asset('Master/js/morrisjs/morris.js') }}"></script>

    <script src="{{ asset('Master/js/morrisjs/morris-active.js') }}"></script>

    <!-- Sparkline -->
    <script src="{{ asset('Master/js/sparkline/jquery.sparkline.min.js') }}"></script>

    <script src="{{ asset('Master/js/sparkline/jquery.charts-sparkline.js') }}"></script>

    <!-- Data Table JS -->
    <script src="{{ asset('Master/js/data-table/bootstrap-table.js') }}"></script>

    <script src="{{ asset('Master/js/data-table/tableExport.js') }}"></script>

    <script src="{{ asset('Master/js/data-table/data-table-active.js') }}"></script>

    <script src="{{ asset('Master/js/data-table/bootstrap-table-editable.js') }}"></script>

    <script src="{{ asset('Master/js/data-table/bootstrap-editable.js') }}"></script>

    <script src="{{ asset('Master/js/data-table/bootstrap-table-resizable.js') }}"></script>

    <script src="{{ asset('Master/js/data-table/colResizable-1.5.source.js') }}"></script>

    <script src="{{ asset('Master/js/data-table/bootstrap-table-export.js') }}"></script>

    <!-- Editable JS -->
    <script src="{{ asset('Master/js/editable/jquery.mockjax.js') }}"></script>

    <script src="{{ asset('Master/js/editable/mock-active.js') }}"></script>

    <script src="{{ asset('Master/js/editable/select2.js') }}"></script>

    <script src="{{ asset('Master/js/editable/moment.min.js') }}"></script>

    <script src="{{ asset('Master/js/editable/bootstrap-datetimepicker.js') }}"></script>

    <script src="{{ asset('Master/js/editable/bootstrap-editable.js') }}"></script>

    <script src="{{ asset('Master/js/editable/xediable-active.js') }}"></script>

    <!-- Chart JS -->
    <script src="{{ asset('Master/js/chart/jquery.peity.min.js') }}"></script>

    <script src="{{ asset('Master/js/peity/peity-active.js') }}"></script>

    <!-- Calendar JS -->
    <script src="{{ asset('Master/js/calendar/moment.min.js') }}"></script>

    <script src="{{ asset('Master/js/calendar/fullcalendar.min.js') }}"></script>

    <script src="{{ asset('Master/js/calendar/fullcalendar-active.js') }}"></script>

    <!-- Touchspin JS -->
    <script src="{{ asset('Master/js/touchspin/jquery.bootstrap-touchspin.min.js') }}"></script>

    <script src="{{ asset('Master/js/touchspin/touchspin-active.js') }}"></script>

    <!-- Colorpicker JS -->
    <script src="{{ asset('Master/js/colorpicker/jquery.spectrum.min.js') }}"></script>

    <script src="{{ asset('Master/js/colorpicker/color-picker-active.js') }}"></script>

    <!-- Datepicker JS -->
    <script src="{{ asset('Master/js/datapicker/bootstrap-datepicker.js') }}"></script>

    <script src="{{ asset('Master/js/datapicker/datepicker-active.js') }}"></script>

    <!-- Input Mask JS -->
    <script src="{{ asset('Master/js/input-mask/jasny-bootstrap.min.js') }}"></script>

    <!-- Chosen JS -->
    <script src="{{ asset('Master/js/chosen/chosen.jquery.js') }}"></script>

    <script src="{{ asset('Master/js/chosen/chosen-active.js') }}"></script>

    <!-- Select2 JS -->
    <script src="{{ asset('Master/js/select2/select2.full.min.js') }}"></script>

    <script src="{{ asset('Master/js/select2/select2-active.js') }}"></script>

    <!-- IonRangeSlider JS -->
    <script src="{{ asset('Master/js/ionRangeSlider/ion.rangeSlider.min.js') }}"></script>

    <script src="{{ asset('Master/js/ionRangeSlider/ion.rangeSlider.active.js') }}"></script>

    <!-- Range Slider JS -->
    <script src="{{ asset('Master/js/rangle-slider/jquery-ui-1.10.4.custom.min.js') }}"></script>

    <script src="{{ asset('Master/js/rangle-slider/jquery-ui-touch-punch.min.js') }}"></script>

    <script src="{{ asset('Master/js/rangle-slider/rangle-active.js') }}"></script>

    <!-- Knob JS -->
    <script src="{{ asset('Master/js/knob/jquery.knob.js') }}"></script>

    <script src="{{ asset('Master/js/knob/knob-active.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('Master/js/main.js') }}"></script>

</body>

</html>