<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Status Pendaftaran Bidang Diklit</title>
</head>
<body style="margin:0;padding:24px;background-color:#FFF6F8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#151D1F;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;margin:0 auto;background:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #EBD6DA;">
        <tr>
            <td style="padding:24px 28px;background:linear-gradient(135deg,#8A2440,#AC3F5B,#D4637F);color:#FFFFFF;">
                <p style="margin:0 0 6px;font-size:12px;letter-spacing:0.06em;text-transform:uppercase;opacity:0.85;">Bidang Diklit &middot; RSD dr. Soebandi Jember</p>
                <h1 style="margin:0;font-size:20px;font-weight:600;">Pemberitahuan Status Pendaftaran {{ $moduleName }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 28px;">
                <p style="margin:0 0 14px;font-size:14px;line-height:1.6;">
                    Yth. <strong>{{ $applicantName }}</strong>,
                </p>
                <p style="margin:0 0 16px;font-size:14px;line-height:1.6;">
                    Pengajuan pendaftaran <strong>{{ $moduleName }}</strong> Anda dengan kode registrasi
                    <strong style="font-family:monospace;">{{ $registrationCode }}</strong> telah ditinjau oleh admin Bidang Diklit dengan status terbaru:
                </p>

                <div style="margin:0 0 18px;padding:14px 16px;border-radius:8px;background-color:{{ $status === \App\Support\RegistrationStatus::TERVERIFIKASI ? '#ECFDF5' : '#FFF1F2' }};border:1px solid {{ $status === \App\Support\RegistrationStatus::TERVERIFIKASI ? '#A7F3D0' : '#FECDD3' }};">
                    <span style="display:block;font-size:12px;color:#554244;margin-bottom:4px;">Status Pendaftaran</span>
                    <strong style="font-size:16px;color:{{ $status === \App\Support\RegistrationStatus::TERVERIFIKASI ? '#047857' : '#9F1239' }};">{{ $status }}</strong>
                </div>

                @if (!empty($statusNote))
                    <div style="margin:0 0 18px;padding:12px 14px;border-radius:8px;background-color:#F8FAFC;border:1px solid #E2E8F0;">
                        <span style="display:block;font-size:12px;color:#554244;margin-bottom:4px;">Catatan Admin Bidang Diklit</span>
                        <p style="margin:0;font-size:13px;line-height:1.5;color:#151D1F;">{{ $statusNote }}</p>
                    </div>
                @endif

                <p style="margin:0;font-size:13px;line-height:1.6;color:#554244;">
                    Apabila Anda memerlukan informasi lebih lanjut, silakan menghubungi Bidang Diklit RSD dr. Soebandi Jember dengan menyertakan kode registrasi di atas.
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding:16px 28px;background-color:#FFF6F8;font-size:12px;color:#887274;">
                &copy; 2026 Bidang Diklit RSD dr. Soebandi Jember. Email ini dikirim secara otomatis.
            </td>
        </tr>
    </table>
</body>
</html>
