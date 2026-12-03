@extends('workspace.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('public/dashboard/dist/css/episode.css') }}">
    <link rel="stylesheet" href="{{ asset('public/dashboard/dist/css/task.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/program.css') }}">
@endsection
@section('content')
    <div class="content-wrapper">
        <div class="content-header matla-programs-header">
            <div class="container-fluid">
                <div class="matla-programs-heading">
                    <div>
                        <h1 class="m-0"><i class="fas fa-newspaper"></i> {{ __('News') }}</h1>
                        <p>{{ __('Manage news articles and updates.') }}</p>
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
                                    @if (auth()->guard('member')->user()->hasPermission('add-news'))
                                        <button type="button" class="btn btn-matla" data-toggle="modal"
                                            data-target="#add-news">
                                            <i class="fas fa-newspaper"></i>
                                            {{ __('Add News') }}
                                        </button>
                                    @endif
                                </h3>
                                <div class="card-body">
                                    <section class="content">
                                        <div class="error-page">

                                            <div class="error-content">
                                                <h3><i class="fas fa-newspaper"></i>
                                                    {{ __('No News Found') }}</h3>
                                                <p>{{ __('Manage news articles and updates.') }}</p>
                                            </div>
                                            <!-- /.error-content -->
                                        </div>
                                        <!-- /.error-page -->
                                    </section>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('workspace.news.add')
        </section>
    </div> <!-- End content-wrapper -->
@endsection
@section('script')
    <script>
        const $form = $('#add-news-form');
        const panels = [''];
        document.addEventListener('DOMContentLoaded', function() {
            window.stepper = new Stepper(document.querySelector('.bs-stepper'));
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#content').summernote();
        });
    </script>
@endsection
