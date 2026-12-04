<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ulasan pelanggan baru</title>
</head>

<body style="margin:0;background:#f8f0df;color:#17251e;font-family:Arial,sans-serif">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;mso-hide:all">Ada penilaian {{ $review->rating }}
        dari 5 bintang yang bisa kamu tinjau.</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:28px 14px">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:540px;background:#fffbf2;border-radius:20px;overflow:hidden">
                    <tr>
                        <td style="padding:26px;background:#17251e;color:#f8f0df;border-bottom:5px solid #b77b3b">
                            <img src="https://onigirilin.store/images/onigirilin-email.png" alt="Onigirilin" width="180"
                                height="42"
                                style="display:block;width:180px;height:42px;border:0;color:#f8f0df;font:bold 20px Georgia,serif">
                            <h1 style="margin:20px 0 0;font-size:26px;line-height:1.25">Ada ulasan baru untuk Onigirilin
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px">
                            <p style="margin:0 0 8px;font-size:16px;line-height:1.6;overflow-wrap:anywhere">
                                <strong>{{ $review->display_name }}</strong> memberi <strong>{{ $review->rating }} dari
                                    5 bintang.</strong></p>
                            <p aria-hidden="true" style="margin:0;color:#a12720;font-size:22px;letter-spacing:2px">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
                            <blockquote
                                style="margin:20px 0 26px;padding:14px 18px;background:#f8f0df;border-left:4px solid #b77b3b;line-height:1.6;overflow-wrap:anywhere">
                                {!! nl2br(e($review->comment)) !!}</blockquote>
                            <a href="https://onigirilin.store/admin/reviews"
                                style="display:inline-block;padding:14px 24px;border-radius:24px;background:#c93227;color:#fff;text-decoration:none;font-weight:bold">Tinjau
                                ulasan</a>
                            <p style="margin:18px 0 0;color:#46534b;font-size:13px;line-height:1.6">Ulasan akan tampil
                                di beranda setelah kamu menyetujuinya di panel admin.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>