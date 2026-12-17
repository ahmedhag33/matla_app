@section('script')
    @if ($slug)
        <script>
            $('#details-news').modal('show');
        </script>
    @endif
    <script>
        const $form = $('#add-news-form');
        const panels = ['content-and-details-part', 'recourses-part', 'attachments-part'];
        document.addEventListener('DOMContentLoaded', function() {
            window.stepper = new Stepper(document.querySelector('.bs-stepper'));
        });
    </script>
    <script>
        $(document).ready(function() {
            var string_slug = "{{ $string_slug }}";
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
            $('.btn-next-step').on('click', function() {
                var slug = "{{ current_Workspace()->slug }}"
                const step = $(this).data('step');
                console.log(step);
                const $panel = $(this).closest('.content');
                clearErrors();

                $.ajax({
                    url: `/${slug}/workspace/news/validate/${step}`,
                    method: 'POST',
                    data: $panel.find(':input').serialize() +
                        '&_token=' + encodeURIComponent($form.find('input[name="_token"]').val()),
                    headers: {
                        'Accept': 'application/json'
                    },
                    success: () => stepper.next(),
                    error: (xhr) => handleFail(xhr)
                });
            });
            $(document).on('click', '.btn-news-save', function(e) {
                e.preventDefault();
                var formData = new FormData($($form)[0]);
                $.ajax({
                    type: 'post',
                    enctype: "multipart/form-data",
                    url: "{{ routeWorkspace('workspace.news.create-or-update') }}",
                    data: formData,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function() {
                        $('#add-news-loading').show();
                        $form.hide();
                    },
                    error: function(data) {
                        $('#add-news-loading').hide();
                        $form.show();
                        if (data.status === 422) {
                            printError(data.responseJSON.message[0]);
                        } else {
                            toastr.error(
                                data.responseJSON.message ||
                                "{{ __('An error occurred') }}"
                            );
                        }
                    },
                    complete: function() {
                        $('#add-news-loading').hide();
                        $form.show();
                    },
                    success: function(data) {
                        window.location.href = data.url;
                    }
                });

                function printError(errors) {
                    $.each(errors, function(index, value) {
                        $('.' + value.field + '_err').html(value.messages);
                    });
                }
            });
            $(document).on('click', '.details-news', function() {
                let contentSlug = $(this).attr('content_slug');
                $.ajax({
                    url: "{{ url()->current() }}",
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: {
                        [string_slug]: contentSlug
                    },
                    success: function(data) {
                        $('#details-news').modal('show');
                        $('.news-details-container').html(data.contentRender);
                        let newUrl = new URL(window.location.href);
                        newUrl.searchParams.set(string_slug, contentSlug);
                        history.pushState(null, '', newUrl);
                    }
                });
            });
            $(document).on('click', '.close-details-news', function() {
                let newUrl = new URL(window.location.href);
                newUrl.searchParams.delete(string_slug);
                history.pushState(null, '', newUrl);
            });
            $(document).on('click', '.delete-news', function() {
                Swal.fire({
                    title: "<b>{{ __('Do you Are Delete') }}</b>",
                    icon: "warning",
                    iconColor: "#17233C",
                    showCancelButton: true,
                    confirmButtonColor: "#17233C",
                    cancelButtonColor: "#F59E0B",
                    confirmButtonText: "{{ __('Delete') }}",
                    cancelButtonText: "{{ __('Cancel') }}"
                }).then((result) => {
                    if (result.isConfirmed) {
                        var id = $(this).attr('delete_id');
                        $.ajax({
                            type: 'DELETE',
                            url: "{{ routeWorkspace('workspace.news.delete') }}",
                            dataType: 'json',
                            data: {
                                _token: "{{ csrf_token() }}",
                                'id': id,
                            },
                            error: function(xhr) {
                                toastr.error(xhr.responseJSON.message ||
                                    "{{ __('An unexpected error occurred.') }}");
                            },
                            success: function(data) {
                                $('#news-list').jsGrid('loadData');
                            }
                        });
                    }
                });
            });
            $(document).on('click', '.edit-news', function() {
                let newsId = $(this).attr('edit_id');
                $.ajax({
                    url: "{{ routeWorkspace('workspace.news.getbyId') }}",
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: {
                        id: newsId,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $('#add-news').modal('show');
                        $('#add-news-form input[name="id"]').val(data.data.id);
                        $('#add-news-form input[name="title"]').val(data.data.title);
                        $('#add-news-form textarea[name="summary"]').val(data.data.summary);
                        $('#content').summernote('code', data.data.content);
                        if (data.data.image_path) {
                            var $preview = $(previewTemplateImage);
                            $preview.attr('id', 'image-path-template');
                            $preview.find('img[data-dz-thumbnail]').attr({
                                src: data.data.image_path_to_url,
                                width: 100,
                                height: 100
                            }).css('object-fit', 'cover');
                            $preview.find('.image-path').val(data.data.image_path);
                            $('#image-path-preview').append($preview);
                            $('.new-fileinput-button').hide();
                            $('#image-path-preview').show();
                        }
                        let sources = data.data.sources;
                        let editRow = '';
                        if (sources && sources.length > 0) {
                            $('#sources-container').empty();

                            sources.forEach(function(value, key) {
                                let editRow = `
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
                                {{ __('Source') }} <span class="text-danger">*</span>
                            </th>
                            <td>
                                <div class="form-group">
                                    <input type="text" name="sources[${key}][title]"
                                        class="details-input"
                                        placeholder="{{ __('Enter News Source') }}"
                                        value="${value.title ?? ''}">
                                    <span class="error text-danger" data-error-for="sources[${key}][title]"></span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">{{ __('Description') }}</th>
                            <td>
                                <div class="form-group">
                                    <textarea name="sources[${key}][description]"
                                        placeholder="{{ __('Enter Description Source') }}"
                                        class="form-control">${value.description ?? ''}</textarea>
                                    <span class="error text-danger" data-error-for="sources[${key}][description]"></span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">{{ __('Url') }}</th>
                            <td>
                                <div class="form-group">
                                    <input type="url" name="sources[${key}][url]"
                                        class="details-input"
                                        value="${value.url ?? ''}">
                                    <span class="error text-danger" data-error-for="sources[${key}][url]"></span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>`;

                                $('#sources-container').append(editRow);
                            });
                        }
                        if (data.data.image_attachment && data.data.image_attachment.length >
                            0) {

                            let imageAttachment = data.data.image_attachment;
                            let imageAttachmentToUrl = data.data.image_attachment_to_url;

                            $('#previews').empty();

                            imageAttachment.forEach(function(value, key) {

                                let $preview = $(previewTemplate);

                                $preview.find('img[data-dz-thumbnail]').attr({
                                    src: imageAttachmentToUrl[key],
                                    width: 100,
                                    height: 100
                                }).css('object-fit', 'cover');

                                $preview.find('.file-name').val(value);

                                $preview.find('[data-dz-name]').text(value.split('/')
                                    .pop());

                                $preview.find('[data-dz-size]').remove();

                                $('#previews').append($preview);
                            });
                        }
                    }
                });
            });
            $(document).on('click', '.delete-image-path', function() {

                let button = $(this);
                let row = button.closest('.row');
                let fileName = row.find('.image-path').val();

                if (!fileName) {
                    row.remove();
                    return;
                }
                $.ajax({
                    url: "{{ routeWorkspace('workspace.news.destroy-file') }}",
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    data: {
                        news_file: fileName
                    },
                    success: function(response) {
                        row.remove();
                        $('.new-fileinput-button').show();
                    },
                    error: function(xhr) {
                        console.error(xhr.responseJSON);
                        alert('حدث خطأ أثناء حذف المرفق');
                    }
                });

            });
            $(document).on('click', '.delete', function() {
                let button = $(this);
                let row = button.closest('.row');
                let fileName = row.find('.file-name').val();
                if (!fileName) {
                    row.remove();
                    return;
                }
                $.ajax({
                    url: "{{ routeWorkspace('workspace.news.destroy-file') }}",
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    data: {
                        news_file: fileName
                    },
                    success: function(response) {
                        row.remove();
                        $('.new-fileinput-button').show();
                    },
                    error: function(xhr) {
                        console.error(xhr.responseJSON);
                        alert('حدث خطأ أثناء حذف المرفق');
                    }
                });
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
            autoQueue: true,
            previewsContainer: "#previews",
            clickable: ".fileinput-button"
        });
        // myDropzone.on("addedfile", function(file) {
        //     file.previewElement.querySelector(".start").onclick = function() {
        //         myDropzone.enqueueFile(file);
        //     };
        // });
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
                        "news_file": fileName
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

        // myDropzone.on("totaluploadprogress", function(progress) {
        //     document.querySelector("#total-progress .progress-bar").style.width = progress + "%";
        // });
        // myDropzone.on("sending", function(file) {
        //     document.querySelector("#total-progress").style.opacity = "1";
        //     file.previewElement.querySelector(".start").classList.add("disabled");
        // });
        // myDropzone.on("queuecomplete", function() {
        //     document.querySelector("#total-progress").style.opacity = "0";
        // });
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
    <script>
        function clearErrors() {
            $('.alert-fallback').remove();
            $('[data-error]').text('');
        }

        function normalizeErrors(json) {
            const out = {};
            (function walk(node) {
                if (Array.isArray(node)) {
                    node.forEach(walk);
                } else if (node && typeof node === 'object') {
                    if ('field' in node && 'messages' in node) {
                        out[node.field] = [].concat(node.messages);
                    } else {
                        $.each(node, function(key, value) {
                            if (Array.isArray(value) && value.length && value.every(v =>
                                    typeof v === 'string')) {
                                out[key] = value;
                            } else {
                                walk(value);
                            }
                        });
                    }
                }
            })(json);
            return out;
        }

        function showErrors(errors) {
            let firstStep = null;

            $.each(errors, function(field, msgs) {
                const html = [].concat(msgs).join('<br>');
                const $span = $(`[data-error="${field}"]`);

                if ($span.length) {
                    $span.html(html);
                } else {
                    $('.bs-stepper-content .content.active')
                        .prepend(`<div class="alert alert-danger alert-fallback">${html}</div>`);
                }

                const panelId = $(`[name="${field}"]`).closest('.content').attr('id');
                const idx = panels.indexOf(panelId);
                if (idx !== -1 && (firstStep === null || idx < firstStep)) firstStep = idx;
            });

            return firstStep;
        }

        function handleFail(xhr) {
            const errors = normalizeErrors(xhr.responseJSON);

            if ($.isEmptyObject(errors)) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'حصل خطأ، حاول تاني';
                $('.bs-stepper-content .content.active')
                    .prepend(`<div class="alert alert-danger alert-fallback">${msg}</div>`);
                return null;
            }

            return showErrors(errors);
        }
    </script>
    <script>
        window.news = {
            permissions: {
                edit: "{{ auth()->guard('member')->user()->hasPermission('edit-news') }}",

                delete: "{{ auth()->guard('member')->user()->hasPermission('delete-news') }}"
            },
            gridUrl: "{{ routeWorkspace('workspace.news.all') }}",
        };
        $(function() {
            $('#news-list').jsGrid({
                height: "auto",
                width: "100%",
                autoload: true,
                filtering: true,
                sorting: true,
                paging: true,
                pageLoading: true,
                pageSize: 10,
                pageButtonCount: 5,
                tableClass: "table matla-episodes-table",
                noDataContent: $(`<div class="error-page">

                                            <div class="error-content">
                                                <h3><i class="fas fa-newspaper"></i>
                                                    {{ __('No News Found') }}</h3>
                                                <p>{{ __('Manage news articles and updates.') }}</p>
                                            </div>
                                            <!-- /.error-content -->
                                        </div>`),
                controller: {
                    loadData: function(filter) {
                        return $.ajax({
                            url: window.news.gridUrl,
                            method: "GET",
                            data: filter,
                            dataType: "json"
                        }).then(function(response) {
                            return {
                                data: response.data ?? [],
                                itemsCount: response.itemsCount ?? 0
                            };
                        });
                    }
                },
                fields: [{
                        name: "title",
                        title: "{{ __('Title') }}",
                        type: "text",
                        width: "22%",
                        align: "center",
                        sorting: true,
                        itemTemplate: function(value, item) {
                            return `<div class="d-flex align-items-center gap-3 p-2 border rounded-3 bg-white">
    <img src="${item.image_path}"
         alt="${item.title}"
         class="rounded-3 flex-shrink-0"
         style="width: 65px; height: 65px; object-fit: cover;">

    <span class="fw-semibold text-dark small lh-lg">
        ${item.title}
    </span>
</div>`;
                        },
                        filtering: false
                    },
                    {
                        name: "author",
                        title: "{{ __('Created By') }}",
                        type: "text",
                        width: "10%",
                        align: "center",
                        sorting: false,
                        filtering: false
                    },
                    {
                        name: "created_at",
                        title: "{{ __('Created At') }}",
                        type: "text",
                        width: "12%",
                        align: "center",
                        sorting: false,
                        filtering: false
                    },
                    {
                        name: "status",
                        title: "{{ __('Status') }}",
                        type: "text",
                        width: "8%",
                        align: "center",
                        sorting: false,
                        filtering: false
                    },
                    {
                        name: "task",
                        title: "{{ __('Task') }}",
                        type: "text",
                        width: "10%",
                        align: "center",
                        sorting: false,
                        filtering: false
                    },
                    {
                        name: "id",
                        title: "{{ __('Actions') }}",
                        sorting: false,
                        filtering: false,
                        width: 100,
                        itemTemplate: function(value, item) {
                            let $container = $("<div>")
                                .addClass("btn-group matla-actions");
                            let $toggle = $("<button>", {
                                type: "button",
                                class: "btn matla-action-toggle",
                                "data-toggle": "dropdown",
                                "aria-haspopup": true,
                                "aria-expanded": false
                            }).append(
                                $("<i>").addClass("fas fa-ellipsis-h")
                            );
                            let $menu = $("<div>")
                                .addClass("dropdown-menu dropdown-menu-right");
                            if (window.news.permissions.edit) {
                                let $edit = $("<a>", {
                                        href: "javascript:void(0)",
                                        class: "dropdown-item edit-news",
                                        edit_id: item.id,
                                        "data-toggle": "modal",
                                        "data-target": "#addEpisodeModal"
                                    })
                                    .append(
                                        $("<i>").addClass("fas fa-edit")
                                    )
                                    .append(" {{ __('Edit') }}");

                                $menu.append($edit);
                            }
                            if (window.news.permissions.delete) {
                                let $delete = $("<a>", {
                                        href: "javascript:void(0)",

                                        class: "dropdown-item delete-news",
                                        delete_id: item.id
                                    })
                                    .append(
                                        $("<i>").addClass("fas fa-trash")
                                    )
                                    .append("{{ __('Delete') }}");

                                $menu.append($delete);
                            }
                            let $details = $("<a>", {
                                    href: "javascript:void(0)",
                                    class: "dropdown-item details-news",
                                    content_slug: item.slug
                                })
                                .append(
                                    $("<i>").addClass("fas fa-eye")
                                )
                                .append(" {{ __('News Details') }}");
                            $menu.append($details);
                            $container.append($toggle).append($menu);
                            return $container;
                        }
                    }
                ]
            });
        });
    </script>
@endsection
