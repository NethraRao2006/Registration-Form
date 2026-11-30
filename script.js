$(function () {
    var $form = $('#registration-form');
    var $address = $('#address');
    var $counter = $('#address-count');
    var phonePattern = /^[+0-9().\s-]{7,20}$/;

    function updateAddressCount() {
        $counter.text(($address.val() || '').length + ' / 300');
    }

    function fieldTarget($field) {
        var $fieldset = $field.closest('.choice-fieldset');
        return $fieldset.length ? $fieldset : $field;
    }

    function fieldContainer($field) {
        var $container = $field.closest('.form-field');
        return $container.length ? $container : $field.closest('.consent-area');
    }

    function setInvalid($field, message) {
        var $target = fieldTarget($field);
        var $container = fieldContainer($field);
        $target.attr('aria-invalid', 'true');
        if (!$container.children('.client-error').length) {
            $('<small class="field-error client-error"></small>').text(message).appendTo($container);
        }
    }

    function clearInvalid($field) {
        fieldTarget($field).removeAttr('aria-invalid');
        fieldContainer($field).find('.client-error, .server-error').remove();
    }

    updateAddressCount();
    $address.on('input', updateAddressCount);

    $form.on('submit', function (event) {
        var firstInvalid = null;
        var checkedRadioGroups = Object.create(null);

        $form.find('.client-error, .server-error').remove();
        $form.find('[aria-invalid="true"]').removeAttr('aria-invalid');
        $('.client-summary').remove();

        $form.find('[required]').each(function () {
            var $field = $(this);
            var message = '';
            var type = $field.attr('type');
            var value = $.trim($field.val() || '');

            if (type === 'radio') {
                if (checkedRadioGroups[this.name]) {
                    return;
                }
                checkedRadioGroups[this.name] = true;
                var $group = $form.find('input[type="radio"]').filter(function () {
                    return this.name === $field[0].name;
                });
                if (!$group.filter(':checked').length) {
                    message = 'Choose an option to continue.';
                }
            } else if (type === 'checkbox' && !this.checked) {
                message = 'Please confirm this before continuing.';
            } else if (type !== 'checkbox' && !value) {
                message = 'This field is required.';
            } else if (type === 'email' && !this.validity.valid) {
                message = 'Enter a valid email address.';
            } else if ($field.attr('id') === 'phone' && !phonePattern.test(value)) {
                message = 'Enter a valid phone number.';
            } else if (type === 'date' && !this.validity.valid) {
                message = 'Enter a valid date.';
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

    $form.on('input change', 'input, select, textarea', function () {
        if ($(this).attr('aria-invalid') === 'true' || $(this).closest('.choice-fieldset').attr('aria-invalid') === 'true') {
            clearInvalid($(this));
        }
    });

    $form.on('reset', function () {
        window.setTimeout(function () {
            $form.find('input[type="text"], input[type="email"], input[type="tel"], input[type="date"], textarea').val('');
            $form.find('select').prop('selectedIndex', 0);
            $form.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);
            $form.find('.client-error, .server-error').remove();
            $form.find('[aria-invalid]').removeAttr('aria-invalid');
            $('.client-summary').remove();
            updateAddressCount();
        }, 0);
    });
});
