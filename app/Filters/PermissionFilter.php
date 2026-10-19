<?php // app/Filters/PermissionFilter.php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RolePermissionModel;

/**
 * Role-based permission gate.
 *
 * Filter argument format: 'module:action', e.g. 'users:view', 'roles:create'.
 * Assumes AuthFilter already ran (user is logged in) where both are applied.
 *
 * Rollout is controlled by Config\Rbac:
 *   - AUDIT  (enforce=false, default): evaluates the permission and records the
 *     decision, but ALWAYS allows the request — zero behaviour change. This is
 *     how we discover exactly which grants each role needs.
 *   - ENFORCE (enforce=true): denies with 403 when the role lacks the permission.
 *
 * Company sub-admin roles are always enforced. Their available sections are
 * selected by an administrator, so a hidden section must also be unavailable
 * when its URL is entered directly.
 *
 * The Admin role always bypasses, and any internal error fails OPEN during
 * audit so nothing can break while we gather data.
 */
class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // A route that applies this filter but passes no 'module:action' is a
        // misconfiguration — keep the original safe fallback.
        if (empty($arguments) || !is_array($arguments) || count($arguments) < 1) {
            return redirect()->to('/login')->with('error', 'Permission filter misconfigured for this route.');
        }

        /** @var \Config\Rbac $rbac */
        $rbac   = config('Rbac');
        $roleId = (int) (session()->get('role_id') ?? 0);

        // Parse "module:action".
        $parts  = explode(':', (string) $arguments[0]);
        $module = trim($parts[0] ?? '');
        $verb   = trim($parts[1] ?? 'view');
        $action = 'can_' . $verb;

        // Would this pass under real enforcement?
        $allowed = ($roleId === (int) $rbac->adminRoleId); // super-admin bypass
        if (! $allowed && $module !== '') {
            try {
                $allowed = (new RolePermissionModel())->hasPermission($roleId, $module, $action);
            } catch (\Throwable $e) {
                // Fail OPEN — a check error must never block traffic during audit.
                $allowed = true;
                log_message('error', 'PermissionFilter check failed: ' . $e->getMessage());
            }
        }

        // Record the decision. Logging must never affect the request.
        if (! empty($rbac->audit)) {
            try {
                $this->record($roleId, (int) (session()->get('user_id') ?? 0), $module, $verb, $allowed ? 'allow' : 'would_deny', $request);
            } catch (\Throwable $e) {
                log_message('error', 'PermissionFilter audit write failed: ' . $e->getMessage());
            }
        }

        // The broader rollout can remain in audit mode, while Company
        // sub-admins are restricted immediately to the modules selected for
        // their role. This prevents a staff member from bypassing the sidebar
        // by typing a protected URL directly.
        $isCompanySubAdmin = strtolower(trim((string) session()->get('role_name'))) === 'company';
        if ((! empty($rbac->enforce) || $isCompanySubAdmin) && ! $allowed) {
            $path = (string) $request->getUri()->getPath();
            if ($request->isAJAX() || strpos($path, 'api/') !== false) {
                return \Config\Services::response()
                    ->setStatusCode(403)
                    ->setJSON(['ok' => false, 'message' => 'You do not have permission for this action.']);
            }
            return \Config\Services::response()
                ->setStatusCode(403)
                ->setBody('<h1>403 &mdash; Access denied</h1><p>You do not have permission to view this page.</p>');
        }

        return null; // allow
    }

    /**
     * Upsert one row per (role, module, action) with a hit counter, so the
     * audit table stays compact and Phase 4 can read grants straight off it.
     */
    private function record(int $roleId, int $userId, string $module, string $verb, string $decision, RequestInterface $request): void
    {
        $db    = \Config\Database::connect();
        $route = substr((string) $request->getUri()->getPath(), 0, 255);
        $now   = date('Y-m-d H:i:s');

        $db->query(
            'INSERT INTO permission_audit_log (role_id, module, action, decision, hits, last_route, last_user_id, first_seen, last_seen)
             VALUES (?, ?, ?, ?, 1, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE hits = hits + 1, decision = VALUES(decision),
                 last_route = VALUES(last_route), last_user_id = VALUES(last_user_id), last_seen = VALUES(last_seen)',
            [$roleId, $module, $verb, $decision, $route, ($userId ?: null), $now, $now]
        );
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing to do
    }
}
