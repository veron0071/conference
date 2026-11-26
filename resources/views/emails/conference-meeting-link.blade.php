<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $meetingData['subject'] ?? 'Link Virtual Conference ICSET 2027' }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.6;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f1f5f9; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 620px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #0A2558; padding: 32px 30px; text-align: center; color: #ffffff;">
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
                                1st International Conference on Sustainable Economic Transformation
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 35px 30px;">

                            <!-- Topic Announcement Badge -->
                            <div style="text-align: center; margin-bottom: 25px;">
                                <div style="display: inline-block; background-color: #eff6ff; border: 1px solid #93c5fd; border-radius: 50px; padding: 8px 22px; font-size: 12px; font-weight: 800; color: #1e40af; text-transform: uppercase; letter-spacing: 0.5px;">
                                    📹 Akses Ruang Konferensi Virtual
                                </div>
                            </div>

                            <p style="margin: 0 0 14px; font-size: 14px; color: #475569;">
                                Yth. <strong>{{ $registration->full_name }}</strong>,
                            </p>
                            <p style="margin: 0 0 20px; font-size: 14px; color: #475569; line-height: 1.6;">
                                Panitia <strong>ICSET 2027</strong> menyampaikan tautan resmi ruang konferensi virtual untuk sesi presentasi dan plenary keynote speaker. Harap simpan informasi akses ini dengan baik.
                            </p>

                            <!-- Prominent Meeting Access Box -->
                            <div style="background-color: #f8fafc; border: 2px solid #0D7A5F; border-radius: 16px; padding: 24px; margin-bottom: 25px;">
                                <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; color: #0D7A5F; margin-bottom: 8px;">
                                    {{ $meetingData['platform'] ?? 'Virtual Meeting Room' }}
                                </div>
                                <div style="font-size: 18px; font-weight: 900; color: #0A2558; margin-bottom: 16px;">
                                    {{ $meetingData['subject'] ?? 'Sesi Konferensi ICSET 2027' }}
                                </div>

                                <!-- Big Join Button -->
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 16px;">
                                    <tr>
                                        <td align="center">
                                            <a href="{{ $meetingData['meeting_url'] }}" target="_blank" style="display: block; background-color: #0D7A5F; color: #ffffff; font-size: 14px; font-weight: 800; text-decoration: none; padding: 14px 24px; border-radius: 12px; box-shadow: 0 4px 12px rgba(13, 122, 95, 0.3); text-align: center;">
                                                🚀 Klik Di Sini untuk Masuk ke Ruang Meeting &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                </table>

                                <!-- Meeting Credentials Table -->
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 12px; background-color: #ffffff; border-radius: 10px; padding: 12px 16px; border: 1px solid #e2e8f0;">
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; width: 35%;">Platform:</td>
                                        <td style="padding: 6px 0; font-weight: 800; color: #0A2558;">{{ $meetingData['platform'] }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Tautan Langsung:</td>
                                        <td style="padding: 6px 0; word-break: break-all;">
                                            <a href="{{ $meetingData['meeting_url'] }}" target="_blank" style="color: #0D7A5F; font-weight: 700; text-decoration: underline;">
                                                {{ $meetingData['meeting_url'] }}
                                            </a>
                                        </td>
                                    </tr>
                                    @if(!empty($meetingData['meeting_id']))
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b;">Meeting ID:</td>
                                        <td style="padding: 6px 0; font-weight: 800; font-family: monospace; color: #1e293b; font-size: 13px;">{{ $meetingData['meeting_id'] }}</td>
                                    </tr>
                                    @endif
                                    @if(!empty($meetingData['passcode']))
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b;">Passcode / PIN:</td>
                                        <td style="padding: 6px 0; font-weight: 800; font-family: monospace; color: #1e293b; font-size: 13px;">{{ $meetingData['passcode'] }}</td>
                                    </tr>
                                    @endif
                                    @if(!empty($meetingData['meeting_date']))
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b;">Tanggal:</td>
                                        <td style="padding: 6px 0; font-weight: 700; color: #1e293b;">{{ $meetingData['meeting_date'] }}</td>
                                    </tr>
                                    @endif
                                    @if(!empty($meetingData['meeting_time']))
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b;">Waktu:</td>
                                        <td style="padding: 6px 0; font-weight: 700; color: #1e293b;">{{ $meetingData['meeting_time'] }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>

                            @if(!empty($meetingData['additional_notes']))
                            <!-- Additional Announcement -->
                            <div style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 16px; margin-bottom: 25px;">
                                <div style="font-size: 12px; font-weight: 800; color: #92400e; margin-bottom: 6px;">
                                    📢 Catatan Penting Panitia:
                                </div>
                                <div style="font-size: 13px; color: #78350f; line-height: 1.5; white-space: pre-line;">
                                    {{ $meetingData['additional_notes'] }}
                                </div>
                            </div>
                            @endif

                            <!-- Participant Identity Card -->
                            <h3 style="margin: 0 0 10px; font-size: 13px; font-weight: 800; color: #0A2558; text-transform: uppercase; letter-spacing: 0.5px;">
                                Identitas Peserta Terdaftar
                            </h3>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 25px; font-size: 12px; background-color: #f8fafc; border-radius: 12px; padding: 14px 18px; border: 1px solid #e2e8f0;">
                                <tr>
                                    <td style="padding: 4px 0; color: #64748b; width: 38%;">Kode Registrasi:</td>
                                    <td style="padding: 4px 0; font-weight: 800; font-family: monospace; color: #0A2558;">{{ $registration->reg_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 4px 0; color: #64748b;">Nama Peserta:</td>
                                    <td style="padding: 4px 0; font-weight: 700; color: #1e293b;">{{ $registration->full_name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 4px 0; color: #64748b;">Kategori / Moda:</td>
                                    <td style="padding: 4px 0; font-weight: 600; color: #0D7A5F;">{{ $registration->category }} ({{ strtoupper($registration->attendance_type) }})</td>
                                </tr>
                                @if($registration->track)
                                <tr>
                                    <td style="padding: 4px 0; color: #64748b;">Track Konferensi:</td>
                                    <td style="padding: 4px 0; font-weight: 600; color: #1e293b;">{{ $registration->track->code }}: {{ $registration->track->title }}</td>
                                </tr>
                                @endif
                            </table>

                            <!-- Guidelines -->
                            <div style="background-color: #f1f5f9; border-radius: 12px; padding: 16px; margin-bottom: 25px; font-size: 12px; color: #475569;">
                                <div style="font-weight: 800; color: #0A2558; margin-bottom: 8px;">
                                    📋 Tata Tertib & Panduan Ruang Virtual:
                                </div>
                                <ol style="margin: 0; padding-left: 20px; line-height: 1.6;">
                                    <li>Gunakan format nama akun Zoom/Meet: <strong>[{{ $registration->reg_number }}] - Nama Lengkap</strong> untuk kemudahan presensi panitia.</li>
                                    <li>Mohon bergabung 15 menit sebelum acara dimulai guna memastikan audio dan video berfungsi dengan baik.</li>
                                    <li>Pastikan mikrofon dalam posisi <em>Mute</em> selama keynote speaker dan presentasi berlangsung.</li>
                                    <li>Sesi tanya jawab dipandu oleh moderator via fitur <em>Raise Hand</em> atau kolom obrolan (Chat Box).</li>
                                </ol>
                            </div>

                            <!-- Helpdesk Contact -->
                            <div style="border-top: 1px solid #e2e8f0; padding-top: 20px; font-size: 12px; color: #64748b; line-height: 1.5;">
                                <p style="margin: 0 0 4px; font-weight: 700; color: #0A2558;">Sekretariat & Bantuan Teknis ICSET 2027:</p>
                                <p style="margin: 0 0 2px;">• WhatsApp Hotline: <a href="https://wa.me/6282221119279" style="color: #0D7A5F; text-decoration: none; font-weight: 700;">+62 822-2111-9279 (Dr. Fadjar)</a></p>
                                <p style="margin: 0 0 2px;">• WhatsApp Hotline: <a href="https://wa.me/6288740032978" style="color: #0D7A5F; text-decoration: none; font-weight: 700;">+62 887-4003-2978 (M. Alfarizi)</a></p>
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
