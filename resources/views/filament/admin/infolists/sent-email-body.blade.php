@php
    $sanitizedBody = \App\Services\HtmlSanitizerService::sanitize((string) ($getState() ?? ''));

    $iframeDocument = '';
    if ($sanitizedBody !== '') {
        $iframeDocument = '<!DOCTYPE html><html lang="' . e(app()->getLocale()) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<style>'
            . '*,*::before,*::after{box-sizing:border-box}'
            . 'html,body{margin:0;padding:0;background:#f8fafc;color:#1e293b;font-family:ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;font-size:14px;line-height:1.65;-webkit-font-smoothing:antialiased}'
            . '.email-shell{max-width:680px;margin:24px auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:28px 32px;box-shadow:0 1px 2px rgba(15,23,42,.04);overflow-wrap:anywhere}'
            . 'h1,h2,h3,h4{color:#0f172a;margin:0 0 12px;line-height:1.3;font-weight:700}'
            . 'h1{font-size:22px}h2{font-size:18px}h3{font-size:15px}'
            . 'p{margin:0 0 14px}p:last-child{margin-bottom:0}'
            . 'a{color:#4f46e5;text-decoration:underline;text-underline-offset:2px}'
            . 'hr{border:0;border-top:1px solid #e2e8f0;margin:20px 0}'
            . 'ul,ol{margin:0 0 14px;padding-left:20px}li{margin-bottom:6px}'
            . 'table{width:100%;border-collapse:collapse;margin:14px 0}th,td{padding:8px 10px;border-bottom:1px solid #e2e8f0;text-align:left}'
            . 'img{max-width:100%;height:auto;border-radius:8px}'
            . 'blockquote{margin:14px 0;padding:10px 14px;border-left:3px solid #6366f1;background:#f8fafc;color:#475569;border-radius:0 8px 8px 0}'
            . 'code,pre{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;background:#f1f5f9;border-radius:6px}'
            . 'code{padding:2px 5px}pre{padding:12px;overflow-x:auto}'
            . '@media (max-width:600px){.email-shell{margin:12px;padding:18px 16px}}'
            . '</style></head><body><div class="email-shell">'
            . $sanitizedBody
            . '</div></body></html>';
    }
@endphp

<div class="w-full">
    @if($iframeDocument !== '')
        <iframe
            sandbox=""
            referrerpolicy="no-referrer"
            title="{{ __('filament.body') }}"
            srcdoc="{{ $iframeDocument }}"
            class="h-[460px] w-full rounded-xl border border-gray-200 bg-slate-50 sm:h-[540px] dark:border-white/10"
        ></iframe>
    @else
        <p class="text-sm italic text-gray-500 dark:text-gray-400">
            —
        </p>
    @endif
</div>
