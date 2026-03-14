@extends('layouts.admin')

@php
    $title = 'Feature Management';
    $header = 'Feature Management';
@endphp

@section('content')
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0">Features</h3>
            <button type="button" class="btn btn-primary" id="btnOpenCreateModal">
                <i class="fas fa-plus mr-1"></i> Add Feature
            </button>
        </div>

        <div class="card-body">
            <div id="featureAlert" class="alert d-none"></div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Duration (Days)</th>
                            <th>Interest Limit</th>
                            <th>Message Limit</th>
                            <th>Gallery Limit</th>
                            <th>Contact View</th>
                            <th>Priority Listing</th>
                            <th width="170">Action</th>
                        </tr>
                    </thead>
                    <tbody id="featureTableBody">
                        @forelse ($features as $feature)
                            <tr id="feature-row-{{ $feature->id }}"
                                data-id="{{ $feature->id }}"
                                data-name="{{ $feature->name }}"
                                data-price="{{ $feature->price }}"
                                data-duration_days="{{ $feature->duration_days }}"
                                data-interest_limit="{{ $feature->interest_limit }}"
                                data-message_limit="{{ $feature->message_limit }}"
                                data-gallery_limit="{{ $feature->gallery_limit }}"
                                data-contact_view="{{ $feature->contact_view ? 1 : 0 }}"
                                data-priority_listing="{{ $feature->priority_listing ? 1 : 0 }}">
                                <td class="feature-name">{{ $feature->name }}</td>
                                <td class="feature-price">{{ number_format((float) $feature->price, 2) }}</td>
                                <td class="feature-duration">{{ $feature->duration_days ?? '-' }}</td>
                                <td class="feature-interest">{{ $feature->interest_limit ?? '-' }}</td>
                                <td class="feature-message">{{ $feature->message_limit ?? '-' }}</td>
                                <td class="feature-gallery">{{ $feature->gallery_limit ?? '-' }}</td>
                                <td class="feature-contact">{{ $feature->contact_view ? 'Yes' : 'No' }}</td>
                                <td class="feature-priority">{{ $feature->priority_listing ? 'Yes' : 'No' }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info btn-edit" data-id="{{ $feature->id }}">Edit</button>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $feature->id }}">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="9" class="text-center text-muted">No features found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="featureModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="featureModalTitle">Add Feature</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="featureForm">
                    @csrf
                    <input type="hidden" id="featureId" name="feature_id">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" maxlength="100">
                                <div class="invalid-feedback" data-error-for="name"></div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="price">Price <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price">
                                <div class="invalid-feedback" data-error-for="price"></div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="duration_days">Duration Days</label>
                                <input type="number" min="1" class="form-control" id="duration_days" name="duration_days">
                                <div class="invalid-feedback" data-error-for="duration_days"></div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="interest_limit">Interest Limit</label>
                                <input type="number" min="0" class="form-control" id="interest_limit" name="interest_limit">
                                <div class="invalid-feedback" data-error-for="interest_limit"></div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="message_limit">Message Limit</label>
                                <input type="number" min="0" class="form-control" id="message_limit" name="message_limit">
                                <div class="invalid-feedback" data-error-for="message_limit"></div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="gallery_limit">Gallery Limit</label>
                                <input type="number" min="0" class="form-control" id="gallery_limit" name="gallery_limit">
                                <div class="invalid-feedback" data-error-for="gallery_limit"></div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <div class="custom-control custom-switch mt-2">
                                    <input type="checkbox" class="custom-control-input" id="contact_view" name="contact_view" value="1">
                                    <label class="custom-control-label" for="contact_view">Can view contact info</label>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <div class="custom-control custom-switch mt-2">
                                    <input type="checkbox" class="custom-control-input" id="priority_listing" name="priority_listing" value="1">
                                    <label class="custom-control-label" for="priority_listing">Priority listing</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="featureSaveBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const routes = {
            store: @json(route('admin.features.store')),
            updateBase: @json(url('admin/features')),
            deleteBase: @json(url('admin/features')),
        };

        const $modal = $('#featureModal');
        const $form = $('#featureForm');
        const $tableBody = $('#featureTableBody');
        const $saveBtn = $('#featureSaveBtn');
        const $alert = $('#featureAlert');

        function showAlert(type, message) {
            $alert.removeClass('d-none alert-success alert-danger')
                .addClass(type === 'success' ? 'alert-success' : 'alert-danger')
                .text(message);
        }

        function clearAlert() {
            $alert.addClass('d-none').text('');
        }

        function clearErrors() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('[data-error-for]').text('');
        }

        function setFieldError(field, message) {
            const $input = $form.find('[name="' + field + '"]');
            $input.addClass('is-invalid');
            $form.find('[data-error-for="' + field + '"]').text(message);
        }

        function clientValidate() {
            clearErrors();
            let valid = true;

            const name = ($('#name').val() || '').trim();
            const price = $('#price').val();
            const duration = $('#duration_days').val();
            const interest = $('#interest_limit').val();
            const message = $('#message_limit').val();
            const gallery = $('#gallery_limit').val();

            if (!name) {
                setFieldError('name', 'Name is required.');
                valid = false;
            } else if (name.length > 100) {
                setFieldError('name', 'Name cannot exceed 100 characters.');
                valid = false;
            }

            if (price === '' || Number(price) < 0) {
                setFieldError('price', 'Price must be 0 or greater.');
                valid = false;
            }

            if (duration !== '' && (!Number.isInteger(Number(duration)) || Number(duration) < 1)) {
                setFieldError('duration_days', 'Duration must be an integer greater than 0.');
                valid = false;
            }

            if (interest !== '' && (!Number.isInteger(Number(interest)) || Number(interest) < 0)) {
                setFieldError('interest_limit', 'Interest limit must be a non-negative integer.');
                valid = false;
            }

            if (message !== '' && (!Number.isInteger(Number(message)) || Number(message) < 0)) {
                setFieldError('message_limit', 'Message limit must be a non-negative integer.');
                valid = false;
            }

            if (gallery !== '' && (!Number.isInteger(Number(gallery)) || Number(gallery) < 0)) {
                setFieldError('gallery_limit', 'Gallery limit must be a non-negative integer.');
                valid = false;
            }

            return valid;
        }

        function normalizeValue(value) {
            return value === null || value === '' ? '-' : value;
        }

        function formatPrice(value) {
            const amount = Number(value || 0);
            return amount.toFixed(2);
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function featureRowHtml(feature) {
            const contact = Number(feature.contact_view) === 1 ? 'Yes' : 'No';
            const priority = Number(feature.priority_listing) === 1 ? 'Yes' : 'No';
            const name = escapeHtml(feature.name);
            const price = escapeHtml(feature.price);
            const duration = escapeHtml(feature.duration_days ?? '');
            const interest = escapeHtml(feature.interest_limit ?? '');
            const message = escapeHtml(feature.message_limit ?? '');
            const gallery = escapeHtml(feature.gallery_limit ?? '');

            return `
                <tr id="feature-row-${feature.id}"
                    data-id="${feature.id}"
                    data-name="${name}"
                    data-price="${price}"
                    data-duration_days="${duration}"
                    data-interest_limit="${interest}"
                    data-message_limit="${message}"
                    data-gallery_limit="${gallery}"
                    data-contact_view="${Number(feature.contact_view) === 1 ? 1 : 0}"
                    data-priority_listing="${Number(feature.priority_listing) === 1 ? 1 : 0}">
                    <td class="feature-name">${name}</td>
                    <td class="feature-price">${formatPrice(feature.price)}</td>
                    <td class="feature-duration">${normalizeValue(feature.duration_days)}</td>
                    <td class="feature-interest">${normalizeValue(feature.interest_limit)}</td>
                    <td class="feature-message">${normalizeValue(feature.message_limit)}</td>
                    <td class="feature-gallery">${normalizeValue(feature.gallery_limit)}</td>
                    <td class="feature-contact">${contact}</td>
                    <td class="feature-priority">${priority}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-info btn-edit" data-id="${feature.id}">Edit</button>
                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${feature.id}">Delete</button>
                    </td>
                </tr>
            `;
        }

        function fillFormFromRow($row) {
            $('#featureId').val($row.data('id'));
            $('#name').val($row.data('name'));
            $('#price').val($row.data('price'));
            $('#duration_days').val($row.data('duration_days'));
            $('#interest_limit').val($row.data('interest_limit'));
            $('#message_limit').val($row.data('message_limit'));
            $('#gallery_limit').val($row.data('gallery_limit'));
            $('#contact_view').prop('checked', Number($row.data('contact_view')) === 1);
            $('#priority_listing').prop('checked', Number($row.data('priority_listing')) === 1);
        }

        function resetForm() {
            $form[0].reset();
            $('#featureId').val('');
            clearErrors();
        }

        function updateSaveState(loading) {
            $saveBtn.prop('disabled', loading).text(loading ? 'Saving...' : 'Save');
        }

        $('#btnOpenCreateModal').on('click', function () {
            clearAlert();
            resetForm();
            $('#featureModalTitle').text('Add Feature');
            $modal.modal('show');
        });

        $tableBody.on('click', '.btn-edit', function () {
            clearAlert();
            resetForm();
            const id = $(this).data('id');
            const $row = $('#feature-row-' + id);
            fillFormFromRow($row);
            $('#featureModalTitle').text('Edit Feature');
            $modal.modal('show');
        });

        $tableBody.on('click', '.btn-delete', function () {
            const id = $(this).data('id');
            if (!confirm('Delete this feature?')) {
                return;
            }

            $.ajax({
                url: routes.deleteBase + '/' + id,
                type: 'DELETE',
                data: { _token: @json(csrf_token()) },
                success: function (res) {
                    $('#feature-row-' + id).remove();
                    if (!$tableBody.find('tr').length) {
                        $tableBody.html('<tr id="emptyRow"><td colspan="9" class="text-center text-muted">No features found.</td></tr>');
                    }
                    showAlert('success', res.message || 'Feature deleted successfully.');
                },
                error: function (xhr) {
                    const message = xhr.responseJSON?.message || 'Delete failed.';
                    showAlert('error', message);
                }
            });
        });

        $form.on('submit', function (e) {
            e.preventDefault();
            clearAlert();

            if (!clientValidate()) {
                return;
            }

            const id = $('#featureId').val();
            const isEdit = Boolean(id);
            const payload = {
                _token: @json(csrf_token()),
                name: ($('#name').val() || '').trim(),
                price: $('#price').val(),
                duration_days: $('#duration_days').val(),
                interest_limit: $('#interest_limit').val(),
                message_limit: $('#message_limit').val(),
                gallery_limit: $('#gallery_limit').val(),
                contact_view: $('#contact_view').is(':checked') ? 1 : 0,
                priority_listing: $('#priority_listing').is(':checked') ? 1 : 0,
            };

            if (isEdit) {
                payload._method = 'PUT';
            }

            updateSaveState(true);

            $.ajax({
                url: isEdit ? (routes.updateBase + '/' + id) : routes.store,
                type: 'POST',
                data: payload,
                success: function (res) {
                    const feature = res.feature;
                    const html = featureRowHtml(feature);
                    $('#emptyRow').remove();

                    if (isEdit) {
                        $('#feature-row-' + id).replaceWith(html);
                    } else {
                        $tableBody.prepend(html);
                    }

                    $modal.modal('hide');
                    showAlert('success', res.message || 'Saved successfully.');
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        clearErrors();
                        const errors = xhr.responseJSON.errors;
                        Object.keys(errors).forEach(function (key) {
                            setFieldError(key, errors[key][0]);
                        });
                        return;
                    }
                    const message = xhr.responseJSON?.message || 'Save failed.';
                    showAlert('error', message);
                },
                complete: function () {
                    updateSaveState(false);
                }
            });
        });
    })();
</script>
@endpush
