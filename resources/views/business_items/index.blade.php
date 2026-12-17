@extends('layouts.app')

@section('title')
    Business Items
@endsection

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Business Items</h2>
            <p class="text-muted small mb-0">
                Manage all business items.
            </p>
        </div>

        @can('add business items')
            <a href="{{ route('business-items.create') }}"
                class="btn btn-primary">
                <i class="ti ti-plus me-1"></i>
                Add Business Item
            </a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                {!! $dataTable->table() !!}
            </div>
        </div>
    </div>

@endsection

@section('scripts')

    {!! $dataTable->scripts() !!}

    <script>
        $(function () {

            var table = LaravelDataTables['business-items-table'];

            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            $('#business-items-table').on(
                'click',
                '.btn-delete-business-item',
                function () {

                    var url = $(this).data('url');

                    Swal.fire({
                        icon: 'warning',
                        title: 'Are you sure?',
                        text: 'This business item will be deleted.',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#dc3545'
                    }).then(function (result) {

                        if (!result.isConfirmed) {
                            return;
                        }

                        $.ajax({
                            url: url,
                            method: 'DELETE',

                            success: function (response) {

                                table.ajax.reload(null, false);

                                Toast.fire({
                                    icon: 'success',
                                    title: response.message
                                });
                            },

                            error: function (xhr) {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: xhr.responseJSON?.message
                                        || 'Something went wrong.'
                                });
                            }
                        });
                    });
                }
            );
        });
    </script>

@endsection
