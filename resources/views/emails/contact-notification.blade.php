<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kontak Baru - Portfolio Arya</title>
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
                            <h2 style="margin-top:0; color:#e50914;">Ada kontak baru masuk!</h2>
                            <p><strong>Nama:</strong> {{ $contact->name }}</p>
                            <p><strong>Email:</strong> {{ $contact->email }}</p>
                            <p><strong>No Telepon:</strong> {{ $contact->phone }}</p>
                            <p><strong>Perusahaan:</strong> {{ $contact->company ?? '-' }}</p>
                            <p><strong>Pesan:</strong> {{ $contact->subject }}</p>
                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td align="center" style="background:#111; padding:15px; font-size:12px; color:#777;">
                            © {{ date('Y') }} Portfolio Arya. All rights reserved.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
