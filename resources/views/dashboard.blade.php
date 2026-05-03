@extends('layouts.app')

@section('title', __('messages.dashboard'))

@php
    $chartDoughnutValues = match ($displayCurrency) {
        'USD' => array_column($vendorSegments, 'usd'),
        'IDR' => array_column($vendorSegments, 'idr'),
        default => $rate ? array_column($vendorSegments, 'idr') : array_column($vendorSegments, 'usd'),
    };
    $chartDoughnutCode = match ($displayCurrency) {
        'USD' => 'USD',
        'IDR' => 'IDR',
        default => $rate ? 'IDR' : 'USD',
    };
    $hasVendorChartData = array_sum($chartDoughnutValues) > 0;
@endphp

@push('styles')
<style>
    .dashboard-toolbar { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 16px; }
    .dashboard-toolbar h1 { margin: 0; font-size: 1.35rem; }
    .dashboard-currency-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .dashboard-currency-form label { margin: 0; font-size: 12px; color: #94a3b8; }
    .dashboard-currency-form select { width: auto; max-width: 220px; margin: 0; }
    .dashboard-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 12px; margin-bottom: 12px; }
    .dashboard-span-12 { grid-column: span 12; }
    .dashboard-span-6 { grid-column: span 12; }
    @media (min-width: 768px) {
        .dashboard-span-6 { grid-column: span 6; }
        .dashboard-span-4 { grid-column: span 4; }
    }
    .dashboard-span-4 { grid-column: span 12; }
    @media (min-width: 768px) {
        .dashboard-span-4 { grid-column: span 4; }
    }
    .kpi-card h2 { margin: 0 0 8px; font-size: 14px; font-weight: 600; color: #94a3b8; }
    .kpi-card .kpi-value { font-size: 26px; margin: 0; line-height: 1.2; }
    .chart-card { display: flex; flex-direction: column; }
    .chart-card h2 { margin: 0 0 8px; font-size: 15px; }
    .chart-wrap { position: relative; flex: 1; min-height: 220px; max-height: 280px; }
    body.gui-theme-light .dashboard-toolbar h1 { color: #0f172a; }
</style>
@endpush

@section('content')
    <div class="dashboard-toolbar">
        <h1>{{ __('messages.dashboard') }}</h1>
        <form method="get" action="{{ route('dashboard') }}" class="dashboard-currency-form">
            <label for="display_currency">{{ __('dashboard.display_currency') }}</label>
            <select id="display_currency" name="display_currency" onchange="this.form.submit()">
                <option value="BOTH" @selected($displayCurrency === 'BOTH')>{{ __('dashboard.display_both') }}</option>
                <option value="USD" @selected($displayCurrency === 'USD')>{{ __('dashboard.display_usd') }}</option>
                <option value="IDR" @selected($displayCurrency === 'IDR')>{{ __('dashboard.display_idr') }}</option>
            </select>
        </form>
    </div>

    <div class="dashboard-grid">
        <div class="card dashboard-span-12" style="display:flex;gap:16px;align-items:center;flex-wrap:wrap">
            <div>
                @if ($user->avatar_path)
                    <img src="{{ public_storage_url($user->avatar_path) }}" alt="" width="72" height="72" style="border-radius:50%;object-fit:cover;border:1px solid #334155;max-width:72px;max-height:72px">
                @else
                    <div style="width:72px;height:72px;border-radius:50%;background:#334155;display:flex;align-items:center;justify-content:center;font-size:28px">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                @endif
            </div>
            <div style="flex:1;min-width:200px">
                <h2 style="margin:0 0 4px;font-size:16px">{{ __('dashboard.user_card') }}</h2>
                <p style="margin:0" class="muted">{{ $user->name }}</p>
                <p style="margin:4px 0 0" class="muted">{{ $user->email }}</p>
                @if (filled($systemContactPhone ?? ''))
                    <p style="margin:6px 0 0;font-size:13px" class="muted">{{ __('settings.system.contact_phone') }}: {{ $systemContactPhone }}</p>
                @endif
                @if (filled($systemContactEmail ?? ''))
                    <p style="margin:4px 0 0;font-size:13px" class="muted">{{ __('settings.system.contact_email') }}: <a href="mailto:{{ $systemContactEmail }}">{{ $systemContactEmail }}</a></p>
                @endif
                <p style="margin:8px 0 0"><strong>{{ __('dashboard.roles') }}:</strong> {{ $user->getRoleNames()->implode(', ') ?: '—' }}</p>
                @if ($guiShowAppVersion ?? true)
                    <p style="margin:8px 0 0" class="muted"><strong>{{ __('dashboard.app_version') }}:</strong> {{ $appReleaseInfo->label() }}</p>
                @endif
                @if (filled($systemCredits ?? ''))
                    <p style="margin:10px 0 0;font-size:13px;line-height:1.45;white-space:pre-wrap;color:#94a3b8">{{ $systemCredits }}</p>
                @endif
                <p style="margin:10px 0 0" class="row-actions">
                    <a href="{{ route('settings.profile.edit') }}">{{ __('settings.profile_menu') }}</a>
                </p>
            </div>
        </div>

        @if ($displayCurrency === 'BOTH')
            <div class="card kpi-card dashboard-span-6">
                <h2>{{ __('dashboard.monthly_usd') }}</h2>
                <p class="kpi-value">{{ format_currency($monthlyUsd, 'USD') }}</p>
            </div>
            <div class="card kpi-card dashboard-span-6">
                <h2>{{ __('dashboard.monthly_idr') }}</h2>
                @if ($rate === null)
                    <p class="muted">{{ __('dashboard.no_rate') }}</p>
                @else
                    <p class="muted" style="font-size:12px">{{ __('dashboard.reference_rate', ['rate' => format_decimal_display((string) $rate, 2)]) }}</p>
                    <p class="kpi-value">{{ $monthlyIdr !== null ? format_currency($monthlyIdr, 'IDR') : __('forms.common.none') }}</p>
                @endif
            </div>
        @elseif ($displayCurrency === 'USD')
            <div class="card kpi-card dashboard-span-12">
                <h2>{{ __('dashboard.monthly_primary_usd') }}</h2>
                <p class="kpi-value">{{ format_currency($monthlyUsd, 'USD') }}</p>
                @if ($rate !== null)
                    <p class="muted" style="margin-top:8px;font-size:12px">{{ __('dashboard.reference_rate', ['rate' => format_decimal_display((string) $rate, 2)]) }}</p>
                @endif
            </div>
        @else
            <div class="card kpi-card dashboard-span-12">
                <h2>{{ __('dashboard.monthly_primary_idr') }}</h2>
                @if ($rate === null)
                    <p class="muted">{{ __('dashboard.no_rate') }}</p>
                @else
                    <p class="muted" style="font-size:12px">{{ __('dashboard.reference_rate', ['rate' => format_decimal_display((string) $rate, 2)]) }}</p>
                    <p class="kpi-value">{{ $monthlyIdr !== null ? format_currency($monthlyIdr, 'IDR') : __('forms.common.none') }}</p>
                @endif
            </div>
        @endif

        <div class="card kpi-card dashboard-span-4">
            <h2>{{ __('dashboard.active_services') }}</h2>
            <p class="kpi-value">{{ $activeServices }}</p>
        </div>

        <div class="card dashboard-span-12" style="padding-bottom:8px">
            <h2 style="margin:0 0 4px;font-size:15px">{{ __('dashboard.cashflow_heading') }}</h2>
            <p class="muted" style="margin:0;font-size:12px">{{ __('dashboard.cashflow_hint') }}</p>
        </div>

        <div class="card kpi-card dashboard-span-4">
            <h2>{{ __('dashboard.income_month_idr') }}</h2>
            <p class="kpi-value">{{ format_currency((string) $incomeMonthlyIdr, 'IDR') }}</p>
        </div>
        <div class="card kpi-card dashboard-span-4">
            <h2>{{ __('dashboard.expense_month_idr') }}</h2>
            @if ($expenseMonthlyIdr === null)
                <p class="muted">{{ __('dashboard.no_rate') }}</p>
            @else
                <p class="kpi-value">{{ format_currency((string) $expenseMonthlyIdr, 'IDR') }}</p>
            @endif
        </div>
        <div class="card kpi-card dashboard-span-4">
            <h2>{{ __('dashboard.net_month_idr') }}</h2>
            @if ($netMonthlyIdr === null)
                <p class="muted">{{ __('dashboard.net_requires_expense') }}</p>
            @else
                <p class="kpi-value">{{ format_currency((string) $netMonthlyIdr, 'IDR') }}</p>
            @endif
        </div>

        <div class="card chart-card dashboard-span-12">
            <h2>{{ __('dashboard.chart_cashflow') }}</h2>
            @if (($incomeMonthlyIdr ?? 0) > 0 || ($expenseMonthlyIdr ?? 0) > 0)
                <div class="chart-wrap">
                    <canvas id="chartCashflow" aria-label="{{ __('dashboard.chart_cashflow') }}"></canvas>
                </div>
            @else
                <p class="muted">{{ __('dashboard.chart_cashflow_empty') }}</p>
            @endif
        </div>

        <div class="card chart-card dashboard-span-6">
            <h2>{{ __('dashboard.chart_vendor_share') }}</h2>
            <p class="muted" style="margin:0 0 8px;font-size:12px">{{ __('dashboard.chart_vendor_hint', ['code' => $chartDoughnutCode]) }}</p>
            @if ($hasVendorChartData)
                <div class="chart-wrap">
                    <canvas id="chartVendorShare" aria-label="{{ __('dashboard.chart_vendor_share') }}"></canvas>
                </div>
            @else
                <p class="muted">{{ __('dashboard.chart_empty') }}</p>
            @endif
        </div>

        <div class="card chart-card dashboard-span-6">
            <h2>{{ __('dashboard.chart_monthly_summary') }}</h2>
            @if ($rate !== null && $displayCurrency === 'BOTH')
                <div class="chart-wrap">
                    <canvas id="chartMonthlyBars" aria-label="{{ __('dashboard.chart_monthly_summary') }}"></canvas>
                </div>
            @elseif ($displayCurrency === 'USD')
                <div class="chart-wrap">
                    <canvas id="chartMonthlySingle" aria-label="{{ __('dashboard.chart_monthly_summary') }}"></canvas>
                </div>
            @elseif ($displayCurrency === 'IDR' && $monthlyIdr !== null)
                <div class="chart-wrap">
                    <canvas id="chartMonthlySingleIdr" aria-label="{{ __('dashboard.chart_monthly_summary') }}"></canvas>
                </div>
            @else
                <p class="muted">{{ __('dashboard.chart_needs_rate') }}</p>
            @endif
        </div>
    </div>

    <div class="card" id="section-upcoming">
        <h2 style="margin-top:0">{{ __('dashboard.upcoming') }}</h2>
        <div style="overflow-x:auto">
            <table>
                <thead>
                <tr>
                    <th>{{ __('messages.subscriptions') }}</th>
                    <th>{{ __('messages.vendors') }}</th>
                    <th>{{ __('messages.services') }}</th>
                    <th>{{ __('dashboard.col_next_due') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($upcoming as $sub)
                    <tr>
                        <td>{{ $sub->name }}</td>
                        <td>{{ $sub->vendor?->name }}</td>
                        <td>{{ $sub->service?->name ?? __('forms.common.none') }}</td>
                        <td>{{ $sub->next_due_date?->toDateString() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">{{ __('forms.common.none') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-top:0">{{ __('dashboard.by_vendor') }}</h2>
        <div style="overflow-x:auto">
            <table>
                <thead>
                <tr>
                    <th>{{ __('messages.vendors') }}</th>
                    @if ($displayCurrency === 'BOTH')
                        <th>{{ __('dashboard.usd_per_month') }}</th>
                        <th>{{ __('dashboard.idr_per_month') }}</th>
                    @elseif ($displayCurrency === 'USD')
                        <th>{{ __('dashboard.usd_per_month') }}</th>
                    @else
                        <th>{{ __('dashboard.idr_per_month') }}</th>
                    @endif
                </tr>
                </thead>
                <tbody>
                @forelse ($byVendor as $row)
                    <tr>
                        <td>{{ $row['vendor'] }}</td>
                        @if ($displayCurrency === 'BOTH')
                            <td>{{ format_currency((string) $row['monthly_usd'], 'USD') }}</td>
                            <td>{{ $row['monthly_idr'] !== null ? format_currency((string) $row['monthly_idr'], 'IDR') : '—' }}</td>
                        @elseif ($displayCurrency === 'USD')
                            <td>{{ format_currency((string) $row['monthly_usd'], 'USD') }}</td>
                        @else
                            <td>{{ $row['monthly_idr'] !== null ? format_currency((string) $row['monthly_idr'], 'IDR') : '—' }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $displayCurrency === 'BOTH' ? 3 : 2 }}" class="muted">{{ __('forms.common.none') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-top:0">{{ __('dashboard.reminders') }}</h2>
        <div style="overflow-x:auto">
            <table>
                <thead>
                <tr>
                    <th>{{ __('messages.subscriptions') }}</th>
                    <th>{{ __('messages.vendors') }}</th>
                    <th>{{ __('dashboard.col_reminder_7') }}</th>
                    <th>{{ __('dashboard.col_reminder_3') }}</th>
                    <th>{{ __('dashboard.col_reminder_1') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($reminders as $sub)
                    <tr>
                        <td>{{ $sub->name }}</td>
                        <td>{{ $sub->vendor?->name }}</td>
                        <td>{{ $sub->reminder_due_7 ? '✓' : '' }}</td>
                        <td>{{ $sub->reminder_due_3 ? '✓' : '' }}</td>
                        <td>{{ $sub->reminder_due_1 ? '✓' : '' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">{{ __('forms.common.none') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  var isLight = document.body.classList.contains('gui-theme-light');
  var tickColor = isLight ? '#64748b' : '#94a3b8';
  var gridColor = isLight ? '#e2e8f0' : '#334155';
  var palette = ['#38bdf8', '#a78bfa', '#34d399', '#fbbf24', '#fb7185', '#2dd4bf', '#f472b6', '#818cf8'];

  @if ($hasVendorChartData)
  var vLabels = @json(array_column($vendorSegments, 'label'));
  var vData = @json($chartDoughnutValues);
  var doughnutEl = document.getElementById('chartVendorShare');
  if (doughnutEl && typeof Chart !== 'undefined') {
    new Chart(doughnutEl, {
      type: 'doughnut',
      data: {
        labels: vLabels,
        datasets: [{
          data: vData,
          backgroundColor: palette.slice(0, Math.max(vData.length, 1)),
          borderWidth: 1,
          borderColor: gridColor
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12 } }
        }
      }
    });
  }
  @endif

  @if ($rate !== null && $displayCurrency === 'BOTH')
  var barEl = document.getElementById('chartMonthlyBars');
  if (barEl && typeof Chart !== 'undefined') {
    new Chart(barEl, {
      type: 'bar',
      data: {
        labels: [@json(__('dashboard.chart_label_usd')), @json(__('dashboard.chart_label_idr'))],
        datasets: [{
          label: @json(__('dashboard.chart_monthly_summary')),
          data: [{{ (float) $monthlyUsd }}, {{ $monthlyIdr !== null ? (float) $monthlyIdr : 0 }}],
          backgroundColor: ['#38bdf8', '#34d399'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: { beginAtZero: true, ticks: { color: tickColor }, grid: { color: gridColor } },
          x: { ticks: { color: tickColor }, grid: { display: false } }
        },
        plugins: { legend: { display: false } }
      }
    });
  }
  @endif

  @if ($displayCurrency === 'USD')
  var s1 = document.getElementById('chartMonthlySingle');
  if (s1 && typeof Chart !== 'undefined') {
    new Chart(s1, {
      type: 'bar',
      data: {
        labels: [@json(__('dashboard.chart_label_monthly_total'))],
        datasets: [{ data: [{{ (float) $monthlyUsd }}], backgroundColor: '#38bdf8', borderWidth: 0 }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: { beginAtZero: true, ticks: { color: tickColor }, grid: { color: gridColor } },
          x: { ticks: { color: tickColor }, grid: { display: false } }
        },
        plugins: { legend: { display: false } }
      }
    });
  }
  @endif

  @if ($displayCurrency === 'IDR' && $monthlyIdr !== null)
  var s2 = document.getElementById('chartMonthlySingleIdr');
  if (s2 && typeof Chart !== 'undefined') {
    new Chart(s2, {
      type: 'bar',
      data: {
        labels: [@json(__('dashboard.chart_label_monthly_total'))],
        datasets: [{ data: [{{ (float) $monthlyIdr }}], backgroundColor: '#34d399', borderWidth: 0 }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: { beginAtZero: true, ticks: { color: tickColor }, grid: { color: gridColor } },
          x: { ticks: { color: tickColor }, grid: { display: false } }
        },
        plugins: { legend: { display: false } }
      }
    });
  }
  @endif

  @if (($incomeMonthlyIdr ?? 0) > 0 || ($expenseMonthlyIdr ?? 0) > 0)
  var cf = document.getElementById('chartCashflow');
  if (cf && typeof Chart !== 'undefined') {
    new Chart(cf, {
      type: 'bar',
      data: {
        labels: [@json(__('dashboard.chart_label_expense_idr')), @json(__('dashboard.chart_label_income_idr'))],
        datasets: [{
          label: @json(__('dashboard.chart_cashflow')),
          data: [{{ (float) ($expenseMonthlyIdr ?? 0) }}, {{ (float) ($incomeMonthlyIdr ?? 0) }}],
          backgroundColor: ['#fb7185', '#34d399'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: { beginAtZero: true, ticks: { color: tickColor }, grid: { color: gridColor } },
          x: { ticks: { color: tickColor }, grid: { display: false } }
        },
        plugins: { legend: { display: false } }
      }
    });
  }
  @endif
})();
</script>
@endpush
