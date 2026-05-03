<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('barcodes.page_title') }}</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; padding: 16px; background: #fff; color: #0f172a; }
        .label { border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px; margin-bottom: 16px; max-width: 420px; page-break-inside: avoid; }
        .label-type { font-size: 11px; text-transform: uppercase; letter-spacing: .06em; color: #64748b; margin: 0 0 4px; }
        .label-title { font-size: 14px; margin: 0 0 8px; font-weight: 600; }
        .label-code { font-size: 13px; margin: 8px 0 0; font-family: ui-monospace, monospace; }
        svg { max-width: 100%; height: auto; }
        .toolbar { margin-bottom: 16px; }
        @media print {
            .toolbar { display: none; }
            body { padding: 8px; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" class="btn-print" onclick="window.print()" style="padding:8px 14px;border-radius:8px;border:1px solid #334155;background:#0ea5e9;color:#fff;cursor:pointer;font-size:14px">{{ __('barcodes.print_dialog') }}</button>
    </div>

    @foreach ($items as $idx => $item)
        <div class="label">
            <p class="label-type">{{ $item['label'] }}</p>
            <p class="label-title">{{ $item['title'] }}</p>
            @if (! empty($item['code']))
                <svg id="bc-{{ $idx }}" xmlns="http://www.w3.org/2000/svg"></svg>
                <p class="label-code">{{ $item['code'] }}</p>
            @else
                <p class="muted">{{ __('barcodes.no_code') }}</p>
            @endif
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        @foreach ($items as $idx => $item)
        @if (! empty($item['code']))
        (function () {
            try {
                JsBarcode('#bc-{{ $idx }}', @json($item['code']), {
                    format: 'CODE128',
                    width: 2,
                    height: 56,
                    displayValue: true,
                    fontSize: 14,
                    margin: 8
                });
            } catch (e) {}
        })();
        @endif
        @endforeach
    </script>
</body>
</html>
