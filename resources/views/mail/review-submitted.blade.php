<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ulasan pelanggan baru</title>
</head>
<body style="margin:0;background:#f8f0df;color:#17251e;font-family:Arial,sans-serif">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr><td align="center" style="padding:28px 14px">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:540px;background:#fffbf2;border-radius:20px;overflow:hidden">
                <tr><td style="padding:26px;background:#17251e;color:#f8f0df;border-bottom:5px solid #b77b3b">
                    <p style="margin:0 0 12px;color:#f6cf40;font:italic bold 22px Georgia,serif">onigirilin</p>
                    <h1 style="margin:0;font-size:26px">Ulasan pelanggan baru</h1>
                </td></tr>
                <tr><td style="padding:26px">
                    <p style="margin:0 0 8px;font-size:18px"><strong>{{ $review->display_name }}</strong></p>
                    <p style="margin:0;color:#a12720"><span aria-hidden="true">{{ str_repeat('★', $review->rating) }}</span> · {{ $review->rating }}/5</p>
                    <blockquote style="margin:20px 0 26px;padding:14px 18px;background:#f8f0df;border-left:4px solid #b77b3b;line-height:1.6;overflow-wrap:anywhere">{!! nl2br(e($review->comment)) !!}</blockquote>
                    <a href="{{ route('admin.reviews.index') }}" style="display:inline-block;padding:13px 22px;border-radius:24px;background:#c93227;color:#fff;text-decoration:none;font-weight:bold">Buka moderasi ulasan</a>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
