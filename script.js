$(function () {
    var $address = $('#address');
    var $counter = $('#address-count');
    var phonePattern = /^[+0-9().\s-]{7,20}$/;

    function updateAddressCount() {
        $counter.text($address.val().length + ' / 300');
    }

    function setInvalid($field, message) {
        $field.attr('aria-invalid', 'true');
        if (!$field.next('.client-error').length) {
            $('<small class="field-error client-error"></small>').text(message).insertAfter($field);
        }
    }

    function clearInvalid($field) {
        $field.removeAttr('aria-invalid');
        $field.next('.client-error').remove();
    }

    updateAddressCount();
    $address.on('input', updateAddressCount);

    $('#registration-form').on('submit', function (event) {
        var $form = $(this);
        var firstInvalid = null;
        var $summary = $('.client-summary');

        $form.find('.client-error').remove();
        $form.find('[aria-invalid="true"]').removeAttr('aria-invalid');
        $summary.remove();

        $form.find('[required]').each(function () {
            var $field = $(this);
            var value = $.trim($field.val());
            var message = '';

            if (!value) {
                message = 'This field is required.';
            } else if ($field.attr('type') === 'email' && !this.validity.valid) {
                message = 'Enter a valid email address.';
            } else if ($field.attr('id') === 'phone' && !phonePattern.test(value)) {
                message = 'Enter a valid phone number.';
            }

            if (message) {
                setInvalid($field, message);
                firstInvalid = firstInvalid || $field;
            } else {
                clearInvalid($field);
            }
        });

        if (firstInvalid) {
            event.preventDefault();
            $('<div class="error-summary client-summary" role="alert">Please review the highlighted fields and try again.</div>')
                .insertBefore($form);
            firstInvalid.trigger('focus');
        }
    });

    $('#registration-form').on('input change', 'input, select, textarea', function () {
        if ($(this).attr('aria-invalid') === 'true') {
            clearInvalid($(this));
        }
    });
});
