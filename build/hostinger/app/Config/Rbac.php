<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * RBAC (role-based access control) reactivation settings.
 *
 * The PermissionFilter reads these. During the rollout you move from AUDIT
 * (log only, never block) to ENFORCE — and you can revert instantly by
 * flipping $enforce back to false. Override any of these from .env with, e.g.:
 *     rbac.enforce = true
 */
class Rbac extends BaseConfig
{
    /**
     * Master switch.
     *   false  → AUDIT mode: evaluate + log each permission, but ALWAYS allow.
     *   true   → ENFORCE mode: deny (403) when the role lacks the permission.
     * Keep false until the grants have been seeded from the audit log (Phase 4).
     */
    public bool $enforce = false;

    /** Write to permission_audit_log. Safe to leave on; turn off post-rollout. */
    public bool $audit = true;

    /** The super-admin role id — always allowed, so you can't lock yourself out. */
    public int $adminRoleId = 1;
}
