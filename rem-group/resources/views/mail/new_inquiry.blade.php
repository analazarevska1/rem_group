<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>New Inquiry</title></head>
<body style="font-family:sans-serif;color:#222;max-width:600px;margin:0 auto;padding:24px;">
    <h2 style="color:#0B1B33;">New inquiry received</h2>
    <table style="width:100%;border-collapse:collapse;font-size:0.9375rem;">
        <tr><td style="padding:6px 0;color:#666;width:120px;">Name</td><td style="padding:6px 0;"><strong>{{ $inquiry->name }}</strong></td></tr>
        <tr><td style="padding:6px 0;color:#666;">Email</td><td style="padding:6px 0;"><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></td></tr>
        @if($inquiry->phone)
        <tr><td style="padding:6px 0;color:#666;">Phone</td><td style="padding:6px 0;">{{ $inquiry->phone }}</td></tr>
        @endif
        <tr><td style="padding:6px 0;color:#666;">Service</td><td style="padding:6px 0;">{{ $inquiry->service }}</td></tr>
        @if($inquiry->property)
        <tr><td style="padding:6px 0;color:#666;">Property</td><td style="padding:6px 0;">{{ $inquiry->property }}</td></tr>
        @endif
        <tr><td style="padding:6px 0;color:#666;">Date</td><td style="padding:6px 0;">{{ $inquiry->created_at->format('d.m.Y H:i') }}</td></tr>
    </table>
    <hr style="border:none;border-top:1px solid #ddd;margin:16px 0;">
    <p style="white-space:pre-wrap;">{{ $inquiry->message }}</p>
    <hr style="border:none;border-top:1px solid #ddd;margin:16px 0;">
    <p style="font-size:0.8125rem;color:#999;">REM Group · info@rem.mk</p>
</body>
</html>
