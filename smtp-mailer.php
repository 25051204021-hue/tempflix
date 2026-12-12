<?php
if (!function_exists('kirimKodeResetPassword')) {

// Kredensial SMTP dibaca dari environment Apache agar tidak disimpan di source code.
function smtpReadResponse($socket, array $expectedCodes): string {
    $response = '';
    do {
        $line = fgets($socket, 515);
        if ($line === false) {
            throw new RuntimeException('SMTP server tidak mengirim respons yang lengkap.');
        }

        $response .= $line;
        if (strlen($response) > 8192) {
            throw new RuntimeException('Respons SMTP terlalu panjang.');
        }
    } while (isset($line[3]) && $line[3] === '-');

    $code = (int)substr($line, 0, 3);
    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException('SMTP menolak permintaan (' . $code . ').');
    }

    return $response;
}

function smtpWrite($socket, string $data): void {
    $length = strlen($data);
    $written = 0;
    while ($written < $length) {
        $result = fwrite($socket, substr($data, $written));
        if ($result === false || $result === 0) {
            throw new RuntimeException('Tidak dapat mengirim data ke SMTP.');
        }
        $written += $result;
    }
}

function smtpCommand($socket, string $command, array $expectedCodes): string {
    smtpWrite($socket, $command . "\r\n");
    return smtpReadResponse($socket, $expectedCodes);
}

function kirimKodeResetPassword(string $tujuan, string $kode): void {
    $alamatGmail = trim((string)getenv('STREAMFLIX_GMAIL_ADDRESS'));
    $appPassword = preg_replace('/\s+/', '', (string)getenv('STREAMFLIX_GMAIL_APP_PASSWORD'));
    $host = trim((string)(getenv('STREAMFLIX_SMTP_HOST') ?: 'smtp.gmail.com'));
    $port = (int)(getenv('STREAMFLIX_SMTP_PORT') ?: 587);

    if (!filter_var($alamatGmail, FILTER_VALIDATE_EMAIL) || !filter_var($tujuan, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Alamat Gmail pengirim atau alamat penerima tidak valid.');
    }
    if ($appPassword === '' || preg_match('/[\r\n]/', $appPassword)) {
        throw new RuntimeException('Gmail App Password belum dikonfigurasi.');
    }
    if (!preg_match('/^[A-Za-z0-9.-]+$/', $host) || $port < 1 || $port > 65535) {
        throw new RuntimeException('Konfigurasi server SMTP tidak valid.');
    }

    $errno = 0;
    $error = '';
    $socket = stream_socket_client(
        'tcp://' . $host . ':' . $port,
        $errno,
        $error,
        10,
        STREAM_CLIENT_CONNECT
    );
    if ($socket === false) {
        throw new RuntimeException('Tidak dapat terhubung ke server SMTP (' . $errno . ').');
    }

    stream_set_timeout($socket, 10);
    try {
        smtpReadResponse($socket, [220]);
        smtpCommand($socket, 'EHLO tempflix.local', [250]);
        smtpCommand($socket, 'STARTTLS', [220]);

        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            throw new RuntimeException('Koneksi TLS ke server SMTP gagal.');
        }

        smtpCommand($socket, 'EHLO tempflix.local', [250]);
        smtpCommand($socket, 'AUTH LOGIN', [334]);
        smtpCommand($socket, base64_encode($alamatGmail), [334]);
        smtpCommand($socket, base64_encode($appPassword), [235]);
        smtpCommand($socket, 'MAIL FROM:<' . $alamatGmail . '>', [250]);
        smtpCommand($socket, 'RCPT TO:<' . $tujuan . '>', [250, 251]);
        smtpCommand($socket, 'DATA', [354]);

        $body = implode("\r\n", [
            'Kode verifikasi reset sandi TEMPFLIX Anda:',
            '',
            'Kode: ' . $kode,
            '',
            'Kode berlaku selama 10 menit dan hanya dapat digunakan sekali.',
            'Jika Anda tidak meminta reset sandi, abaikan email ini.'
        ]);
        $message = implode("\r\n", [
            'From: TEMPFLIX <' . $alamatGmail . '>',
            'To: <' . $tujuan . '>',
            'Subject: Kode verifikasi reset sandi TEMPFLIX',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
            '',
            $body
        ]);
        $message = preg_replace('/^\./m', '..', $message);
        smtpWrite($socket, $message . "\r\n.\r\n");
        smtpReadResponse($socket, [250]);
        smtpCommand($socket, 'QUIT', [221]);
    } finally {
        fclose($socket);
    }
}
}
