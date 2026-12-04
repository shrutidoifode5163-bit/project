/**
 * Scamlytics Client-Side Form Validation and Clear Button Handlers
 */
(function () {
    'use strict';

    function showClientErrors(alertEl, errors) {
        if (!alertEl) {
            return;
        }
        alertEl.innerHTML = '';
        var title = document.createElement('strong');
        title.textContent = 'Please fix the following input issue(s):';
        alertEl.appendChild(title);

        var list = document.createElement('ul');
        errors.forEach(function (msg) {
            var item = document.createElement('li');
            item.textContent = msg;
            list.appendChild(item);
        });
        alertEl.appendChild(list);
        alertEl.hidden = false;
    }

    function hideAlerts(cardEl, clientAlertEl) {
        if (clientAlertEl) {
            clientAlertEl.hidden = true;
            clientAlertEl.innerHTML = '';
        }
        if (cardEl) {
            var serverAlerts = cardEl.querySelectorAll('[data-server-alert]');
            serverAlerts.forEach(function (el) {
                el.remove();
            });
        }
    }

    function validateScannerForm(formType, form) {
        var errors = [];

        if (formType === 'message') {
            var messageVal = (form.querySelector('#message_text').value || '').trim();
            var senderVal = (form.querySelector('#sender_info').value || '').trim();

            if (messageVal.length === 0) {
                errors.push('Please enter a message to check.');
            } else if (messageVal.length < 5) {
                errors.push('Message text must be at least 5 characters long.');
            } else if (messageVal.length > 2000) {
                errors.push('Message text cannot exceed 2000 characters.');
            }

            if (senderVal.length > 100) {
                errors.push('Sender name or number cannot exceed 100 characters.');
            }
        } else if (formType === 'url') {
            var urlVal = (form.querySelector('#url_input').value || '').trim();
            var noteVal = (form.querySelector('#source_note').value || '').trim();

            if (urlVal.length === 0) {
                errors.push('Please enter a website URL to check.');
            } else if (urlVal.length > 500) {
                errors.push('URL length cannot exceed 500 characters.');
            } else {
                try {
                    var parsed = new URL(urlVal);
                    if (parsed.protocol !== 'http:' && parsed.protocol !== 'https:') {
                        errors.push('Only standard http:// or https:// links are supported.');
                    }
                } catch (e) {
                    errors.push('Please enter a valid URL including http:// or https://.');
                }
            }

            if (noteVal.length > 150) {
                errors.push('Source note cannot exceed 150 characters.');
            }
        } else if (formType === 'offer') {
            var titleVal = (form.querySelector('#offer_title').value || '').trim();
            var detailsVal = (form.querySelector('#offer_details').value || '').trim();
            var contactVal = (form.querySelector('#offer_contact').value || '').trim();

            if (titleVal.length === 0) {
                errors.push('Please enter an offer title or headline.');
            } else if (titleVal.length < 3 || titleVal.length > 120) {
                errors.push('Offer title must be between 3 and 120 characters.');
            }

            if (detailsVal.length === 0) {
                errors.push('Please enter the offer description or terms.');
            } else if (detailsVal.length < 10 || detailsVal.length > 2000) {
                errors.push('Offer description must be between 10 and 2000 characters.');
            }

            if (contactVal.length > 150) {
                errors.push('Contact or link field cannot exceed 150 characters.');
            }
        }

        return errors;
    }

    document.addEventListener('DOMContentLoaded', function () {
        var forms = document.querySelectorAll('[data-scanner-form]');

        forms.forEach(function (form) {
            var formType = form.getAttribute('data-scanner-form');
            var card = form.closest('.card');
            var clientAlert = document.getElementById('client-alert-' + formType);

            form.addEventListener('submit', function (event) {
                var errors = validateScannerForm(formType, form);
                if (errors.length > 0) {
                    event.preventDefault();
                    hideAlerts(card, clientAlert);
                    showClientErrors(clientAlert, errors);
                }
            });
        });

        var clearButtons = document.querySelectorAll('[data-clear-form]');
        clearButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var formType = btn.getAttribute('data-clear-form');
                var form = document.querySelector('[data-scanner-form="' + formType + '"]');
                if (!form) {
                    return;
                }

                var fields = form.querySelectorAll('input[type="text"], input[type="url"], textarea');
                fields.forEach(function (field) {
                    field.value = '';
                });

                var card = form.closest('.card');
                var clientAlert = document.getElementById('client-alert-' + formType);
                hideAlerts(card, clientAlert);

                if (fields.length > 0) {
                    fields[0].focus();
                }
            });
        });
    });
})();
