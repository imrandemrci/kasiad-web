<?php
/**
 * Aidat / Bağış Ödeme Oturumu Başlatıcı
 * VakıfBank RegisterTransaction / CreateToken servisinden PTKN alır ve bankaya yönlendirir.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/VakifBankPos.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('aidat.php');
}

if (!verify_csrf()) {
    flash('payment_error', 'Güvenlik doğrulaması zaman aşımına uğradı. Lütfen formu tekrar gönderin.', 'danger');
    redirect('aidat.php');
}

// Honeypot bot kontrolü
if (!empty($_POST['website'])) {
    redirect('aidat.php');
}

$companyName = trim((string)($_POST['company_name'] ?? ''));
$payerName = trim((string)($_POST['payer_name'] ?? ''));
$paymentType = trim((string)($_POST['payment_type'] ?? 'Üyelik Aidatı'));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$memberNumber = trim((string)($_POST['member_number'] ?? ''));
$periodNote = trim((string)($_POST['period_note'] ?? ''));
if ($memberNumber !== '') {
    $periodNote = trim($periodNote . ' [Üye No: ' . $memberNumber . ']');
}
$amountRaw = str_replace(',', '.', trim((string)($_POST['amount'] ?? '0')));
$amount = round((float)$amountRaw, 2);

if ($companyName === '' || $payerName === '' || $email === '' || $phone === '') {
    flash('payment_error', 'Lütfen tüm zorunlu alanları doldurun.', 'danger');
    redirect('aidat.php');
}

if ($amount < 1 || $amount > 5000000) {
    flash('payment_error', 'Lütfen geçerli bir ödeme tutarı girin.', 'danger');
    redirect('aidat.php');
}

$pdo = db();
$loggedMember = current_member();
$memberId = $loggedMember ? (int)$loggedMember['id'] : null;

// Eğer üye girişi yapılmamışsa ama ünvan bir üyeyle birebir eşleşiyorsa ilişkilendir
if ($memberId === null) {
    $mStmt = $pdo->prepare('SELECT id FROM members WHERE company_name = ? LIMIT 1');
    $mStmt->execute([$companyName]);
    $foundId = $mStmt->fetchColumn();
    if ($foundId) {
        $memberId = (int)$foundId;
    }
}

$orderId = 'KSD' . date('YmdHis') . random_int(100, 999);
$pos = new VakifBankPos();
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

// Önce veritabanına "pending" olarak kaydet (İstanbul saatiyle)
$now = date('Y-m-d H:i:s');
$insert = $pdo->prepare(
    'INSERT INTO payments
     (order_id, member_id, company_name, payer_name, email, phone, payment_type, period_note, amount, currency_code, bank_mode, status, ip_address, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "949", ?, "pending", ?, ?)'
);
$insert->execute([
    $orderId,
    $memberId,
    $companyName,
    $payerName,
    $email,
    $phone,
    $paymentType,
    $periodNote,
    $amount,
    $pos->getMode(),
    $ip,
    $now,
]);

$successUrl = url('odeme-sonuc.php?order=' . urlencode($orderId) . '&cb=success');
$failUrl = url('odeme-sonuc.php?order=' . urlencode($orderId) . '&cb=fail');

$init = $pos->initiateCommonPayment([
    'order_id' => $orderId,
    'amount' => $amount,
    'description' => $companyName . ' - ' . $paymentType,
    'email' => $email,
    'phone' => $phone,
    'ip' => $ip,
    'success_url' => $successUrl,
    'fail_url' => $failUrl,
]);

if (empty($init['ok']) || empty($init['redirect_url'])) {
    $errMsg = $init['error'] ?? 'Banka ödeme oturumu başlatılamadı.';
    $pdo->prepare('UPDATE payments SET status = "failed", bank_result_message = ? WHERE order_id = ?')
        ->execute([$errMsg, $orderId]);
    flash('payment_error', $errMsg, 'danger');
    redirect('aidat.php');
}

// Dönen tek kullanımlık PTKN değerini kaydet ve VakıfBank Güvenli Ortak Ödeme ekranına yönlendir
$pdo->prepare('UPDATE payments SET ptkn = ? WHERE order_id = ?')
    ->execute([$init['ptkn'] ?? '', $orderId]);

redirect($init['redirect_url']);
