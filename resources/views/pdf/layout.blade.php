{{-- Shared shell of the printable A4 reports, rendered by dompdf (tables + CSS 2.1: no flexbox/grid). --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>{{ $certificate->code }} · {{ $title }}</title>
  <style>
    @page { margin: 36px 42px 70px; }
    * { box-sizing: border-box; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 10.5px; color: #1f2328; line-height: 1.45; margin: 0; }
    h1, h2 { font-family: "DejaVu Serif", serif; font-weight: bold; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    td { vertical-align: top; padding: 0; }

    .muted { color: #6b7280; }
    .label { font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.8px; color: #6b7280; }
    .crimson { color: #b91c1c; }

    .header td { vertical-align: middle; }
    .rule { height: 3px; background: #b91c1c; margin: 14px 0 22px; }

    .badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 9px; font-weight: bold; }
    .badge-ok { background: #ecfdf5; color: #047857; }
    .badge-revoked { background: #fef2f2; color: #b91c1c; }

    .card { border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px 18px; margin-bottom: 14px; }
    .card h2 { font-size: 14px; margin-bottom: 12px; }

    .facts td { width: 25%; padding-right: 10px; }
    .facts .value { font-size: 12px; font-weight: bold; margin-top: 3px; }

    .avatar { width: 54px; height: 54px; border-radius: 27px; }
    .initials { width: 54px; height: 54px; border-radius: 27px; background: #b91c1c; color: #fff; font-size: 18px; font-weight: bold; text-align: center; line-height: 54px; }
    .contact td { padding: 3px 0; }
    .contact td.key { width: 70px; color: #6b7280; }

    .bar-row td { padding: 5px 0; vertical-align: middle; }
    .bar-label { width: 150px; }
    .bar-value { width: 115px; white-space: nowrap; text-align: right; font-weight: bold; }
    .bar-track { height: 7px; background: #f3f4f6; border-radius: 4px; }
    .bar-fill { height: 7px; background: #b91c1c; border-radius: 4px; }

    .scores { margin-top: 12px; }
    .scores td { padding: 0 4px; }
    .score { border-radius: 8px; background: #f9fafb; padding: 10px 6px; text-align: center; }
    .score .num { font-size: 17px; font-weight: bold; margin-top: 2px; }
    .score-grade { color: #fff; }
    .score-grade .label { color: #fff; }

    .quote { border-left: 3px solid #b91c1c; padding: 2px 0 2px 12px; font-size: 11px; color: #374151; }

    .footer { position: fixed; bottom: -48px; left: 0; right: 0; border-top: 1px solid #e5e7eb; padding-top: 8px; font-size: 8.5px; color: #6b7280; }
    .footer td { vertical-align: middle; }

    .result { display: inline-block; padding: 8px 16px; border-radius: 8px; color: #fff; font-size: 17px; font-weight: bold; }
    .block { margin-bottom: 11px; page-break-inside: avoid; }
    .question { font-weight: bold; margin-bottom: 3px; }
    .line { padding-left: 12px; }
    .wrong { color: #b91c1c; }
    .right { color: #047857; }
  </style>
</head>
<body>

  <div class="footer">
    <table>
      <tr>
        <td>Verify online: <span class="crimson">{{ route('certificates.show', $certificate->code) }}</span></td>
        <td style="text-align: right">{{ config('academy.name') }} · Generated {{ now()->format('d M Y, H:i') }}</td>
      </tr>
    </table>
  </div>

  {{-- Header --}}
  <table class="header">
    <tr>
      <td><img src="{{ $logoPath }}" alt="{{ config('academy.name') }}" style="height: 42px" /></td>
      <td style="text-align: right">
        <div class="label crimson" style="font-weight: bold">{{ $title }}</div>
        <div class="muted" style="margin-top: 2px">Certificate {{ $certificate->code }}</div>
      </td>
    </tr>
  </table>
  <div class="rule"></div>

  @yield('content')

</body>
</html>
