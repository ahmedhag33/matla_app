<div class="modal fade" id="show-task">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header-matla">
                <h4 class="modal-title">
                    <i class="fas fa-tasks"></i>
                    {{ __('Task Details') }}
                </h4>

                <button type="button" class="close close-details-task" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="card-body p-0">
                    <table class="table table-bordered task-details-table">
                        @include('workspace.tasksManagment.mytasks.render')
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
