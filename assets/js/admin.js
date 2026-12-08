(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var editor = document.querySelector('.fc-schedule-editor');

        if (!editor) {
            return;
        }

        var rows = editor.querySelector('#fc-schedule-rows');
        var addButton = editor.querySelector('#fc-add-schedule-row');
        var template = document.querySelector('#fc-schedule-row-template');

        if (!rows || !addButton || !template) {
            return;
        }

        addButton.addEventListener('click', function () {
            var row = template.content.firstElementChild.cloneNode(true);

            rows.appendChild(row);

            var dateInput = row.querySelector('input[type="date"]');

            if (dateInput) {
                dateInput.focus();
            }
        });

        editor.addEventListener('click', function (event) {
            var removeButton = event.target.closest('.fc-remove-schedule-row');

            if (!removeButton) {
                return;
            }

            var row = removeButton.closest('.fc-schedule-row');

            if (!row) {
                return;
            }

            if (rows.querySelectorAll('.fc-schedule-row').length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach(function (input) {
                    input.value = '';
                });
            }
        });
    });
})();
