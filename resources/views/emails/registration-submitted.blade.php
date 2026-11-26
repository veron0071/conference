<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pendaftaran ICSET 2027</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.6;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f1f5f9; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #0A2558; padding: 30px; text-align: center; color: #ffffff;">
                            <div style="background-color: #ffffff; border-radius: 12px; padding: 6px 14px; display: inline-block; margin-bottom: 12px;">
                                <img src="{{ asset('images/logo-icset.png') }}" alt="ICSET 2027 Logo" style="height: 38px; width: auto; vertical-align: middle;">
                            </div>
                            <div style="font-size: 11px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: #F59E0B; margin-bottom: 6px;">
                                UNIVERSITAS WAHID HASYIM • FEB
                            </div>
                            <h1 style="margin: 0; font-size: 24px; font-weight: 900; color: #ffffff; letter-spacing: 0.5px;">
                                ICSET 2027
                            </h1>
                            <p style="margin: 6px 0 0; font-size: 12px; color: #cbd5e1;">
                                The 1st International Conference on Sustainable Economic Transformation
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 35px 30px;">
                            <h2 style="margin: 0 0 12px; font-size: 18px; color: #0A2558; font-weight: 800;">
                                Konfirmasi Pendaftaran Peserta / Author
                            </h2>
                            <p style="margin: 0 0 20px; font-size: 14px; color: #475569;">
                                Yth. <strong>{{ $registration->full_name }}</strong>,
                            </p>
                            <p style="margin: 0 0 25px; font-size: 14px; color: #475569; line-height: 1.6;">
                                Terima kasih telah mendaftarkan diri pada konferensi internasional <strong>ICSET 2027</strong>. Formulir pendaftaran Anda telah berhasil kami terima dalam sistem.
                            </p>

                            <!-- Registration Code Card -->
                            <div style="background-color: #f8fafc; border: 2px dashed #0D7A5F; border-radius: 14px; padding: 20px; text-align: center; margin-bottom: 25px;">
                                <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; color: #64748b; margin-bottom: 4px;">
                                    KODE REGISTRASI RESMI ANDA
                                </div>
                                <div style="font-size: 26px; font-weight: 900; font-family: monospace; color: #0A2558; letter-spacing: 2px;">
                                    {{ $registration->reg_number }}
                                </div>
                                <div style="font-size: 11px; color: #0D7A5F; font-weight: 700; margin-top: 6px;">
                                    Simpan kode ini untuk pengecekan status & verifikasi bukti transfer
                                </div>
                            </div>

                            <!-- Details Table -->
                            <h3 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0A2558; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #f1f5f9; padding-bottom: 6px;">
                                Rincian Data Pendaftaran
                            </h3>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 25px; font-size: 13px;">
                                <tr>
                                    <td style="padding: 8px 0; color: #64748b; width: 40%;">Nama Lengkap:</td>
                                    <td style="padding: 8px 0; font-weight: 700; color: #1e293b;">{{ $registration->full_name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #64748b;">Institusi / Afiliasi:</td>
                                    <td style="padding: 8px 0; font-weight: 600; color: #1e293b;">{{ $registration->institution }} ({{ $registration->country }})</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #64748b;">Kategori / Tier:</td>
                                    <td style="padding: 8px 0; font-weight: 700; color: #0D7A5F;">{{ $registration->category }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #64748b;">Moda Kehadiran:</td>
                                    <td style="padding: 8px 0; font-weight: 700; color: #0A2558; text-transform: uppercase;">{{ $registration->attendance_type }}</td>
                                </tr>
                                @if($registration->track)
                                <tr>
                                    <td style="padding: 8px 0; color: #64748b;">Pilihan Track:</td>
                                    <td style="padding: 8px 0; font-weight: 600; color: #1e293b;">{{ $registration->track->code }}: {{ $registration->track->title }}</td>
                                </tr>
                                @endif
                                @if($registration->paper_title)
                                <tr>
                                    <td style="padding: 8px 0; color: #64748b; vertical-align: top;">Judul Paper:</td>
                                    <td style="padding: 8px 0; font-weight: 600; color: #1e293b; font-style: italic;">“{{ $registration->paper_title }}”</td>
                                </tr>
                                @endif
                            </table>

                            <!-- Payment Box -->
                            <div style="background-color: #ecfdf5; border-radius: 14px; border: 1px solid #a7f3d0; padding: 20px; margin-bottom: 25px;">
                                <div style="font-size: 13px; font-weight: 800; color: #065f46; margin-bottom: 8px;">
                                    💳 Petunjuk Pembayaran Registrasi
                                </div>
                                <p style="margin: 0 0 12px; font-size: 12px; color: #047857; line-height: 1.5;">
                                    Silakan lakukan transfer pembayaran biaya pendaftaran sesuai kategori Anda ke rekening resmi panitia:
                                </p>
                                <div style="background-color: #ffffff; padding: 12px 16px; border-radius: 10px; border: 1px solid #a7f3d0; margin-bottom: 10px;">
                                    <div style="font-size: 13px; font-weight: 800; color: #0A2558;">
                                        Bank: {{ $conference['bank_name'] ?? 'Bank Syariah Indonesia (BSI)' }}
                                    </div>
                                    <div style="font-size: 14px; font-weight: 800; color: #0D7A5F; margin-top: 2px;">
                                        Rekening: {{ $conference['bank_account'] ?? 'Panitia ICSET FEB UNWAHAS' }}
                                    </div>
                                </div>
                                <p style="margin: 0; font-size: 11px; color: #065f46;">
                                    ⚠️ <strong>PENTING:</strong> Cantumkan Kode Registrasi (<strong>{{ $registration->reg_number }}</strong>) pada berita transfer agar sistem dapat memvalidasi pembayaran Anda secara otomatis.
                                </p>
                            </div>

                            <!-- Button Action -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('registration.check', ['query' => $registration->reg_number]) }}" target="_blank" style="display: inline-block; background-color: #0A2558; color: #ffffff; font-size: 13px; font-weight: 800; text-decoration: none; padding: 14px 28px; border-radius: 30px; box-shadow: 0 4px 12px rgba(10, 37, 88, 0.25);">
                                            🔍 Cek Status Pendaftaran Online & Upload Bukti
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Helpdesk Contact -->
                            <div style="border-top: 1px solid #e2e8f0; padding-top: 20px; font-size: 12px; color: #64748b; line-height: 1.5;">
                                <p style="margin: 0 0 4px; font-weight: 700; color: #0A2558;">Butuh bantuan atau pertanyaan?</p>
                                <p style="margin: 0 0 2px;">• WhatsApp Sekretariat: <a href="https://wa.me/6282221119279" style="color: #0D7A5F; text-decoration: none; font-weight: 700;">+62 822-2111-9279 (Dr. Fadjar)</a></p>
                                <p style="margin: 0 0 2px;">• WhatsApp Sekretariat: <a href="https://wa.me/6288740032978" style="color: #0D7A5F; text-decoration: none; font-weight: 700;">+62 887-4003-2978 (M. Alfarizi)</a></p>
                                <p style="margin: 0;">• Email: <a href="mailto:{{ $conference['email'] ?? 'icset@unwahas.ac.id' }}" style="color: #0D7A5F; text-decoration: none; font-weight: 700;">{{ $conference['email'] ?? 'icset@unwahas.ac.id' }}</a></p>
                            </div>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 11px; color: #94a3b8;">
                            <p style="margin: 0 0 4px;">
                                © 2026 - 2027 Panitia ICSET • Fakultas Ekonomi dan Bisnis • Universitas Wahid Hasyim
                            </p>
                            <p style="margin: 0;">
                                Kampus 2 UNWAHAS, Jl. Raya Manyaran-Gunungpati, Semarang, Jawa Tengah, Indonesia.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
