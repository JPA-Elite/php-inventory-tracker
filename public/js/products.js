$(function () {
    const $form = $('#product-form');
    const $rows = $('#products-rows');
    const $message = $('#flash-message');
    const updateUrl = $rows.data('update-url');

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    function flash(text, type) {
        $message
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert-' + type)
            .text(text);
    }

    function clearFormErrors() {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').text('');
    }

    function showFormErrors(errors) {
        clearFormErrors();

        $.each(errors, function (field, messages) {
            $form.find('[name="' + field + '"]').addClass('is-invalid');
            $form.find('[data-error="' + field + '"]').text(messages[0]);
        });
    }

    function handleFailure(xhr) {
        if (xhr.status === 422 && xhr.responseJSON) {
            showFormErrors(xhr.responseJSON.errors || {});
            flash('Please check the highlighted fields.', 'danger');

            return;
        }

        flash((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong, please try again.', 'danger');
    }

    $form.on('submit', function (event) {
        event.preventDefault();

        const $button = $form.find('button[type="submit"]').prop('disabled', true);

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json'
        }).done(function (response) {
            clearFormErrors();
            $form[0].reset();
            $rows.html(response.rows);
            flash(response.message, 'success');
        }).fail(handleFailure).always(function () {
            $button.prop('disabled', false);
        });
    });

    function startEditing($row) {
        $rows.find('tr.editing').each(function () {
            stopEditing($(this));
        });

        $row.addClass('editing');
        $row.find('.view-name, .view-quantity, .view-price').addClass('d-none');
        $row.find('.edit-field').removeClass('d-none').removeClass('is-invalid');
        $row.find('.btn-edit').addClass('d-none');
        $row.find('.btn-save, .btn-cancel').removeClass('d-none');
    }

    function stopEditing($row) {
        $row.removeClass('editing');
        $row.find('.view-name, .view-quantity, .view-price').removeClass('d-none');
        $row.find('.edit-field').addClass('d-none').removeClass('is-invalid');
        $row.find('.btn-edit').removeClass('d-none');
        $row.find('.btn-save, .btn-cancel').addClass('d-none');
    }

    function saveRow($row) {
        const $button = $row.find('.btn-save').prop('disabled', true);

        $.ajax({
            url: updateUrl + '/' + $row.data('id'),
            method: 'PUT',
            dataType: 'json',
            data: {
                name: $row.find('.edit-name').val(),
                quantity: $row.find('.edit-quantity').val(),
                price: $row.find('.edit-price').val()
            }
        }).done(function (response) {
            $rows.html(response.rows);
            flash(response.message, 'success');
        }).fail(function (xhr) {
            $button.prop('disabled', false);

            if (xhr.status === 422 && xhr.responseJSON) {
                const errors = xhr.responseJSON.errors || {};
                const inputs = { name: '.edit-name', quantity: '.edit-quantity', price: '.edit-price' };

                $row.find('.edit-field').removeClass('is-invalid').removeAttr('title');

                $.each(inputs, function (field, selector) {
                    if (errors[field]) {
                        $row.find(selector).addClass('is-invalid').attr('title', errors[field][0]);
                    }
                });

                const firstError = Object.keys(errors)[0];

                flash(firstError ? errors[firstError][0] : 'Please check the values you entered.', 'danger');

                return;
            }

            handleFailure(xhr);
        });
    }

    $rows.on('click', '.btn-edit', function () {
        startEditing($(this).closest('tr'));
    });

    $rows.on('click', '.btn-cancel', function () {
        stopEditing($(this).closest('tr'));
    });

    $rows.on('click', '.btn-save', function () {
        saveRow($(this).closest('tr'));
    });

    $rows.on('keydown', '.edit-field', function (event) {
        const $row = $(this).closest('tr');

        if (event.key === 'Enter') {
            event.preventDefault();
            saveRow($row);
        } else if (event.key === 'Escape') {
            stopEditing($row);
        }
    });
});
