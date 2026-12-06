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
            let i = 1;
            // Add new source
            $('.add-source').on('click', function() {
                let newRow = `
            <div class="source-item">

                <div class="d-flex justify-content-end mb-2">
                    <button type="button" class="btn btn-danger delete-source">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>

                <table class="table source-table">
                    <tbody>
                        <tr>
                            <th scope="row">
                                {{ __('Source') }}
                                <span class="text-danger">*</span>
                            </th>
                            <td>
                                <div class="form-group">
                                    <input type="text"
                                        name="sources[${i}][title]"
                                        class="details-input"
                                        placeholder="{{ __('Enter News Source') }}">
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">{{ __('Description') }}</th>
                            <td>
                                <div class="form-group">
                                    <textarea
                                        name="sources[${i}][description]"
                                        placeholder="{{ __('Enter Description Source') }}"
                                        class="form-control"></textarea>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">{{ __('Url') }}</th>
                            <td>
                                <div class="form-group">
                                    <input type="url"
                                        name="sources[${i}][url]"
                                        class="details-input">
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
        `;
                $('#sources-container').append(newRow);

                i++;
            });
            // Delete source (Delegated Event)
            $('#sources-container').on('click', '.delete-source', function() {
                $(this).closest('.source-item').remove();
            });
        });
    </script>
    <script>
        // DropzoneJS Demo Code Start
        Dropzone.autoDiscover = false

        // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
        var previewNode = document.querySelector("#template");
        previewNode.id = "";
        var previewTemplate = previewNode.parentNode.innerHTML;
        previewNode.parentNode.removeChild(previewNode);
        var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
            url: "/target-url", // Set the url
            thumbnailWidth: 80,
            thumbnailHeight: 80,
            parallelUploads: 20,
            previewTemplate: previewTemplate,
            autoQueue: false, // Make sure the files aren't queued until manually added
            previewsContainer: "#previews", // Define the container to display the previews
            clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
        });
        myDropzone.on("addedfile", function(file) {
            // Hookup the start button
            file.previewElement.querySelector(".start").onclick = function() {
                myDropzone.enqueueFile(file)
            }
        });
        // Update the total progress bar
        myDropzone.on("totaluploadprogress", function(progress) {
            document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
        });
        myDropzone.on("sending", function(file) {
            // Show the total progress bar when upload starts
            document.querySelector("#total-progress").style.opacity = "1"
            // And disable the start button
            file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
        });
        // Hide the total progress bar when nothing's uploading anymore
        myDropzone.on("queuecomplete", function(progress) {
            document.querySelector("#total-progress").style.opacity = "0"
        });
    </script>
@endsection
