@extends('workspace.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('public/dashboard/dist/css/episode.css') }}">
    <link rel="stylesheet" href="{{ asset('public/dashboard/dist/css/matla-calendar.css') }}">
@endsection
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>
                            <i class="fas fa-tasks"></i>
                            {{ __('My Tasks') }}
                        </h1>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <main class="matla-program-details">
            <section class="matla-program-content">
                <div class="matla-tabs-header">
                    <ul class="nav nav-pills matla-program-tabs" role="tablist">
                        <li class="nav-item"><a
                                class="nav-link {{ $taskTab == 'calendar' ? 'active' : '' }} select-type-task"
                                href="#calendar" data-task-type="calendar" data-toggle="tab" role="tab"><i
                                    class="fas fa-calendar"></i>{{ __('Calendar') }}</a></li>
                        <li class="nav-item"><a
                                class="nav-link {{ $taskTab == 'task-list' ? 'active' : '' }} select-type-task"
                                href="#task-list" data-task-type="task-list" data-toggle="tab" role="tab"><i
                                    class="fas fa-list"></i>{{ __('Task List') }}</a></li>
                    </ul>
                </div>
                <div class="tab-content matla-program-tab-content">
                    <div class="tab-pane fade show {{ $taskTab == 'calendar' ? 'active' : '' }}" id="calendar"
                        role="tabpanel">
                        <div class="col-md-12">
                            <div class="card card-matla">
                                <div class="card-body p-0">
                                    <!-- THE CALENDAR -->
                                    <div id="task-calendar"></div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                    </div>
                    <div id="task-list-loading" class="spinner-grow text-dark" role="status" style="display: none;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="tab-pane fade show {{ $taskTab == 'task-list' ? 'active' : '' }}" id="task-list"
                        role="tabpanel">

                        <div class="col-md-12">
                            <div class="card card-matla">
                                <div class="card-body p-0">

                                    <div class="matla-kanban">
                                        <section class="content pb-3">
                                            <div class="container-fluid w-100">
                                                <div class="row w-100 mx-0">
                                                    <!-- Pending -->
                                                    @foreach ($taskKanban as $task)
                                                        <div class="col-12 col-md-4 task-column"
                                                            data-task-status="{{ $task['status'] }}">
                                                            <div class="card card-row">
                                                                <div class="card-header"
                                                                    style="background-color: {{ $task['color'] }} !important;
           color: #fff;
           border-bottom: 3px solid {{ $task['color'] }};">

                                                                    <h3 class="card-title font-weight-bold">
                                                                        {!! $task['icon'] ?? '' !!}
                                                                        {{ $task['label'] }}
                                                                    </h3>

                                                                    <span class="badge float-right"
                                                                        style="background: white; color: {{ $task['color'] }}">
                                                                        {{ $task['count'] }}
                                                                    </span>
                                                                </div>
                                                                <div class="card-body task-column-body">

                                                                    @foreach ($task['items'] as $item)
                                                                        <div class="card card-outline mb-3 task-card"
                                                                            data-task-id="{{ $item['id'] }}"
                                                                            style="border-top:2px solid {{ $task['color'] }}">

                                                                            <div class="card-header"
                                                                                style="background-color: {{ $task['color'] }} !important;
                color: #fff;
                border-bottom: 3px solid {{ $task['color'] }};">

                                                                                <h5 class="card-title font-weight-bold">

                                                                                    <i class="fas fa-grip-vertical drag-handle mr-2"
                                                                                        style="cursor: move;"></i>

                                                                                    {{ $item['title'] }}

                                                                                </h5>

                                                                                <div class="card-tools">
                                                                                    {!! $item['content_string'] !!}
                                                                                </div>

                                                                            </div>

                                                                            <div class="card-body">

                                                                                <p>{!! $item['description'] !!}</p>

                                                                                <small class="text-muted">
                                                                                    <i class="far fa-calendar-alt"></i>
                                                                                    {{ $item['due_at_formatted'] }}
                                                                                </small>

                                                                                <br>

                                                                                <small class="text-muted">
                                                                                    <i class="fas fa-tv mr-1"></i>
                                                                                    {{ $item['episode']['title'] . '-' . $item['episode']['program']['name'] ?? '' }}
                                                                                </small>

                                                                            </div>

                                                                            <div class="card-footer"
                                                                                style="background-color: {{ $task['color'] }} !important;
                color: #fff;
                border-bottom: 3px solid {{ $task['color'] }};">

                                                                                <small>
                                                                                    {!! $item['priority_formatted'] !!}
                                                                                </small>

                                                                            </div>

                                                                        </div>
                                                                    @endforeach

                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </section>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>
    </div> <!-- End content-wrapper -->
    @include('workspace.tasksManagment.mytasks.details')
@endsection
@section('script')
    @if ($taskSlug)
        <script>
            $(function() {
                $('#show-task').modal('show');
            });
        </script>
    @endif
    <script>
        $(function() {
            let urlParams = new URLSearchParams(window.location.search);
            var Calendar = FullCalendar.Calendar;
            var taskCalendar = @json($taskCalendar);
            var date = new Date();
            var d = date.getDate();
            var m = date.getMonth();
            var y = date.getFullYear();
            var calendarEl = document.getElementById('task-calendar');
            var container = document.querySelector('.task-column-body');
            var calendar = new Calendar(calendarEl, {
                locale: '{{ app()->getLocale() }}',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay',
                },
                buttonText: {
                    today: '{{ __('Today') }}',
                    month: '{{ __('Month') }}',
                    week: '{{ __('Week') }}',
                    day: '{{ __('The Day') }}',
                },
                themeSystem: 'bootstrap',
                //Random default events
                events: taskCalendar,
                editable: true,
                droppable: true, // this allows things to be dropped onto the calendar !!!
                eventClick: function(info) {

                    let taskSlug = info.event.extendedProps.slug;

                    $('#show-task').modal('show');

                    $('.task-detail-container').html(
                        '<div class="text-center p-3">جاري تحميل البيانات...</div>'
                    );

                    $.ajax({
                        url: "{{ url()->current() }}",
                        type: "GET",
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        data: {
                            task_slug: taskSlug,
                            task_tab: '{{ $taskTab }}'
                        },
                        success: function(response) {
                            console.log(response);
                            $('.task-details-table').html(response.taskRender);

                            let newUrl = new URL(window.location.href);
                            newUrl.searchParams.set('task_slug', taskSlug);

                            history.pushState(null, '', newUrl);
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText);
                        }
                    });
                }
            });
            calendar.render();
            $(document).on('click', '.close-details-task', function(e) {
                let newUrl = new URL(window.location.href);
                newUrl.searchParams.delete('task_slug');
                history.pushState(null, '', newUrl);
            });
            $(document).on('click', '.select-type-task', function(e) {
                let taskType = $(this).data('task-type');
                let newUrl = new URL(window.location.href);
                newUrl.searchParams.set('task_tab', taskType);
                history.pushState(null, '', newUrl);
            });
            $('.task-column-body').sortable({
                connectWith: '.task-column-body',
                items: '> .task-card',
                handle: '.drag-handle',
                placeholder: 'task-card-placeholder',
                forcePlaceholderSize: true,
                tolerance: 'pointer',
                cursor: 'move',
                receive: function(event, ui) {
                    let taskId = ui.item.data('task-id');
                    let status = $(this)
                        .closest('.task-column')
                        .data('task-status');
                    $.ajax({
                        url: '{{ routeWorkspace('workspace.tasks.update-status') }}',
                        type: 'post',
                        data: {
                            task_id: taskId,
                            status: status,
                            _token: "{{ csrf_token() }}"
                        },
                        beforeSend: function() {
                            $('#task-list-loading').show();
                            $('#task-list').hide();
                        },
                        complete: function() {
                            $('#task-list-loading').hide();
                            $('#task-list').show();
                        },
                        success: function(response) {
                            window.location.href = response.url;
                        },
                        error: function() {
                            toastr.error('Unable to update task status');
                        }
                    });
                }
            });
        });
    </script>
    @if (session()->has('success-update-task'))
        <script>
            toastr.success('{{ session('success-update-task') }}');
        </script>
    @endif
@endsection
