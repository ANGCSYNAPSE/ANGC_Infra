<?php

if (!function_exists('project_address')) {
    /**
     * A project's full address for cards and headers: street / locality, city, state and PIN
     * ("Keshwana Rajput, Behror-Kotputli, Rajasthan, 303108"), skipping whatever is blank.
     * Plain text — escape it where it is printed.
     */
    function project_address(array $project): string
    {
        return implode(', ', array_filter(array_map(
            static fn ($v) => trim((string) $v),
            [$project['project_address'] ?? '', $project['city'] ?? '', $project['state'] ?? '', $project['pin_code'] ?? '']
        ), static fn ($v) => $v !== ''));
    }
}
