<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\MailDiagnosticService;

/**
 * CLI front end for MailDiagnosticService — see that class for what the layers
 * are and why a correct .env can still be overridden into silence.
 *
 *   php spark email:diagnose               show the effective configuration
 *   php spark email:diagnose --connect     also open the SMTP session and log in
 *
 * --connect authenticates. It never sends a message.
 *
 * The same report is available in the browser for anyone without shell access:
 * Settings → Email → "Run diagnostics", at /settings/maildiagnose.
 */
class EmailDiagnose extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'email:diagnose';
    protected $description = 'Shows the mail configuration actually in effect, and where each value came from.';
    protected $usage       = 'email:diagnose [--connect]';

    public function run(array $params)
    {
        $svc = new MailDiagnosticService();
        $r   = $svc->report();

        // First, because it overrides everything else: a suppressing guard
        // makes perfect configuration and a successful login irrelevant.
        $g = $r['guard'];
        CLI::write('Mail guard  [' . $g['environment'] . ']', 'yellow');
        CLI::write(str_repeat('-', 64));
        CLI::write('  allow-list  ' . ($g['allowlist'] === [] ? '(empty)' : implode(', ', $g['allowlist'])));
        CLI::write('  redirect    ' . ($g['redirect'] === '' ? '(not set)' : $g['redirect']));

        if ($g['effect'] === 'suppressing') {
            CLI::error('  MAIL IS BEING DISCARDED AND REPORTED AS SENT.');
            CLI::write('  Environment is not production and no allow-list/redirect is set, so');
            CLI::write('  GuardedEmail drops every message and returns success. Nothing below');
            CLI::write('  matters until this changes — the provider never sees the message, so');
            CLI::write('  its activity feed and suppression list will both look normal.');
            CLI::write('    email.testAllowlist  = you@example.com');
            CLI::write('    email.testRedirectTo = devinbox@example.com');
        } elseif ($g['effect'] === 'allowlist') {
            CLI::write('  ' . CLI::color('Only allow-listed addresses receive mail;'
                . ' everything else is discarded.', 'yellow'));
        } elseif ($g['effect'] === 'redirecting') {
            CLI::write('  ' . CLI::color('All mail is redirected to the address above.', 'yellow'));
        } elseif ($g['effect'] === 'disabled') {
            CLI::error('  GUARD SWITCHED OFF — mail goes to real recipients.');
            CLI::write('  email.guardDisabled is set on a ' . $g['environment'] . ' box. Safe on');
            CLI::write('  synthetic data; NOT safe on a restored copy of production.');
        } else {
            CLI::write('  ' . CLI::color('Production — guard inert, mail goes to real recipients.', 'green'));
        }

        CLI::newLine();
        CLI::write('Effective mail configuration', 'yellow');
        CLI::write(str_repeat('-', 64));
        foreach ($r['config'] as $k => $v) {
            CLI::write(sprintf('  %-12s %s', $k, $v === '(EMPTY)' ? CLI::color($v, 'red') : $v));
        }

        if (!$r['protocol_ok']) {
            CLI::newLine();
            CLI::error('  protocol is "' . $r['config']['protocol'] . '", NOT smtp.');
            CLI::write('  Mail is not going through your provider at all. PHP mail()/sendmail');
            CLI::write('  reports success as soon as the local queue accepts the message, so');
            CLI::write('  sends are logged as sent and then dropped for failing SPF/DKIM.');
        }

        CLI::newLine();
        CLI::write('Settings table (overrides .env)', 'yellow');
        CLI::write(str_repeat('-', 64));

        if ($r['provider'] !== null) {
            CLI::write('  email_provider = ' . CLI::color($r['provider']['name'], 'green')
                . '  (preset overrides host/user/port)');
            CLI::write('  email_api_key  = ' . ($r['provider']['key_len'] === 0
                ? CLI::color('(EMPTY — preset ignored, stored SMTP used)', 'red')
                : '(' . $r['provider']['key_len'] . ' chars)'));
        }

        foreach ($r['settings'] as $row) {
            CLI::write(sprintf('  %-20s %s%s', $row['key'], $row['value'],
                $row['overridden'] ? CLI::color('   <- overridden by provider preset', 'light_gray') : ''));
        }

        if (!$r['has_settings_rows']) {
            CLI::write('  ' . CLI::color('(no email_* rows)', 'green')
                . ' — .env and code defaults are in charge.');
        } else {
            CLI::newLine();
            CLI::write('  These rows WIN over .env. If .env is correct but mail is not,');
            CLI::write('  clear them:  DELETE FROM settings WHERE `key` LIKE \'email_%\';');
        }

        CLI::newLine();
        CLI::write('Logging', 'yellow');
        CLI::write(str_repeat('-', 64));
        $lg = $r['logging'];
        CLI::write('  threshold        ' . $lg['threshold'] . '  (0 = logging OFF)');
        CLI::write('  ' . $lg['path']);
        if (!$lg['exists']) {
            CLI::error('  MISSING — no log file can be written.');
        } elseif (!$lg['writable']) {
            CLI::error('  NOT WRITABLE — this is why no log files appear.');
            CLI::write('  Fix:  chmod -R 775 writable');
        } else {
            CLI::write('  writable, ' . $lg['files'] . ' log file(s)');
        }

        if (CLI::getOption('connect')) {
            CLI::newLine();
            CLI::write('SMTP connection test (no message is sent)', 'yellow');
            CLI::write(str_repeat('-', 64));
            foreach ($svc->connect()['steps'] as $s) {
                $line = sprintf('  %-10s %s', $s['step'], $s['detail']);
                $s['ok'] ? CLI::write($line) : CLI::error($line);
            }
        } else {
            CLI::newLine();
            CLI::write('Run with --connect to authenticate against the server.', 'dark_gray');
        }

        return EXIT_SUCCESS;
    }
}
