<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
@if (getCurrentLanguage() == 'ar')
    <html lang="ar" dir="rtl">
@else
    <html lang="en">
@endif

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Home') }}</title>

    <!-- Google Font: Source Sans Pro -->
    @include('workspace.layouts.link')
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- Navbar -->
        @include('workspace.layouts.nav')
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        @include('workspace.layouts.sidebar')

        <!-- Content Wrapper. Contains page content -->
        @yield('content')
        <!-- /.content-wrapper -->
    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->

    <!-- jQuery -->
    @include('workspace.layouts.script')
    <script>
        $('.dropdown-notifications-toggle').on('click', function() {
            $('.dropdown-notifications').toggle();
        });
    </script>
    @include('workspace.layouts.notfiy.public')

    @include('workspace.layouts.notfiy.invention')
    @include('workspace.layouts.notfiy.program')
    @include('workspace.layouts.notfiy.program-updated')
    @include('workspace.layouts.notfiy.program-members')
    @include('workspace.layouts.notfiy.program-members-deleted')
    @include('workspace.layouts.notfiy.episode')
    @include('workspace.layouts.notfiy.episode-updated')
    @include('workspace.layouts.notfiy.task-notify')
    @include('workspace.layouts.notfiy.read-at')
    @include('workspace.layouts.notfiy.update-task')
</body>

</html>
