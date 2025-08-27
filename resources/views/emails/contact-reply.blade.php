<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Auto Reply - Portfolio Arya</title>
</head>

<body style="margin:0; padding:0; background-color:#111; font-family: Arial, sans-serif; color:#fff;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color:#111; padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" border="0" cellspacing="0" cellpadding="0"
                    style="background:#1a1a1a; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.6);">

                    <!-- HEADER -->
                    <tr>
                        <td align="center" style="background:#e50914; padding:20px;">

                            <h1 style="margin:0; color:#fff; font-size:20px; letter-spacing:1px;">
                                🚀 PORTFOLIO ARYA
                            </h1>
                        </td>
                    </tr>

                    <!-- BODY -->
                    <tr>
                        <td style="padding:30px; color:#eee; font-size:15px; line-height:1.6;">
                            <h2 style="margin-top:0; color:#e50914;">Hallo,</h2>
                            <p>Terima kasih telah menghubungi <strong>Arya Rizqi</strong>. Saya sudah menerima pesan
                                Anda
                                dengan detail berikut:</p>

                            <p><strong>Nama:</strong> {{ $contact->name }}</p>
                            <p><strong>Email:</strong> {{ $contact->email }}</p>
                            <p><strong>Phone:</strong> {{ $contact->phone }}</p>
                            <p><strong>Company:</strong> {{ $contact->company ?? '-' }}</p>
                            <p><strong>Subject:</strong> {{ $contact->subject }}</p>

                            <p>Saya, Arya Rizqi, akan segera menghubungi Anda melalui email atau
                                nomor telepon yang telah Anda berikan.</p>

                            <br>
                            <p>Salam hangat,</p>
                            <p style="font-size:16px; font-weight:bold; color:#e50914;">Arya Rizqi</p>
                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td align="center" style="background:#111; padding:15px; font-size:12px; color:#777;">
                            Email ini dikirim otomatis oleh sistem Portfolio Arya.<br>
                            © {{ date('Y') }} Portfolio Arya. All rights reserved.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
