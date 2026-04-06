let SingleListingContactForm = {
    processing: false,
    node: document.querySelector('.single-listing-contact-form'),
    button: document.querySelector('.single-listing-contact-form-button'),
    init: function () {
        SingleListingContactForm.node
            .addEventListener('submit', SingleListingContactForm.submit);

        SingleListingContactForm.node
            .querySelector('input[name="contact_form[phone]"]')
            .addEventListener('keydown', SingleListingContactForm.validate.phone.input.keydown);

        SingleListingContactForm.node
            .addEventListener('change', SingleListingContactForm.change);
        SingleListingContactForm.node
            .addEventListener('input', SingleListingContactForm.change);
    },
    submit: function (e) {
        e.preventDefault();
        if (!SingleListingContactForm.processing) {
            SingleListingContactForm.processing = true;
            SingleListingContactForm.node.setAttribute('disabled', 'true');
            SingleListingContactForm.prepare(
                () => {
                    let data = new FormData(SingleListingContactForm.node);
                    data.append('action', 'mvl_pro_contact_form');
                    data.append('nonce', stm_security_nonce);

                    fetch(ajaxurl, {
                        method: 'POST',
                        body: data,
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                SingleListingContactForm.success(data);
                            } else {
                                SingleListingContactForm.fail(data);
                            }
                            SingleListingContactForm.node.removeAttribute('disabled');
                            SingleListingContactForm.processing = false;
                        });
                }
            );
        }
    },
    validate: {
        phone: {
            input: {
                keydown: function (e) {
                    if (e.key && e.key.length === 1 && !/[0-9]/.test(e.key)) {
                        e.preventDefault();
                    }
                }
            }
        }
    },
    change: function (e) {
        let input = e.target;
        let label = input.closest('label');

        if (label && label.getAttribute('data-error') === 'true') {
            label.removeAttribute('data-error');
        } else if (input.getAttribute('data-error') === 'true') {
            input.removeAttribute('data-error');
        }
    },
    prepare: function (cb) {
        let success = SingleListingContactForm.node.querySelector('.single-listing-contact-form-success');
        let errors = SingleListingContactForm.node.querySelector('.single-listing-contact-form-errors');

        SingleListingContactForm.reset.inputs.errors();

        if (success || errors) {
            if (success) {
                jQuery(success).slideUp().queue(function () {
                    success.remove();
                    if (cb && !errors) {
                        cb();
                    }
                });
            }

            if (errors) {
                jQuery(errors).slideUp().queue(function () {
                    errors.remove();
                    if (cb) {
                        cb();
                    }
                });
            }
        } else {
            if (cb) {
                cb();
            }
        }
    },
    success: function (data) {
        SingleListingContactForm.reset.inputs.values();
        SingleListingContactForm.node.insertAdjacentHTML('beforeend', `<div style="display: none;" class="single-listing-contact-form-success">${data.data}</div>`);
        requestAnimationFrame(() => {
            jQuery('.single-listing-contact-form-success').slideDown();
        });
    },
    fail: function (data) {
        data = data.data;
        let errors = '';
        for (let fieldID in data) {
            let input = SingleListingContactForm.node.querySelector(`[name="contact_form[${fieldID}]"]`);
            let fieldName = input.getAttribute('data-name');
            let error = data[fieldID][0].replace(fieldID, fieldName);
            let label = input.closest('label');

            if (label) {
                label.setAttribute('data-error', 'true');
            } else {
                input.setAttribute('data-error', 'true');
            }

            errors += `<div class="single-listing-contact-form-error">${error}</div>`;
        }
        SingleListingContactForm.node.insertAdjacentHTML('beforeend', `<div style="display: none;" class="single-listing-contact-form-errors">${errors}</div>`);
        requestAnimationFrame(() => {
            jQuery('.single-listing-contact-form-errors').slideDown();
        });
    },
    reset: {
        inputs: {
            errors: function () {
                let inputs = SingleListingContactForm.node.querySelectorAll('input, textarea');
                for (let input of inputs) {
                    let label = input.closest('label');
                    if (label && label.getAttribute('data-error') === 'true') {
                        label.removeAttribute('data-error');
                    } else if (input.getAttribute('data-error') === 'true') {
                        input.removeAttribute('data-error');
                    }
                }
            },
            values: function () {
                let inputs = SingleListingContactForm.node.querySelectorAll('input, textarea');
                for (let input of inputs) {
                    switch (input.type) {
                        case 'checkbox':
                            input.checked = false;
                            break;
                        case 'radio':
                            input.checked = false;
                            break;
                        case 'hidden':
                            break;
                        default:
                            input.value = '';
                    }
                }
            }
        }
    }
};

SingleListingContactForm.init();