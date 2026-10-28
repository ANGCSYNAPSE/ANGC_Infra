<?php

/**
 * What a notification is about, in one place: the icon (Feather name), its colours and a
 * short label. Used by the Notifications page and the bell dropdown so both always agree.
 *
 * @return array<string, array{0:string,1:string,2:string,3:string}> kind => [icon, fg, bg, label]
 */
if (! function_exists('ntf_kind_meta')) {
    function ntf_kind_meta(): array
    {
        return [
            // payments
            'payment_submitted'        => ['upload-cloud',   '#2563eb', '#e8f0ff', 'Payment submitted'],
            'payment_details_verified' => ['clipboard',      '#0d9488', '#e2f7f5', 'Details checked'],
            'payment_verified'         => ['check-circle',   '#16a34a', '#e5f8ee', 'Payment verified'],
            'payment_approved'         => ['check-circle',   '#16a34a', '#e5f8ee', 'Payment approved'],
            'payment_rejected'         => ['x-circle',       '#dc2626', '#fee2e2', 'Payment rejected'],
            'payment_topup'            => ['plus-circle',    '#2563eb', '#e8f0ff', 'Instalment'],
            'topup'                    => ['plus-circle',    '#2563eb', '#e8f0ff', 'Instalment'],
            'payment'                  => ['credit-card',    '#2563eb', '#e8f0ff', 'Payment'],
            'payment_reminder'         => ['clock',          '#d97706', '#fef3c7', 'Payment reminder'],
            'payment_penalty'          => ['alert-triangle', '#d97706', '#fef3c7', 'Late fee'],
            'payment_blocked'          => ['slash',          '#dc2626', '#fee2e2', 'Blocked'],
            'tds_reminder'             => ['file-text',      '#0891b2', '#ecfeff', 'TDS'],
            // money out / back
            'withdrawal'               => ['arrow-down-circle', '#e11d48', '#ffe4e9', 'Withdrawal'],
            'refund'                   => ['rotate-ccw',     '#ea6a0c', '#fff0e5', 'Refund'],
            'refund_enabled'           => ['rotate-ccw',     '#ea6a0c', '#fff0e5', 'Refund enabled'],
            'creditnote_batch'         => ['gift',           '#db2777', '#fdebf4', 'Credit note'],
            // account & team
            'rank_upgraded'            => ['award',          '#7c3aed', '#f1ebff', 'Rank upgrade'],
            'user_registered'          => ['user-plus',      '#2563eb', '#e8f0ff', 'New member'],
            'user_registration'        => ['user-plus',      '#2563eb', '#e8f0ff', 'New member'],
            'income_rebuild'           => ['refresh-cw',     '#64748b', '#f1f5f9', 'Income update'],
            // general
            'manual_admin'             => ['message-square', '#2563eb', '#eff6ff', 'Message'],
            'system'                   => ['info',           '#64748b', '#f1f5f9', 'System'],
        ];
    }
}

if (! function_exists('ntf_kind')) {
    /** Meta for one kind, with a sensible default so an unknown kind still renders. */
    function ntf_kind(?string $kind): array
    {
        return ntf_kind_meta()[(string) $kind] ?? ['bell', '#64748b', '#f1f5f9', 'Notification'];
    }
}
