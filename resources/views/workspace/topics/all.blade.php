@section('styles')
    <link rel="stylesheet" href="{{ asset('public/dashboard/dist/css/episode.css') }}">
    <link rel="stylesheet" href="{{ asset('public/dashboard/dist/css/task.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/program.css') }}">
    <link rel="stylesheet" href="{{ asset('public/dashboard/dist/css/news.css') }}">
@endsection
@section('content')
    <div class="content-wrapper">
        <div class="content-header matla-programs-header">
            <div class="container-fluid">
                <div class="matla-programs-heading">
                    <div>
                        <h1 class="m-0"><i class="fas fa-pencil-alt"></i> {{ __('Topics') }}</h1>
                        <p>{{ __('Manage topics and updates.') }}</p>
                    </div>
                </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    @if (auth()->guard('member')->user()->hasPermission('add-topics'))
                                        <button type="button" class="btn btn-matla" data-toggle="modal"
                                            data-target="#add-topic">
                                            <i class="fas fa-newspaper"></i>
                                            {{ __('Add Topic') }}
                                        </button>
                                    @endif
                                </h3>
                                <br>
                                <div class="card-body">
                                    <section class="content">
                                        <div id="topic-list">
                                        </div>
                                        <!-- /.error-page -->
                                    </section>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('workspace.topics.add')
            @include('workspace.topics.details')
        </section>
    </div> <!-- End content-wrapper -->
@endsection
