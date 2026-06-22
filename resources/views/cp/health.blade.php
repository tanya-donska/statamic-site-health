<div class="flex items-center justify-between mb-3">
    <p class="text-gray text-sm">Automatic checks of your live site. Last checked {{ $ranAt }}.</p>
    <div class="flex items-center gap-2">
        <span style="background:#10b981;color:#fff;padding:4px 12px;border-radius:9999px;font-size:13px;font-weight:600">{{ $counts['ok'] }} passing</span>
        @if($counts['warning'])<span style="background:#f59e0b;color:#fff;padding:4px 12px;border-radius:9999px;font-size:13px;font-weight:600">{{ $counts['warning'] }} warning</span>@endif
        @if($counts['failed'])<span style="background:#ef4444;color:#fff;padding:4px 12px;border-radius:9999px;font-size:13px;font-weight:600">{{ $counts['failed'] }} need attention</span>@endif
    </div>
</div>

@unless($isProduction)
    <div class="mb-6" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:12px 16px;color:#1e3a8a">
        <strong>You’re viewing this in development.</strong> A few checks (Debug Mode, Environment, Optimized App)
        are <em>expected</em> to fail here — they only need to pass on the live production site, and will go green automatically once deployed.
    </div>
@endunless

<div class="grid gap-4" style="grid-template-columns:1fr">
    @foreach ($results as $r)
        @php
            $ok = $r['status'] === 'ok';
            $warn = in_array($r['status'], ['warning','skipped']);
            $colour = $ok ? '#10b981' : ($warn ? '#f59e0b' : '#ef4444');
            $label = $ok ? 'PASSING' : ($warn ? 'WARNING' : 'NEEDS ATTENTION');
            $expected = !$ok && $r['dev_expected'] && !$isProduction;
        @endphp
        <div class="card p-0 overflow-hidden" style="border-left:4px solid {{ $colour }}">
            <div class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-lg font-bold flex items-center gap-3">
                        {{ $r['label'] }}
                        <span style="background:{{ $colour }};color:#fff;padding:2px 10px;border-radius:9999px;font-size:11px;font-weight:700;letter-spacing:.03em">{{ $label }}</span>
                        @if($expected)<span class="text-gray text-xs" style="font-weight:400">(expected in dev)</span>@endif
                    </h2>
                    <span class="text-gray font-medium">{{ $r['summary'] }}</span>
                </div>
                @if($r['what'])<p class="text-gray-700 mb-2">{{ $r['what'] }}</p>@endif
                @unless($ok)
                    <p class="text-sm mb-3" style="color:{{ $colour }}">{{ $r['message'] }}</p>
                    @if($r['fix'])
                        <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:6px;padding:10px 12px">
                            <span class="text-xs font-bold text-gray uppercase">How to fix</span>
                            <p class="text-sm text-gray-800 mt-1 mb-0">{{ $r['fix'] }}</p>
                        </div>
                    @endif
                @endunless
            </div>
        </div>
    @endforeach
</div>
