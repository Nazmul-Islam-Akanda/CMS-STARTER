@php
    $toastFeedback = [];
    $nativeToastMessages = collect(session('toastr::messages', []))
        ->pluck('message')
        ->filter()
        ->map(fn ($message) => (string) $message)
        ->all();

    foreach ([
        'success' => 'success',
        'error' => 'error',
        'warning' => 'warning',
        'info' => 'info',
        'status' => 'success',
    ] as $sessionKey => $toastType) {
        $message = session($sessionKey);

        if (is_string($message) && $message !== '' && !in_array($message, $nativeToastMessages, true)) {
            $toastFeedback[] = ['type' => $toastType, 'message' => $message];
        }
    }

    $validationMessage = collect($errors->getBags())
        ->flatMap(fn ($bag) => $bag->all())
        ->first();

    if ($validationMessage && empty($nativeToastMessages)) {
        $toastFeedback[] = ['type' => 'error', 'message' => $validationMessage];
    }
@endphp

@if(count($toastFeedback))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const messages = @json($toastFeedback);

            messages.forEach(function(item) {
                if (window.toastr && typeof window.toastr[item.type] === 'function') {
                    window.toastr[item.type](item.message);
                }
            });
        });
    </script>
@endif
