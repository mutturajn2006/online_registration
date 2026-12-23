$(function () {
    const $form = $('#registrationForm');

    // Clear stale inline messages when the user edits a field.
    $form.find('input, select, textarea').on('input change', function () {
        $(this).closest('.field').find('.error').text('');
        if (this.name === 'terms') $('.terms-error').text('');
    });

    $form.on('submit', function (event) {
        let valid = true;
        $('.error').text('');

        const name = $('#full_name').val().trim();
        const email = $('#email').val().trim();
        const phone = $('#phone').val().trim();
        const dob = $('#dob').val();
        const gender = $('#gender').val();
        const course = $('#course').val();
        const address = $('#address').val().trim();

        function fail(selector, message) {
            $(selector).closest('.field').find('.error').text(message);
            valid = false;
        }

        if (!name) fail('#full_name', 'Please enter your full name.');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) fail('#email', 'Enter a valid email address.');
        if (!/^[0-9+\-\s()]{7,20}$/.test(phone)) fail('#phone', 'Enter a valid phone number.');
        if (!dob) fail('#dob', 'Please select your date of birth.');
        if (!gender) fail('#gender', 'Please select a gender option.');
        if (!course) fail('#course', 'Please select a course.');
        if (!address) fail('#address', 'Please enter your address.');
        if (!$('input[name="terms"]').is(':checked')) {
            $('.terms-error').text('You must confirm the declaration.');
            valid = false;
        }

        if (!valid) {
            event.preventDefault();
            $('.error').filter(function () { return $(this).text().length; }).first()
                .closest('.field').find('input,select,textarea').trigger('focus');
        }
    });

    $('#clearButton').on('click', function () {
        setTimeout(function () { $('.error').text(''); }, 0);
    });
});
