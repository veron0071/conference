<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Terverifikasi - ICSET 2027</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.6;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f1f5f9; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #0D7A5F; padding: 30px; text-align: center; color: #ffffff;">
                            <div style="background-color: #ffffff; border-radius: 12px; padding: 6px 14px; display: inline-block; margin-bottom: 12px;">
                                <img src="{{ asset('images/logo-icset.png') }}" alt="ICSET 2027 Logo" style="height: 38px; width: auto; vertical-align: middle;">
                            </div>
                            <div style="font-size: 11px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: #FEF3C7; margin-bottom: 6px;">
                                UNIVERSITAS WAHID HASYIM • FEB
                            </div>
                            <h1 style="margin: 0; font-size: 24px; font-weight: 900; color: #ffffff; letter-spacing: 0.5px;">
                                ICSET 2027
                            </h1>
                            <p style="margin: 6px 0 0; font-size: 12px; color: #d1fae5;">
                                The 1st International Conference on Sustainable Economic Transformation
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 35px 30px;">
                            
                            <!-- Success Badge -->
                            <div style="text-align: center; margin-bottom: 25px;">
                                <div style="display: inline-block; background-color: #ecfdf5; border: 2px solid #10b981; border-radius: 50px; padding: 8px 24px; font-size: 13px; font-weight: 800; color: #047857;">
                                    ✅ PEMBAYARAN TELAH TERVERIFIKASI
                                </div>
                            </div>

                            <p style="margin: 0 0 16px; font-size: 14px; color: #475569;">
                                Yth. <strong>{{ $registration->full_name }}</strong>,
                            </p>
                            <p style="margin: 0 0 20px; font-size: 14px; color: #475569; line-height: 1.6;">
                                Selamat! Panitia <strong>ICSET 2027</strong> telah berhasil memvalidasi dan memverifikasi pembayaran pendaftaran Anda. Partisipasi Anda telah <strong>resmi terkonfirmasi</strong>.
                            </p>

                            <!-- Summary Card -->
                            <div style="background-color: #f8fafc; border-radius: 14px; padding: 20px; border: 1px solid #e2e8f0; margin-bottom: 25px;">
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px;">
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; width: 42%;">Kode Registrasi:</td>
                                        <td style="padding: 6px 0; font-weight: 800; font-family: monospace; color: #0A2558;">{{ $registration->reg_number }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b;">Status Pembayaran:</td>
                                        <td style="padding: 6px 0; font-weight: 800; color: #0D7A5F;">VERIFIED (LUNAS)</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b;">Kategori / Tier:</td>
                                        <td style="padding: 6px 0; font-weight: 700; color: #1e293b;">{{ $registration->category }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b;">Moda Kehadiran:</td>
                                        <td style="padding: 6px 0; font-weight: 700; color: #0A2558; text-transform: uppercase;">{{ $registration->attendance_type }}</td>
                                    </tr>
                                    @if($registration->track)
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b;">Track Konferensi:</td>
                                        <td style="padding: 6px 0; font-weight: 600; color: #1e293b;">{{ $registration->track->code }}: {{ $registration->track->title }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>

                            <!-- Next Steps Box -->
                            <div style="background-color: #f0fdf4; border: 1px solid #86efac; border-radius: 14px; padding: 20px; margin-bottom: 25px;">
                                <div style="font-size: 13px; font-weight: 800; color: #166534; margin-bottom: 8px;">
                                    📌 Langkah Selanjutnya & Agenda Konferensi
                                </div>
                                <ul style="margin: 0; padding-left: 18px; font-size: 12px; color: #15803d; line-height: 1.6;">
                                    <li><strong>Jadwal Konferensi:</strong> 3 – 4 Agustus 2027 di Auditorium CBT, Kampus 2 UNWAHAS Semarang & Online.</li>
                                    <li><strong>Conference Kit & ID Card:</strong> Bagi peserta onsite dapat diambil pada meja registrasi hari pertama mulai pukul 07.30 WIB.</li>
                                    <li><strong>Link Virtual Room:</strong> Bagi peserta online, tautan Zoom / Live Meeting resmi akan dikirimkan H-3 sebelum pelaksanaan konferensi.</li>
                                    <li><strong>Sertifikat:</strong> E-Certificate resmi bertaraf internasional akan diterbitkan setelah sesi konferensi selesai.</li>
                                </ul>
                            </div>

                            <!-- Button Action -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('registration.check', ['query' => $registration->reg_number]) }}" target="_blank" style="display: inline-block; background-color: #0D7A5F; color: #ffffff; font-size: 13px; font-weight: 800; text-decoration: none; padding: 14px 28px; border-radius: 30px; box-shadow: 0 4px 12px rgba(13, 122, 95, 0.25);">
                                            📄 Unduh Bukti Konfirmasi / Invoice Resmi
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Helpdesk Contact -->
                            <div style="border-top: 1px solid #e2e8f0; padding-top: 20px; font-size: 12px; color: #64748b; line-height: 1.5;">
                                <p style="margin: 0 0 4px; font-weight: 700; color: #0A2558;">Sekretariat ICSET 2027 FEB UNWAHAS:</p>
                                <p style="margin: 0 0 2px;">• WhatsApp: <a href="https://wa.me/6282221119279" style="color: #0D7A5F; text-decoration: none; font-weight: 700;">+62 822-2111-9279 (Dr. Fadjar)</a></p>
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
