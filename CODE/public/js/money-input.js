// Price fields show 900.000 while the admin types; the form still sends plain digits (900000).
document.querySelectorAll('input[data-money]').forEach(input => {
    const digitsOf = text => text.replace(/\D/g, '');

    const format = () => {
        let after = digitsOf(input.value.slice(input.selectionEnd)).length;
        input.value = digitsOf(input.value).replace(/^0+(?=\d)/, '').replace(/\B(?=(\d{3})+$)/g, '.');

        // Adding dots moves the caret: put it back in front of the same digits.
        let caret = input.value.length;
        while (caret > 0 && (after > 0 || input.value[caret - 1] === '.')) {
            if (input.value[--caret] !== '.') after--;
        }
        if (document.activeElement === input) input.setSelectionRange(caret, caret);
    };

    input.addEventListener('input', format);
    input.form.addEventListener('formdata', event => event.formData.set(input.name, digitsOf(input.value)));
    format();
});
