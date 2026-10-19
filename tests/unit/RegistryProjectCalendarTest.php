<?php

namespace Tests\Unit;

use App\Controllers\RegistryController;
use App\Models\RegistryDateModel;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Registry slots belong to a PROJECT. "All Projects" is a view, not a calendar.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * Each project registers at its own office on its own dates. The admin's
 * "All Projects" tab is an overview of every project's slots for the month;
 * it has no slots of its own, and a slot can only be saved for a project —
 * chosen in the dialog, whatever tab the page is on. A project's members and
 * reschedule pickers see that project's dates only.
 *
 * (Before: "All Projects" first fell back silently to the FIRST project, then
 * briefly became a "shared calendar" every project inherited — which put
 * slots on the All Projects grid that belonged to no project.)
 *
 * The behaviour was proven against the staging database (overview, per-project
 * views, refusal without a project, dialog reload); these pin the code paths.
 */
final class RegistryProjectCalendarTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    // ── No calendar without a project ─────────────────────────────────────

    public function testAllProjectsNoLongerFallsBackToTheFirstProject(): void
    {
        $this->assertStringNotContainsString(
            "\$scope->projects()[0]",
            self::method(RegistryController::class, 'showCalendar'),
            'the silent first-project fallback is the bug'
        );
    }

    public function testASlotCannotBeSavedWithoutAProject(): void
    {
        $src = self::method(RegistryController::class, 'toggleAvailability');

        $this->assertStringContainsString('if ($calendarProjectId <= 0) {', $src);
        $this->assertStringContainsString('Choose the project these slots are for.', $src);
        $this->assertStringNotContainsString('$posted > 0 ? $posted : null', $src, 'project_id 0 must be refused, not stored as NULL');
        // The posted project wins over the session scope.
        $this->assertLessThan(
            strpos($src, 'ProjectScopeService())->resolve()'),
            strpos($src, "getPost('project_id') !== null")
        );
    }

    public function testTheModelOffersNothingForNoProjectAndNeverInheritsAcrossProjects(): void
    {
        $src = self::method(RegistryDateModel::class, 'getMonthlyAvailability');
        $this->assertStringContainsString('if ($projectId === null || $projectId <= 0) {', $src);
        $this->assertStringContainsString('return [];', $src);
        $this->assertStringNotContainsString("orWhere('project_id', null)", $src, 'no shared calendar');

        $open = self::method(RegistryDateModel::class, 'openDateFor');
        $this->assertStringContainsString("->where('project_id', \$projectId)", $open);
        $this->assertStringNotContainsString("orWhere('project_id', null)", $open);

        $future = self::method(RegistryDateModel::class, 'futureDatesByProject');
        $this->assertStringContainsString("->whereIn('project_id', \$ids)", $future);
        $this->assertStringNotContainsString('$shared', $future);
    }

    // ── All Projects is an overview ───────────────────────────────────────

    public function testAllProjectsRendersAnOverviewOfEveryProjectsSlots(): void
    {
        $src = self::method(RegistryController::class, 'showCalendar');
        $this->assertStringContainsString('$isOverview        = $calendarProjectId === null;', $src);
        $this->assertStringContainsString('getMonthlyOverview($startDay, $endDay)', $src);
        // A project's view marks only its own bookings as taken.
        $this->assertStringContainsString("\$bookedQuery->where('project_id', \$calendarProjectId);", $src);

        $overview = self::method(RegistryDateModel::class, 'getMonthlyOverview');
        $this->assertStringContainsString("->where('project_id IS NOT NULL')", $overview, 'legacy no-project rows are not offered');

        $grid = self::method(RegistryController::class, 'generateCalendarHtml');
        $this->assertStringContainsString("if (!empty(\$record['projects'])) {", $grid, 'the overview names each project under the date');
    }

    // ── The dialog ────────────────────────────────────────────────────────

    public function testTheDialogRequiresAProjectAndTheSaveSendsIt(): void
    {
        $view = file_get_contents(APPPATH . 'Views/registry/calendar.php');
        $dlg  = substr($view, strpos($view, 'id="slotModal"'), 5000);

        $this->assertStringContainsString('<select id="slot-project" class="form-select" required>', $dlg);
        $this->assertStringContainsString('<option value=""', $dlg, 'a placeholder, not a saveable "All projects"');
        $this->assertStringNotContainsString('All projects (shared calendar)', $dlg);
        $this->assertStringContainsString("foreach ((\$scopeProjects ?? []) as \$sp)", $dlg, 'every project is listed');
        // Preselected to the page's current project view; none on the overview.
        $this->assertStringContainsString("(int) (\$calendarProjectId ?? 0) === (int) \$sp['id'] ? 'selected' : ''", $dlg);
        $this->assertStringContainsString("\$('#slot-project').val(PAGE_PROJECT_ID > 0 ? String(PAGE_PROJECT_ID) : '')", $view);

        // Save refuses client-side before any request, and posts the dropdown's value.
        $this->assertStringContainsString("if (selectedProjectId() === 0) {", $view);
        $this->assertStringContainsString('project_id: selectedProjectId()', $view);
        $this->assertStringNotContainsString('project_id: <?= (int) ($calendarProjectId ?? 0) ?>', $view);
    }

    public function testTheDropdownReloadsSlotsForTheChosenProjectOnly(): void
    {
        $view = file_get_contents(APPPATH . 'Views/registry/calendar.php');
        $this->assertStringContainsString("\$('#slot-project').on('change', loadSlotsForProject)", $view);
        $this->assertStringContainsString("url_to('RegistryController::slotsFor')", $view);
        $this->assertStringNotContainsString("res.source === 'shared'", $view);

        $src = self::method(RegistryController::class, 'slotsFor');
        $this->assertStringContainsString("'Choose a project first.'", $src);
        $this->assertStringNotContainsString("where('project_id', null)", $src);

        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertStringContainsString("'slots-for', 'RegistryController::slotsFor'", $routes);
    }

    public function testReschedulingUsesTheBookingsProjectDate(): void
    {
        $this->assertStringContainsString(
            '$this->registryDateModel->openDateFor($bookingProjectId, $newDate)',
            self::method(RegistryController::class, 'rescheduleBooking')
        );
        foreach (['showCalendar', 'missedBookings'] as $m) {
            $this->assertStringContainsString('$this->registryDateModel->futureDatesByProject(', self::method(RegistryController::class, $m));
        }
    }

    /** Members get a Notifications entry in the sidebar, kept in step with the bell. */
    public function testMembersHaveANotificationsMenuItem(): void
    {
        $menu = file_get_contents(APPPATH . 'Views/layouts/sidemenu.php');
        $this->assertStringContainsString("site_url('notifications')", $menu);
        $this->assertStringContainsString('id="ntf-menu-badge"', $menu);

        $topbar = file_get_contents(APPPATH . 'Views/layouts/topbar.php');
        $this->assertStringContainsString("getElementById('ntf-menu-badge')", $topbar);
    }

    /**
     * Two projects may open the same date, so the legacy UNIQUE on
     * available_date alone must go. The migration must exist and be safe to
     * run twice.
     */
    public function testTheGlobalUniqueIndexHasAMigrationToRemoveIt(): void
    {
        $file = APPPATH . 'Database/drop_registry_dates_global_unique.sql';

        $this->assertFileExists($file);
        $sql = file_get_contents($file);
        $this->assertStringContainsString('DROP INDEX `available_date`', $sql);
        $this->assertStringContainsString('information_schema.statistics', $sql);
    }
}
