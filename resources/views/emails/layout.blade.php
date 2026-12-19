@php $site = \App\Support\Site::all(); @endphp
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title')</title></head>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;color:#1b222c;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:24px 12px;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e6e9ef;">
<tr><td style="background:#0b0f14;padding:22px 28px;border-bottom:4px solid #f5b301;">
    <span style="font-size:20px;font-weight:bold;color:#ffffff;letter-spacing:.5px;">ISP <span style="color:#f5b301;">Technologies</span> SA</span>
    <div style="font-size:11px;color:#98a1b1;margin-top:3px;letter-spacing:1px;text-transform:uppercase;">{{ $site['tagline'] }}</div>
</td></tr>
<tr><td style="padding:28px;font-size:14px;line-height:1.6;">
    <h1 style="margin:0 0 14px;font-size:20px;color:#0b0f14;">@yield('title')</h1>
    @yield('body')
</td></tr>
<tr><td style="background:#f4f6f9;padding:18px 28px;font-size:12px;color:#6b7587;line-height:1.6;">
    {{ $site['address'] }}<br>
    Tel {{ $site['phone'] }} &middot; <a href="mailto:{{ $site['email'] }}" style="color:#c98a00;">{{ $site['email'] }}</a> &middot; <a href="{{ url('/') }}" style="color:#c98a00;">{{ parse_url(url('/'), PHP_URL_HOST) }}</a>
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
