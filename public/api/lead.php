<?php
// ANGC Infra lead receiver (first party, no third-party service).
// POST from the site's enquiry forms. Each lead is (1) appended to a CSV kept outside the web root when the host allows it,
// (2) emailed to the sales inbox, (2b) sent to the CRM when angc-crm.php exists, and (3) answered with JSON { "ok": true }. The page only tells the visitor "sent" when this
// answers ok; otherwise the page offers WhatsApp, a call and email so no enquiry is lost.
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

const LEADS_TO = 'inquiries@angcinfra.com';
const LEADS_FROM = 'noreply@angcinfra.com'; // a mailbox on the site's own domain, so the mail passes SPF
const MAX_PER_WINDOW = 20;                  // enquiries one address can send per 10 minutes (shared phone-network addresses are common)
const WINDOW_SECONDS = 600;

function reply(int $status, bool $ok)
{
    http_response_code($status);
    echo json_encode(['ok' => $ok]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    reply(405, false);
}
if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 20000) {
    reply(413, false);
}

// Only the fields the forms send; everything is trimmed, cut to length and stripped of control characters.
$fields = [
    'kind' => 20, 'project' => 80, 'name' => 120, 'phone' => 40, 'email' => 160, 'interest' => 60, 'size' => 10,
    'visit_date' => 12, 'visit_window' => 20, 'timeline' => 60, 'heard' => 60, 'message' => 1500, 'page' => 200,
    'source' => 60, 'landing' => 240, 'referrer' => 240, 'ref' => 80, 'utm_source' => 80, 'utm_medium' => 80,
    'utm_campaign' => 80, 'device' => 20, 'lang' => 10,
];
$d = [];
foreach ($fields as $key => $max) {
    $v = $_POST[$key] ?? '';
    $v = is_string($v) ? trim($v) : '';
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
    $d[$key] = function_exists('mb_substr') ? mb_substr($v, 0, $max) : substr($v, 0, $max);
}

// Honeypot: a real visitor never fills this. Look successful, store nothing.
if (isset($_POST['company']) && $_POST['company'] !== '') {
    reply(200, true);
}

$digits = preg_replace('/\D+/', '', $d['phone']) ?? '';
if (strlen($digits) < 8 || strlen($digits) > 15) {
    reply(422, false);
}
if ($d['email'] !== '' && filter_var($d['email'], FILTER_VALIDATE_EMAIL) === false) {
    $d['email'] = '';
}

// Where data is kept: next to public_html when possible (never served), otherwise in a locked folder beside this file.
$root = rtrim((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
$dirs = [];
if ($root !== '') {
    $dirs[] = dirname($root) . '/angc-leads';
}
$dirs[] = __DIR__ . '/data-' . substr(hash('sha256', __FILE__ . ($root)), 0, 12);
$store = null;
foreach ($dirs as $dir) {
    if (is_dir($dir) || @mkdir($dir, 0750, true)) {
        if (is_writable($dir)) {
            $store = $dir;
            if (strpos($dir, __DIR__) === 0) {
                @file_put_contents($dir . '/.htaccess', "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n");
                @file_put_contents($dir . '/index.html', '');
            }
            break;
        }
    }
}

// Simple per-visitor limit (a hash of the address, kept only as a counter file).
if ($store !== null) {
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $rateFile = $store . '/rate-' . substr(hash('sha256', $ip . gmdate('Y-m-d')), 0, 16) . '.txt';
    $now = time();
    $stamps = [];
    if (is_file($rateFile)) {
        foreach (explode("\n", (string) @file_get_contents($rateFile)) as $line) {
            $t = (int) $line;
            if ($t > $now - WINDOW_SECONDS) {
                $stamps[] = $t;
            }
        }
    }
    if (count($stamps) >= MAX_PER_WINDOW) {
        reply(429, false);
    }
    $stamps[] = $now;
    @file_put_contents($rateFile, implode("\n", $stamps), LOCK_EX);
    foreach ((array) glob($store . '/rate-*.txt') as $old) {
        if (is_string($old) && @filemtime($old) < $now - 172800) {
            @unlink($old);
        }
    }
}

// 1) Save. A cell that starts with = + - @ would be run as a formula by a spreadsheet, so it is prefixed.
$saved = false;
if ($store !== null) {
    $cell = static fn (string $s): string => preg_match('/^[=+\-@\t\r]/', $s) === 1 ? "'" . $s : $s;
    $row = array_merge([gmdate('c')], array_map($cell, array_values($d)));
    $file = $store . '/leads-' . gmdate('Y-m') . '.csv';
    $new = !is_file($file);
    $h = @fopen($file, 'ab');
    if ($h !== false) {
        if (flock($h, LOCK_EX)) {
            if ($new) {
                fputcsv($h, array_merge(['received_utc'], array_keys($d)));
            }
            fputcsv($h, $row);
            fflush($h);
            flock($h, LOCK_UN);
            $saved = true;
        }
        fclose($h);
    }
}

// 2) Email the sales inbox: one readable message with a WhatsApp link to the lead.
$lines = [
    'New enquiry from angcinfra.com',
    '',
    'Name:      ' . ($d['name'] ?: '(not given)'),
    'Phone:     ' . $d['phone'],
    'Project:   ' . $d['project'],
    'Wants:     ' . $d['interest'],
];
if ($d['visit_date'] !== '') {
    $lines[] = 'Visit:     ' . $d['visit_date'] . ' (' . $d['visit_window'] . ')';
}
foreach (['size' => 'Plot size: ', 'timeline' => 'Buying:    ', 'heard' => 'Found us:  ', 'email' => 'Email:     ', 'message' => 'Message:   '] as $k => $label) {
    if ($d[$k] !== '') {
        $lines[] = $label . $d[$k] . ($k === 'size' ? ' sq. yd.' : '');
    }
}
$wa = strlen($digits) === 10 ? '91' . $digits : $digits;
$lines[] = '';
$lines[] = 'Reply on WhatsApp: https://wa.me/' . $wa;
$lines[] = 'Source: ' . ($d['source'] ?: '-') . ' | ref ' . ($d['ref'] ?: '-') . ' | ' . ($d['utm_source'] ?: '-') . '/' . ($d['utm_medium'] ?: '-') . '/' . ($d['utm_campaign'] ?: '-');
$lines[] = 'Page: ' . $d['page'] . ' | landing ' . $d['landing'] . ' | ' . $d['device'] . ' | ' . $d['lang'];

$subject = 'New enquiry: ' . ($d['name'] ?: $d['phone']) . ' (' . $d['project'] . ')';
$headers = [
    'From: ANGC Infra website <' . LEADS_FROM . '>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
];
if ($d['email'] !== '') {
    $headers[] = 'Reply-To: ' . $d['email'];
}
$mailed = @mail(LEADS_TO, '=?UTF-8?B?' . base64_encode($subject) . '?=', implode("\r\n", $lines), implode("\r\n", $headers));

// 3) CRM. The key lives in angc-crm.php NEXT TO public_html (never inside it). Without that file this step is skipped.
// A CRM failure never loses the enquiry: it is already saved or mailed, and the failure is written to the error log.
$sent = false;
$configFile = $root !== '' ? dirname($root) . '/angc-crm.php' : '';
$crm = $configFile !== '' && is_file($configFile) ? (array) require $configFile : [];
$mobile = (strlen($digits) === 12 && strncmp($digits, '91', 2) === 0) ? substr($digits, 2) : $digits;
if (!empty($crm['apiKey']) && !empty($crm['projectId']) && strlen($mobile) === 10 && function_exists('curl_init')) {
    $remark = [];
    foreach (['project' => 'Project', 'interest' => 'Wants', 'size' => 'Plot size', 'visit_date' => 'Visit', 'visit_window' => 'Time',
        'timeline' => 'Buying', 'heard' => 'Found us', 'message' => 'Message', 'page' => 'Page'] as $k => $label) {
        if ($d[$k] !== '') {
            $remark[] = $label . ': ' . $d[$k];
        }
    }
    $ch = curl_init(($crm['endpoint'] ?? 'https://grandsapphire.tranquilcrmone.in/v2/createlead') . '?' . http_build_query([
        'api_key' => $crm['apiKey'], 'country_code' => '91', 'mobile_number' => $mobile,
        'project_id' => $crm['projectId'], 'project_id_type' => 'id', 'source_type' => $crm['sourceType'] ?? '21',
        'sub_source' => 'WebForm', 'campaign_name' => $d['utm_campaign'] ?: 'ANGC Infra Website',
        'customer_name' => $d['name'], 'email' => $d['email'], 'remark' => implode("\n", $remark),
        'utm_source' => $d['utm_source'], 'utm_campaign' => $d['utm_campaign'],
    ]));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 8]);
    if (!empty($crm['caBundle'])) {
        curl_setopt($ch, CURLOPT_CAINFO, $crm['caBundle']); // local PCs only
    }
    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $json = json_decode(trim($body), true);
    $state = strtolower((string) (is_array($json) ? ($json['status'] ?? '') : ''));
    $sent = $code < 400 && is_array($json) && (in_array($state, ['1', 'true', 'success', 'ok'], true)
        || stripos((string) ($json['msg'] ?? $json['message'] ?? ''), 'duplicate') !== false);
    if (!$sent) {
        error_log('angc lead: CRM did not accept the lead (HTTP ' . $code . ') ' . curl_error($ch) . ' ' . substr($body, 0, 200));
    }
    curl_close($ch);
}

if ($saved || $mailed || $sent) {
    reply(200, true);
}
reply(500, false);
