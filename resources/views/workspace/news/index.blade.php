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
        Dropzone.autoDiscover = false;

        var previewNode = document.querySelector("#template");
        previewNode.id = "";
        var previewTemplate = previewNode.parentNode.innerHTML;
        previewNode.parentNode.removeChild(previewNode);

        var myDropzone = new Dropzone(document.body, {
            url: "{{ routeWorkspace('workspace.news.upload') }}",
            paramName: "news_file",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            thumbnailWidth: 80,
            thumbnailHeight: 80,
            parallelUploads: 20,
            previewTemplate: previewTemplate,
            autoQueue: false,
            previewsContainer: "#previews",
            clickable: ".fileinput-button"
        });

        myDropzone.on("addedfile", function(file) {
            file.previewElement.querySelector(".start").onclick = function() {
                myDropzone.enqueueFile(file);
            };
        });
        // runs for the trash button and for Cancel
        myDropzone.on("removedfile", function(file) {
            const fileName = file.previewElement.querySelector(".file-name").value;
            console.log("removed:", fileName);
            if (!fileName) return;

            fetch("{{ routeWorkspace('workspace.news.destroy-file') }}", {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        news_file: fileName
                    })
                })
                .then(async res => console.log("delete:", res.status, await res.text()));
        });

        // Top buttons
        document.querySelector("#actions .start").onclick = function(e) {
            e.preventDefault();
            myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED));
        };
        document.querySelector("#actions .cancel").onclick = function(e) {
            e.preventDefault();
            myDropzone.files
                .filter(file => file.status !== Dropzone.SUCCESS)
                .forEach(file => myDropzone.removeFile(file));
        };

        // Pass the stored file name to the form
        myDropzone.on("success", function(file, response) {
            // var input = document.createElement("input");
            // input.type = "hidden";
            // input.name = "news_files[]";
            // input.value = response.name;
            // file.previewElement.appendChild(input); // removed together with the row
            file.previewElement.querySelector(".file-name").value = response.name;
        });

        myDropzone.on("error", function(file, response) {
            file.previewElement.querySelector("[data-dz-errormessage]").textContent =
                response.message ?? response;
        });

        myDropzone.on("totaluploadprogress", function(progress) {
            document.querySelector("#total-progress .progress-bar").style.width = progress + "%";
        });
        myDropzone.on("sending", function(file) {
            document.querySelector("#total-progress").style.opacity = "1";
            file.previewElement.querySelector(".start").classList.add("disabled");
        });
        myDropzone.on("queuecomplete", function() {
            document.querySelector("#total-progress").style.opacity = "0";
        });
    </script>
    <script>
        var previewNodeImage = document.querySelector("#image-path-template");
        previewNodeImage.id = "";
        var previewTemplateImage = previewNodeImage.parentNode.innerHTML;
        previewNodeImage.parentNode.removeChild(previewNodeImage);

        var myDropzoneImage = new Dropzone("#image-dropzone", {
            url: "{{ routeWorkspace('workspace.news.upload') }}",
            paramName: "news_file",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            thumbnailWidth: 80,
            thumbnailHeight: 80,
            previewTemplate: previewTemplateImage,
            previewsContainer: "#image-path-preview",
            clickable: ".new-fileinput-button",
            acceptedFiles: ".jpg,.jpeg,.png,.webp",
            autoQueue: true // يرفع أول ما تختار الملف
        });

        myDropzoneImage.on("success", function(file, response) {
            $('.new-fileinput-button').hide();
            file.previewElement.querySelector(".image-path").value =
                response?.data?.name ?? response?.name ?? "";

            // صورة واحدة بس: امسح القديمة بعد نجاح الجديدة
            this.files.filter(f => f !== file).forEach(f => this.removeFile(f));
        });

        myDropzoneImage.on("removedfile", function(file) {
            $('.new-fileinput-button').show();
            const name = file.previewElement.querySelector(".image-path").value;
            if (!name) return;

            fetch("{{ routeWorkspace('workspace.news.destroy-file') }}", {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    news_file: name
                })
            });
        });
    </script>
@endsection
