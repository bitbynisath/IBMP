@extends('layouts.app')

@section('title')
    Edit Business Item
@endsection

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Edit Business Item</h2>
            <p class="text-muted small mb-0">
                Update the business item details.
            </p>
        </div>

        <a href="{{ route('business-items.index') }}"
            class="btn btn-outline-secondary">
            <i class="ti ti-arrow-left me-1"></i>
            Back to Business Items
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form id="edit-business-item-form"
                action="{{ route('business-items.update', $businessItem) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Item Code</label>

                    <input type="text"
                        class="form-control"
                        value="{{ $businessItem->item_code }}"
                        readonly>
                </div>

                @include('business_items._form')

                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('business-items.index') }}"
                        class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i>
                        Update Business Item
                    </button>

                </div>

            </form>

        </div>
    </div>

@endsection

@section('scripts')

    <script>
        $(function () {

            $('#edit-business-item-form').on('submit', function (e) {

                e.preventDefault();

                var form = this;

                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,

                    beforeSend: function () {
                        Swal.fire({
                            title: 'Updating...',
                            text: 'Updating Business Item.',
                            allowOutsideClick: false,
                            didOpen: function () {
                                Swal.showLoading();
                            }
                        });
                    },

                    success: function (response) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            confirmButtonText: 'OK'
                        }).then(function () {
                            window.location.href =
                                "{{ route('business-items.index') }}";
                        });

                    },

                    error: function (xhr) {

                        Swal.close();

                        var errorMessage = 'Something went wrong.';

                        if (xhr.responseJSON?.errors) {
                            errorMessage = Object.values(
                                xhr.responseJSON.errors
                            ).flat().join('\n');
                        } else if (xhr.responseJSON?.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage
                        });

                    }
                });

            });

        });
    </script>

@endsection
