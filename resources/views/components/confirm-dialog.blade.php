@props([
    'id' => 'confirmActionDialog',
    'title' => 'Confirm Action',
    'message' => 'Are you sure you want to continue?',
    'confirmText' => 'Confirm',
    'cancelText' => 'Cancel',
])

<div
    class="modal fade"
    id="{{ $id }}"
    tabindex="-1"
    aria-labelledby="{{ $id }}Title"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered confirm-dialog">
        <div class="modal-content confirm-dialog-card">
            <div class="confirm-dialog-header">
                <div class="confirm-dialog-icon" data-confirm-dialog-icon>
                    <i class="fa-solid fa-question"></i>
                </div>

                <div class="confirm-dialog-heading">
                    <h5 class="modal-title" id="{{ $id }}Title">{{ $title }}</h5>
                    <p class="confirm-dialog-kicker">Please confirm this action</p>
                </div>

                <button
                    type="button"
                    class="confirm-dialog-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="confirm-dialog-body">
                <p class="mb-0" data-confirm-dialog-message>{{ $message }}</p>
            </div>

            <div class="confirm-dialog-footer">
                <button type="button" class="btn confirm-dialog-cancel" data-bs-dismiss="modal">
                    {{ $cancelText }}
                </button>
                <button type="button" class="btn btn-primary confirm-dialog-submit" data-confirm-dialog-submit>
                    {{ $confirmText }}
                </button>
            </div>
        </div>
    </div>
</div>

@once
    <style>
        .confirm-dialog {
            max-width: 460px;
        }

        .confirm-dialog-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.22);
            overflow: hidden;
        }

        .confirm-dialog-header {
            align-items: flex-start;
            background: linear-gradient(135deg, #f7fbfb 0%, #e8f6f7 100%);
            border-bottom: 1px solid #d2e9eb;
            display: flex;
            gap: 14px;
            padding: 22px 24px 18px;
        }

        .confirm-dialog-icon {
            align-items: center;
            background: #dff1f2;
            border-radius: 14px;
            color: #007b5d;
            display: inline-flex;
            flex: 0 0 48px;
            font-size: 18px;
            height: 48px;
            justify-content: center;
            width: 48px;
        }

        .confirm-dialog-icon.is-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .confirm-dialog-icon.is-success {
            background: #dcfce7;
            color: #15803d;
        }

        .confirm-dialog-icon.is-info {
            background: #cffafe;
            color: #0e7490;
        }

        .confirm-dialog-heading {
            flex: 1;
            min-width: 0;
        }

        .confirm-dialog-heading .modal-title {
            color: #111827;
            font-size: 18px;
            font-weight: 800;
            line-height: 1.25;
            margin: 1px 0 4px;
        }

        .confirm-dialog-kicker {
            color: #64748b;
            font-size: 13px;
            margin: 0;
        }

        .confirm-dialog-close {
            align-items: center;
            background: #ffffff;
            border: 1px solid #c8e3e5;
            border-radius: 10px;
            color: #64748b;
            display: inline-flex;
            height: 34px;
            justify-content: center;
            transition: all .15s ease;
            width: 34px;
        }

        .confirm-dialog-close:hover {
            background: #2b898f;
            color: #fff;
        }

        .confirm-dialog-body {
            color: #475569;
            font-size: 15px;
            line-height: 1.6;
            padding: 22px 24px;
        }

        .confirm-dialog-footer {
            background: #ffffff;
            border-top: 1px solid #edf4f1;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            padding: 16px 24px 22px;
        }

        .confirm-dialog-cancel,
        .confirm-dialog-submit {
            border-radius: 10px;
            font-weight: 700;
            min-height: 40px;
            padding-left: 18px;
            padding-right: 18px;
        }

        .confirm-dialog-cancel {
            background: #f7fbfb;
            border: 1px solid #c8e3e5;
            color: #475569;
        }

        .confirm-dialog-cancel:hover {
            background: #eff9f9;
            border-color: #2b898f;
            color: #1f6f74;
        }
    </style>

    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                let pendingForm = null;
                let pendingUrl = null;
                let pendingResolver = null;

                function configureDialog(dialog, options = {}) {
                    const title = dialog.querySelector('.modal-title');
                    const message = dialog.querySelector('[data-confirm-dialog-message]');
                    const submitButton = dialog.querySelector('[data-confirm-dialog-submit]');
                    const icon = dialog.querySelector('[data-confirm-dialog-icon]');

                    title.textContent = options.title || 'Confirm Action';
                    message.textContent = options.message || 'Are you sure you want to continue?';
                    submitButton.textContent = options.confirmText || 'Confirm';
                    submitButton.className = `${options.buttonClass || 'btn btn-primary'} confirm-dialog-submit`;

                    icon.className = 'confirm-dialog-icon';
                    icon.innerHTML = '<i class="fa-solid fa-question"></i>';

                    if (submitButton.classList.contains('btn-danger')) {
                        icon.classList.add('is-danger');
                        icon.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i>';
                    } else if (submitButton.classList.contains('btn-success')) {
                        icon.classList.add('is-success');
                        icon.innerHTML = '<i class="fa-solid fa-check"></i>';
                    } else if (submitButton.classList.contains('btn-info')) {
                        icon.classList.add('is-info');
                        icon.innerHTML = '<i class="fa-solid fa-copy"></i>';
                    }
                }

                window.confirmWithDialog = function (options = {}) {
                    const dialog = document.getElementById(options.dialogId || 'confirmActionDialog');

                    if (!dialog) {
                        return Promise.resolve(false);
                    }

                    pendingForm = null;
                    pendingUrl = null;
                    configureDialog(dialog, options);

                    return new Promise(resolve => {
                        pendingResolver = resolve;
                        bootstrap.Modal.getOrCreateInstance(dialog).show();
                    });
                };

                document.addEventListener('click', function (event) {
                    const trigger = event.target.closest('[data-confirm-dialog]');

                    if (!trigger) {
                        return;
                    }

                    const dialogId = trigger.dataset.confirmDialog || 'confirmActionDialog';
                    const dialog = document.getElementById(dialogId);

                    if (!dialog) {
                        return;
                    }

                    event.preventDefault();

                    pendingForm = trigger.closest('form');
                    pendingUrl = trigger.dataset.confirmHref || trigger.getAttribute('href');
                    pendingResolver = null;

                    if (pendingForm && typeof pendingForm.reportValidity === 'function' && !pendingForm.reportValidity()) {
                        return;
                    }

                    configureDialog(dialog, {
                        title: trigger.dataset.confirmTitle,
                        message: trigger.dataset.confirmMessage,
                        confirmText: trigger.dataset.confirmText,
                        buttonClass: trigger.dataset.confirmButtonClass,
                    });

                    bootstrap.Modal.getOrCreateInstance(dialog).show();
                });

                document.querySelectorAll('[data-confirm-dialog-submit]').forEach(button => {
                    button.addEventListener('click', function () {
                        if (pendingResolver) {
                            const resolve = pendingResolver;
                            pendingResolver = null;
                            resolve(true);
                            bootstrap.Modal.getOrCreateInstance(button.closest('.modal')).hide();
                        } else if (pendingForm) {
                            pendingForm.submit();
                        } else if (pendingUrl) {
                            window.location.href = pendingUrl;
                        }
                    });
                });

                document.querySelectorAll('.confirm-dialog-card').forEach(card => {
                    card.closest('.modal').addEventListener('hidden.bs.modal', function () {
                        if (pendingResolver) {
                            const resolve = pendingResolver;
                            pendingResolver = null;
                            resolve(false);
                        }

                        pendingForm = null;
                        pendingUrl = null;
                    });
                });
            });
        </script>
    @endpush
@endonce
