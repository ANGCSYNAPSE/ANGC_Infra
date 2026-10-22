<?php
/**
 * Project scope switcher — shared by every scoped admin list.
 *
 * Expects the keys produced by ProjectScopeService::viewData():
 *   $projectScope      int|null   currently selected project (NULL = all)
 *   $projectScopeName  string     its display name
 *   $scopeProjects     array      every project, for the switcher
 *   $scopeIsMulti      bool       false when there is nothing to switch between
 *
 * Renders nothing below two projects — a switcher with one option is noise.
 * The selection is sticky in the session, so it follows the admin from screen
 * to screen; each link carries the rest of the current query string so it does
 * not clobber a screen's own filters (e.g. the `minutes` control on the stale
 * gateway-payments list).
 *
 * Deliberately framework-neutral: some hosts use the `pp-*` design system and
 * some are plain Bootstrap, so colours read `pp-*` custom properties with
 * literal fallbacks and the markup depends on neither.
 */

helper('url');

if (empty($scopeIsMulti)) {
    return;
}

$projectScope  = $projectScope  ?? null;
$scopeProjects = $scopeProjects ?? [];

// Preserve any other query parameters the host screen relies on.
$scopeQuery = service('request')->getGet() ?? [];
$scopeUrl = static function ($projectId) use ($scopeQuery) {
    $q = $scopeQuery;
    $q['project'] = $projectId === null ? 'all' : (string) $projectId;
    return current_url() . '?' . http_build_query($q);
};
?>
<?php if (! defined('PROJECT_SCOPE_CSS_EMITTED')) : define('PROJECT_SCOPE_CSS_EMITTED', true); ?>
<style>
.ps-scope { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
.ps-scope-label { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--pp-text-muted, #8fa0b8); }
.ps-seg { display: inline-flex; align-items: center; gap: 2px; background: var(--pp-bg, #f0f2f7); border: 1px solid var(--pp-border, #e4e8f0); border-radius: 8px; padding: 3px; flex-wrap: wrap; }
.ps-seg-btn { display: inline-flex; align-items: center; gap: 7px; font-size: .78rem; font-weight: 600; line-height: 1; color: var(--pp-text-secondary, #5a6a85); background: transparent; border: 0; border-radius: 6px; padding: 8px 13px; cursor: pointer; text-decoration: none; transition: color .15s, background .15s, box-shadow .15s; white-space: nowrap; }
.ps-seg-btn:hover { color: var(--pp-text-primary, #0d1b2a); text-decoration: none; }
.ps-seg-btn.is-active { background: var(--pp-surface, #fff); color: var(--pp-accent, #f45d3d); box-shadow: 0 1px 3px rgba(13,27,42,.08); }
.ps-seg-btn.is-active:hover { color: var(--pp-accent, #f45d3d); }
.ps-scope-note { font-size: .72rem; color: var(--pp-text-muted, #8fa0b8); }
.ps-seg-btn:focus-visible { outline: 2px solid var(--pp-accent, #f45d3d); outline-offset: 1px; }
@media (max-width: 575.98px) { .ps-seg { width: 100%; } .ps-seg-btn { flex: 1; justify-content: center; } }
</style>
<?php endif; ?>

<div class="ps-scope">
    <span class="ps-scope-label">Showing</span>
    <div class="ps-seg" role="group" aria-label="Filter by project">
        <a href="<?= esc($scopeUrl(null), 'attr') ?>"
           class="ps-seg-btn<?= $projectScope === null ? ' is-active' : '' ?>"
           <?= $projectScope === null ? 'aria-current="true"' : '' ?>>All Projects</a>
        <?php foreach ($scopeProjects as $sp): ?>
            <?php $isActive = $projectScope === (int) $sp['id']; ?>
            <a href="<?= esc($scopeUrl((int) $sp['id']), 'attr') ?>"
               class="ps-seg-btn<?= $isActive ? ' is-active' : '' ?>"
               <?= $isActive ? 'aria-current="true"' : '' ?>><?= esc($sp['project_name']) ?></a>
        <?php endforeach; ?>
    </div>
    <span class="ps-scope-note">Selection is remembered across screens</span>
</div>
