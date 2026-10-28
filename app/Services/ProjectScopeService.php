<?php

namespace App\Services;

use App\Models\ProjectModel;

/**
 * Which project the admin is currently looking at.
 *
 * One sticky selection shared by every screen that can be scoped — the
 * dashboard, the payment queues, refunds, the sales ledger — so picking a
 * project once follows you around instead of being re-chosen per screen.
 *
 * SCOPE IS NOT ACCESS. This answers "what am I looking at", never "what am I
 * allowed to see". Project visibility / audience control (see
 * PROJECT_VISIBILITY_DESIGN.md) is a separate concern and will own the second
 * question; when it lands, `projects()` below should take its candidate list
 * from that service rather than returning every row. Conflating the two here
 * would mean unpicking it later.
 *
 * NULL always means "all projects" — the portfolio view, and the default.
 */
class ProjectScopeService
{
    /** Session key holding the current scope. */
    public const SESSION_KEY = 'dashboard_project_scope';

    protected ProjectModel $projectModel;

    /** Per-request memo — the scope is read many times per page render. */
    private bool $resolved = false;
    private ?int $scope    = null;

    /** @var array<int,array>|null */
    private ?array $projectCache = null;

    /** @var array<int,array> per-user allowed project lists */
    private array $userProjectCache = [];

    /** When set, the switcher and `resolve()` are limited to this user's projects. */
    private ?int $restrictUserId = null;

    public function __construct(?ProjectModel $projectModel = null)
    {
        $this->projectModel = $projectModel ?? new ProjectModel();
    }

    /**
     * The active scope: `?project=` on the URL wins and is remembered, else the
     * session, else NULL.
     *
     * An id that no longer resolves falls back to the portfolio view. It must
     * never silently degrade to project 1 — that assumption is how the app
     * became single-project in the first place.
     *
     * Deliberately NOT cached across requests in the session beyond the raw id:
     * the dashboard already re-reads `verified` from the DB every load because
     * session data goes stale, and the same applies here.
     */
    public function resolve(): ?int
    {
        if ($this->resolved) {
            return $this->scope;
        }
        $this->resolved = true;

        $session   = session();
        $requested = service('request')->getGet('project');

        if ($requested !== null) {
            $requested = trim((string) $requested);

            if ($requested !== '' && ctype_digit($requested) && $this->exists((int) $requested)) {
                $session->set(self::SESSION_KEY, (int) $requested);
                return $this->scope = (int) $requested;
            }

            // 'all', empty, or an unknown id → portfolio view.
            $session->remove(self::SESSION_KEY);
            return $this->scope = null;
        }

        $saved = $session->get(self::SESSION_KEY);
        if ($saved !== null && $this->exists((int) $saved)) {
            return $this->scope = (int) $saved;
        }

        $session->remove(self::SESSION_KEY);
        return $this->scope = null;
    }

    /**
     * Limit this instance to one member's own projects.
     *
     * Applies to the switcher AND to resolve(), so a member cannot force a
     * project they hold nothing in by typing ?project= — it falls back to their
     * portfolio view rather than being honoured.
     */
    public function restrictToUser(?int $userId): self
    {
        $this->restrictUserId = ($userId !== null && $userId > 0) ? $userId : null;
        $this->resolved       = false;   // re-resolve against the new universe

        return $this;
    }

    /** The universe this instance may select from. */
    public function allowedProjects(): array
    {
        return $this->restrictUserId !== null
            ? $this->projectsForUser($this->restrictUserId)
            : $this->projects();
    }

    /** Every project, for the switcher. Ordered, memoised per request. */
    public function projects(): array
    {
        $builder = $this->projectModel
            ->select('id, project_name');

        if ($this->projectModel->db && $this->projectModel->db->fieldExists('status', $this->projectModel->getTable())) {
            $builder->select('status');
        }

        if ($this->projectModel->db && $this->projectModel->db->fieldExists('project_type', $this->projectModel->getTable())) {
            $builder->select('project_type');
        }

        $projects = $builder
            ->orderBy('id', 'ASC')
            ->findAll();

        foreach ($projects as &$project) {
            $project['status'] ??= 'active';
            $project['project_type'] ??= 'unit';
        }

        return $this->projectCache = $projects;
    }

    /**
     * The projects a given member may switch between: the ones they actually
     * hold something in.
     *
     * A member has no business seeing a switcher listing projects they have
     * never bought into — it would name projects they may not even know exist.
     * Derived from their own payments rather than stored, so it is always
     * current and cannot go stale.
     *
     * Staff see everything: pass NULL (or a staff user id) to get the full list.
     *
     * When project visibility lands (PROJECT_VISIBILITY_DESIGN.md) this is the
     * seam it plugs into — the allowed set becomes "visible to this member"
     * rather than "already purchased in", and every caller inherits it.
     */
    public function projectsForUser(?int $userId): array
    {
        if ($userId === null || $userId <= 0) {
            return $this->projects();
        }

        if (isset($this->userProjectCache[$userId])) {
            return $this->userProjectCache[$userId];
        }

        $rows = $this->projectModel->db->table('payments')
            ->select('project_id')
            ->where('id_user', $userId)
            ->where('project_id >', 0)
            ->whereIn('status', array_merge(
                \App\Models\PaymentModel::VERIFIED_STATUSES,
                \App\Models\PaymentModel::PENDING_VERIFICATION_STATUSES
            ))
            ->groupBy('project_id')
            ->get()->getResultArray();

        $owned = array_map(static fn($r) => (int) $r['project_id'], $rows);

        // A project the admin has disabled leaves the member's switcher; its sales still count under "All Projects".
        $mine = array_values(array_filter(
            $this->projects(),
            static fn($p) => in_array((int) $p['id'], $owned, true) && ($p['status'] ?? 'active') !== 'disabled'
        ));

        return $this->userProjectCache[$userId] = $mine;
    }

    /** Human label for a scope — "All Projects" when NULL. */
    public function nameOf(?int $projectId): string
    {
        if ($projectId === null) {
            return 'All Projects';
        }

        foreach ($this->projects() as $p) {
            if ((int) $p['id'] === $projectId) {
                return (string) $p['project_name'];
            }
        }

        return 'Project #' . $projectId;
    }

    /**
     * Everything a scoped screen needs to render the chip, in one call.
     *
     * @return array{scope:int|null, scopeName:string, projects:array, multi:bool}
     */
    public function viewData(): array
    {
        $scope    = $this->resolve();
        $projects = $this->allowedProjects();

        return [
            'projectScope'     => $scope,
            'projectScopeName' => $this->nameOf($scope),
            'scopeProjects'    => $projects,
            // Below two projects the chip is noise — there is nothing to switch.
            'scopeIsMulti'     => count($projects) > 1,
        ];
    }

    private function exists(int $projectId): bool
    {
        foreach ($this->allowedProjects() as $p) {
            if ((int) $p['id'] === $projectId) {
                return true;
            }
        }

        return false;
    }
}
