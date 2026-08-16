<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #1f2937; color: white; padding: 16px 24px; border-radius: 8px 8px 0 0; }
        .body { background: #f9fafb; padding: 24px; border: 1px solid #e5e7eb; border-radius: 0 0 8px 8px; }
        .row { margin-bottom: 12px; }
        .label { font-size: 12px; color: #6b7280; text-transform: uppercase; }
        .value { font-size: 14px; font-weight: 600; color: #1f2937; }
        .button { display: inline-block; margin-top: 16px; background: #2563eb; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin:0;">Payment Request — Risk Control Services</h2>
        </div>
        <div class="body">
            <p>A staff member has requested payment for the following booklet entry:</p>

            <div class="row">
                <div class="label">University</div>
                <div class="value">{{ $bookletEntry->university->name }}</div>
            </div>
            <div class="row">
                <div class="label">Session</div>
                <div class="value">{{ $bookletEntry->session }}</div>
            </div>
            <div class="row">
                <div class="label">Convocation</div>
                <div class="value">{{ $bookletEntry->convocation ?? '—' }}</div>
            </div>
            <div class="row">
                <div class="label">Degree Level</div>
                <div class="value">{{ ucfirst($bookletEntry->degree_level ?? '—') }}</div>
            </div>
            <div class="row">
                <div class="label">Vendor</div>
                <div class="value">{{ $bookletEntry->vendor->name }}</div>
            </div>
            <div class="row">
                <div class="label">Requested By</div>
                <div class="value">{{ $bookletEntry->payment->requestedBy->name ?? 'N/A' }}</div>
            </div>
            <div class="row">
                <div class="label">Requested At</div>
                <div class="value">{{ $bookletEntry->payment->requested_at?->format('d M Y, h:i A') }}</div>
            </div>

            <a href="{{ url('/admin/booklets/' . $bookletEntry->id) }}" class="button">View Entry in Admin Portal</a>
        </div>
    </div>
</body>
</html>