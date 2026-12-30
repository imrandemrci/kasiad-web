<?php
/**
 * VakıfBank Güvenli Ortak Ödeme (Common Payment - PTKN) Entegrasyon Sınıfı
 *
 * Akış:
 * 1. Sunucudan VakıfBank RegisterTransaction / CreateToken servisine işlem kaydı gönderilir.
 * 2. VakıfBank tek kullanımlık PaymentToken (PTKN) üretir.
 * 3. Kullanıcı https://guvenliodeme.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN={TOKEN}
 *    adresine yönlendirilir; kart bilgileri ve 3D Secure SMS onayı doğrudan banka ekranında alınır.
 * 4. İşlem bitince VakıfBank kullanıcıyı SuccessURL / FailURL adresine döndürür ve sunucudan
 *    VposTransaction sorgusu ile sonuç doğrulanır.
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

class VakifBankPos
{
    private string $mode;
    private string $apiType;
    private string $merchantId;
    private string $terminalId;
    private string $password;

    public function __construct()
    {
        $this->mode = get_setting('vakifbank_mode', 'demo'); // 'demo', 'test', 'live'
        $this->apiType = get_setting('vakifbank_api_type', 'common_payment'); // 'common_payment' | 'apigateway'
        $this->merchantId = trim(get_setting('vakifbank_merchant_id', ''));
        $this->terminalId = trim(get_setting('vakifbank_terminal_id', ''));
        $this->password = trim(get_setting('vakifbank_password', ''));
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    /**
     * UUID v4 biçiminde örnek token (Demo simülasyon modu için)
     */
    private static function generateUuidV4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Ödeme işlemini VakıfBank Ortak Ödeme servisine kaydeder ve yönlendirme URL'si + PTKN döner.
     *
     * @param array{
     *   order_id: string,
     *   amount: float|string,
     *   description?: string,
     *   email?: string,
     *   phone?: string,
     *   ip?: string,
     *   success_url: string,
     *   fail_url: string
     * } $order
     * @return array{ok: bool, ptkn?: string, redirect_url?: string, error?: string, raw?: string}
     */
    public function initiateCommonPayment(array $order): array
    {
        // Demo / Simülasyon Modu (Canlı POS bilgileri girilmeden tüm akışı test edebilmek için)
        if ($this->mode === 'demo') {
            $ptkn = self::generateUuidV4();
            return [
                'ok' => true,
                'ptkn' => $ptkn,
                'redirect_url' => url('odeme-demo-banka.php?PTKN=' . urlencode($ptkn)),
            ];
        }

        if ($this->merchantId === '' || $this->terminalId === '' || $this->password === '') {
            return [
                'ok' => false,
                'error' => 'VakıfBank Sanal POS API bilgileri (Üye İşyeri No, Terminal No, Şifre) henüz tanımlanmamış. Yönetim Panelinden POS Ayarlarını kontrol edin.',
            ];
        }

        $formattedAmount = number_format((float)$order['amount'], 2, '.', '');
        $isLive = ($this->mode === 'live');

        if ($this->apiType === 'apigateway') {
            $apiUrl = $isLive
                ? get_setting('vakifbank_gateway_live_url', 'https://inbound.apigateway.vakifbank.com.tr/commonPayment/CreateToken')
                : get_setting('vakifbank_gateway_test_url', 'https://inbound.apigatewaytest.vakifbank.com.tr:8443/commonPayment/CreateToken');

            $postFields = [
                'HostMerchantID' => $this->merchantId,
                'HostTerminalId' => $this->terminalId,
                'MerchantPassword' => $this->password,
                'Amount' => $formattedAmount,
                'AmountCode' => '949',
                'TransactionType' => 'Sale',
                'IsSecure' => 'true',
                'OrderId' => $order['order_id'],
                'OrderDescription' => mb_substr((string)($order['description'] ?? 'KASIAD Aidat Odemesi'), 0, 120),
                'CustomerEmail' => (string)($order['email'] ?? ''),
                'CustomerPhone' => preg_replace('/\D+/', '', (string)($order['phone'] ?? '')),
                'SuccessUrl' => $order['success_url'],
                'FailUrl' => $order['fail_url'],
                'Language' => '1',
            ];
        } else {
            // PayFlex Ortak Ödeme (CommonPayment/api/RegisterTransaction -> SecurePayment?PTKN=...)
            $apiUrl = $isLive
                ? get_setting('vakifbank_live_register_url', 'https://cpweb.vakifbank.com.tr/CommonPayment/api/RegisterTransaction')
                : get_setting('vakifbank_test_register_url', 'https://cptest.vakifbank.com.tr/CommonPayment/api/RegisterTransaction');

            $postFields = [
                'HostMerchantId' => $this->merchantId,
                'MerchantPassword' => $this->password,
                'HostTerminalId' => $this->terminalId,
                'TransactionId' => $order['order_id'],
                'OrderId' => $order['order_id'],
                'OrderDescription' => mb_substr((string)($order['description'] ?? 'KASIAD Aidat Odemesi'), 0, 120),
                'Amount' => $formattedAmount,
                'AmountCode' => '949',
                'TransactionType' => 'Sale',
                'IsSecure' => 'true',
                'ClientIp' => (string)($order['ip'] ?? ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1')),
                'SuccessURL' => $order['success_url'],
                'FailureURL' => $order['fail_url'],
            ];
        }

        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($postFields),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json, application/xml, text/xml',
            ],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => $isLive,
        ]);

        $rawResponse = curl_exec($ch);
        $curlErr = curl_error($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if (PHP_VERSION_ID < 80000) {
            curl_close($ch);
        }

        if ($rawResponse === false || $curlErr !== '') {
            return [
                'ok' => false,
                'error' => 'VakıfBank servisine bağlanılamadı: ' . $curlErr,
            ];
        }

        $parsed = $this->parseTokenResponse((string)$rawResponse);
        if (!empty($parsed['ptkn'])) {
            $ptkn = $parsed['ptkn'];
            $secureBase = $isLive
                ? get_setting('vakifbank_live_secure_url', 'https://guvenliodeme.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN=')
                : get_setting('vakifbank_test_secure_url', 'https://cptest.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN=');

            $redirectUrl = !empty($parsed['common_payment_url'])
                ? $parsed['common_payment_url'] . (str_contains($parsed['common_payment_url'], '?') ? '&' : '?') . 'PTKN=' . urlencode($ptkn)
                : $secureBase . urlencode($ptkn);

            // Eğer bankadan dönen CommonPaymentUrl zaten PTKN içeriyorsa doğrudan onu kullan
            if (!empty($parsed['common_payment_url']) && stripos($parsed['common_payment_url'], 'ptkn=') !== false) {
                $redirectUrl = $parsed['common_payment_url'];
            }

            return [
                'ok' => true,
                'ptkn' => $ptkn,
                'redirect_url' => $redirectUrl,
                'raw' => (string)$rawResponse,
            ];
        }

        $errMsg = $parsed['error'] ?? ('Banka yanıt kodu: HTTP ' . $httpCode);
        return [
            'ok' => false,
            'error' => 'VakıfBank ödeme oturumu başlatılamadı: ' . $errMsg,
            'raw' => (string)$rawResponse,
        ];
    }

    /**
     * VakıfBank'tan dönen JSON veya XML cevabından PaymentToken (PTKN) bilgisini ayrıştırır.
     *
     * @return array{ptkn?: string, common_payment_url?: string, error?: string}
     */
    private function parseTokenResponse(string $raw): array
    {
        $trimmed = trim($raw);

        // JSON yanıt kontrolü
        if (str_starts_with($trimmed, '{')) {
            $json = json_decode($trimmed, true);
            if (is_array($json)) {
                $token = $json['PaymentToken'] ?? $json['Ptkn'] ?? $json['Token'] ?? ($json['Data']['PaymentToken'] ?? null);
                if (!empty($token)) {
                    return [
                        'ptkn' => (string)$token,
                        'common_payment_url' => (string)($json['CommonPaymentUrl'] ?? ''),
                    ];
                }
                $err = $json['ResponseMessage'] ?? $json['ErrorMessage'] ?? $json['ErrorCode'] ?? 'Bilinmeyen JSON hatası';
                return ['error' => (string)$err];
            }
        }

        // XML yanıt kontrolü (<RegisterTransactionResponse><PaymentToken>...</PaymentToken>...)
        if (str_starts_with($trimmed, '<')) {
            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($trimmed);
            if ($xml !== false) {
                $token = (string)($xml->PaymentToken ?? $xml->Ptkn ?? '');
                if ($token !== '') {
                    return [
                        'ptkn' => $token,
                        'common_payment_url' => (string)($xml->CommonPaymentUrl ?? ''),
                    ];
                }
                $errCode = (string)($xml->ErrorCode ?? '');
                $errMsg = (string)($xml->ResponseMessage ?? $xml->ErrorMessage ?? '');
                return ['error' => trim($errCode . ' ' . $errMsg) ?: 'XML yanıtında PaymentToken bulunamadı'];
            }
        }

        return ['error' => 'Geçersiz banka yanıtı alındı.'];
    }

    /**
     * Kullanıcı VakıfBank Ortak Ödeme sayfasından döndüğünde VposTransaction servisi ve
     * geri dönüş parametreleri ile işlemin gerçekten başarılı olup olmadığını doğrular.
     *
     * @return array{paid: bool, result_code: string, message: string, auth_code: string}
     */
    public function verifyCallback(array $paymentRow, array $requestData): array
    {
        if ($this->mode === 'demo') {
            $simResult = (string)($requestData['sim_result'] ?? '');
            $expectedSig = hash_hmac('sha256', $paymentRow['order_id'] . '|' . ($paymentRow['ptkn'] ?? '') . '|' . $simResult, csrf_token());
            $givenSig = (string)($requestData['sim_sig'] ?? '');

            if ($simResult === 'success' && hash_equals($expectedSig, $givenSig)) {
                return [
                    'paid' => true,
                    'result_code' => '0000',
                    'message' => 'İşlem Başarılı (Demo Ortak Ödeme Simülasyonu)',
                    'auth_code' => (string)random_int(100000, 999999),
                ];
            }
            return [
                'paid' => false,
                'result_code' => '1051',
                'message' => 'Ödeme işlemi iptal edildi veya banka tarafından reddedildi (Demo Modu).',
                'auth_code' => '',
            ];
        }

        $isLive = ($this->mode === 'live');
        $queryUrl = $isLive
            ? get_setting('vakifbank_live_query_url', 'https://cpweb.vakifbank.com.tr/CommonPayment/api/VposTransaction')
            : get_setting('vakifbank_test_query_url', 'https://cptest.vakifbank.com.tr/CommonPayment/api/VposTransaction');

        $ptkn = (string)($requestData['TransactionId'] ?? $requestData['PaymentToken'] ?? $requestData['Ptkn'] ?? $paymentRow['ptkn'] ?? '');

        // Sunucudan bankaya doğrudan doğrulama sorgusu (VposTransaction)
        $postFields = [
            'HostMerchantId' => $this->merchantId,
            'Password' => $this->password,
            'MerchantPassword' => $this->password,
            'PaymentToken' => (string)($paymentRow['ptkn'] ?? $ptkn),
            'TransactionId' => (string)$paymentRow['order_id'],
        ];

        $ch = curl_init($queryUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($postFields),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json, application/xml, text/xml',
            ],
            CURLOPT_TIMEOUT => 25,
            CURLOPT_SSL_VERIFYPEER => $isLive,
        ]);

        $raw = curl_exec($ch);
        if (PHP_VERSION_ID < 80000) {
            curl_close($ch);
        }

        $rc = '';
        $msg = '';
        $auth = '';

        if (is_string($raw) && trim($raw) !== '') {
            $trimmed = trim($raw);
            if (str_starts_with($trimmed, '{')) {
                $json = json_decode($trimmed, true);
                if (is_array($json)) {
                    $rc = (string)($json['ResultCode'] ?? $json['Rc'] ?? $json['ResponseCode'] ?? '');
                    $msg = (string)($json['ResultDetail'] ?? $json['ResponseMessage'] ?? $json['Message'] ?? '');
                    $auth = (string)($json['AuthCode'] ?? '');
                }
            } elseif (str_starts_with($trimmed, '<')) {
                libxml_use_internal_errors(true);
                $xml = simplexml_load_string($trimmed);
                if ($xml !== false) {
                    $rc = (string)($xml->ResultCode
                        ?? $xml->VposResponse->ResultCode
                        ?? $xml->TransactionSearchResultInfo->VposResponse->ResultCode
                        ?? $xml->Rc
                        ?? $xml->ErrorCode
                        ?? '');
                    $msg = (string)($xml->ResultDetail
                        ?? $xml->VposResponse->ResultDetail
                        ?? $xml->TransactionSearchResultInfo->VposResponse->ResultDetail
                        ?? $xml->ResponseMessage
                        ?? '');
                    $auth = (string)($xml->AuthCode
                        ?? $xml->VposResponse->AuthCode
                        ?? $xml->TransactionSearchResultInfo->VposResponse->AuthCode
                        ?? '');
                }
            }
        }

        // Eğer API Gateway sürümünde POST callback ile ResultCode döndüyse ve sorgudan boş geldiyse callback verisini değerlendir
        if ($rc === '' && !empty($requestData['ResultCode'])) {
            $rc = (string)$requestData['ResultCode'];
            $msg = (string)($requestData['ResultDetail'] ?? $requestData['ResponseMessage'] ?? '');
            $auth = (string)($requestData['AuthCode'] ?? '');
        }

        $isSuccess = in_array($rc, ['0000', '00'], true);
        return [
            'paid' => $isSuccess,
            'result_code' => $rc ?: '9999',
            'message' => $msg ?: ($isSuccess ? 'Ödeme başarıyla tamamlandı.' : 'Ödeme doğrulanamadı veya reddedildi.'),
            'auth_code' => $auth,
        ];
    }

    /**
     * Yönetim panelinden bekleyen veya yarım kalan bir işlemi VakıfBank VposTransaction
     * servisi üzerinden doğrudan sorgular (tarayıcıyı erken kapatan üyeler için).
     *
     * @return array{ok: bool, status: string, result_code: string, message: string, auth_code: string}
     */
    public function queryTransactionStatus(array $paymentRow): array
    {
        if ($this->mode === 'demo' || ($paymentRow['bank_mode'] ?? '') === 'demo') {
            return [
                'ok' => false,
                'status' => (string)$paymentRow['status'],
                'result_code' => 'DEMO',
                'message' => 'Bu kayıt Demo / Simülasyon modunda oluşturulmuş. Gerçek banka sorgusu yalnızca Test veya Canlı POS modunda çalışır (isterseniz yanındaki Onayla / Reddet butonunu kullanabilirsiniz).',
                'auth_code' => '',
            ];
        }

        if ($this->merchantId === '' || $this->password === '') {
            return [
                'ok' => false,
                'status' => (string)$paymentRow['status'],
                'result_code' => 'CFG',
                'message' => 'VakıfBank POS bilgileri (Üye İşyeri No / Şifre) tanımlı olmadığı için bankadan sorgulama yapılamadı.',
                'auth_code' => '',
            ];
        }

        $res = $this->verifyCallback($paymentRow, []);
        if ($res['paid']) {
            return [
                'ok' => true,
                'status' => 'paid',
                'result_code' => $res['result_code'],
                'message' => 'VakıfBank sorgusu başarılı: Ödeme tahsil edilmiş (Onay Kodu: ' . ($res['auth_code'] ?: '0000') . ').',
                'auth_code' => $res['auth_code'],
            ];
        }

        // İşlem henüz müşteri tarafından tamamlanmamış veya bulunamadı kodları
        $notCompletedCodes = ['9999', '2029', '5033', '1117', ''];
        $newStatus = in_array($res['result_code'], $notCompletedCodes, true) ? 'pending' : 'failed';

        return [
            'ok' => true,
            'status' => $newStatus,
            'result_code' => $res['result_code'],
            'message' => 'VakıfBank yanıtı [' . $res['result_code'] . ']: ' . $res['message'],
            'auth_code' => '',
        ];
    }
}
