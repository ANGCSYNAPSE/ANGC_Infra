<?php

namespace Tests\Unit;

use App\Models\UserDataTableModel;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * The verified-users list: one endpoint, three views.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * Brokers and Investors used to share one undifferentiated list, told apart
 * only by a badge per row. The list now takes a `type`, and the same view and
 * the same DataTable endpoint serve "all", "investors" and "brokers". The
 * stat cards are the way into each list, and the row itself opens the
 * profile — the button that used to do that is gone.
 *
 * The flow is deliberately unchanged otherwise: same query, same columns,
 * same action buttons (tree, WhatsApp, partial-pay), same modals.
 */
final class VerifiedUsersListTest extends CIUnitTestCase
{
    private static function view(): string
    {
        return file_get_contents(APPPATH . 'Views/users/verifiedlist.php');
    }

    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    /** The posted `type` is normalised, and anything unknown means "no filter". */
    private function filterFor(string $posted): ?string
    {
        $request = $this->getMockBuilder(\CodeIgniter\HTTP\IncomingRequest::class)->disableOriginalConstructor()->onlyMethods(['getPost'])->getMock();
        $request->method('getPost')->willReturn($posted);
        \Config\Services::injectMock('request', $request);
        try {
            $m = (new ReflectionClass(UserDataTableModel::class))->newInstanceWithoutConstructor();

            return $m->verifiedTypeFilter();
        } finally {
            \Config\Services::reset();
        }
    }

    public function testTheTypeFilterAcceptsBothSpellingsAndAnyCase(): void
    {
        $this->assertSame('Investor', $this->filterFor('investor'));
        $this->assertSame('Investor', $this->filterFor('Investors'));
        $this->assertSame('Broker',   $this->filterFor('broker'));
        $this->assertSame('Broker',   $this->filterFor('BROKERS'));
        $this->assertSame('Broker',   $this->filterFor('  broker  '));
    }

    /**
     * A typo in the URL must show everyone, not nobody. An empty list looks
     * like "no verified users", which is a far worse thing to mislead an
     * admin about than an unfiltered one.
     */
    public function testAnUnknownTypeMeansNoFilterNotAnEmptyList(): void
    {
        $this->assertNull($this->filterFor(''));
        $this->assertNull($this->filterFor('admin'));
        $this->assertNull($this->filterFor('1; DROP TABLE users'));
    }

    /** Every query the DataTable makes must apply the same filter. */
    public function testDataRowsAndBothCountsShareTheFilter(): void
    {
        $model = file_get_contents(APPPATH . 'Models/UserDataTableModel.php');

        // Rows + filtered count both build on _vget_datatables_query.
        $this->assertStringContainsString(
            '$this->_applyVerifiedType($builder);',
            self::method(UserDataTableModel::class, '_vget_datatables_query')
        );
        // The total count builds its own query and must apply it too, or the
        // footer would read "Showing 1 to 4 of 5 entries" on the investor page.
        $this->assertStringContainsString(
            '_applyVerifiedType',
            self::method(UserDataTableModel::class, 'count_vall'),
            'count_vall builds a separate query and must filter it as well.'
        );
    }

    /** The headline numbers are the whole population, never one page of it. */
    public function testStatsAreComputedServerSideOverAllVerifiedMembers(): void
    {
        $this->assertTrue(method_exists(UserDataTableModel::class, 'verified_stats'));

        $endpoint = self::method(\App\Controllers\UserController::class, 'getVRecords');
        $this->assertStringContainsString("'stats'", $endpoint, 'the endpoint must return the headline counts');

        $view = self::view();
        $this->assertStringContainsString('json.stats', $view, 'the cards must read the server counts');
        $this->assertStringNotContainsString(
            "rows.filter(r => r[10] === 'Investor').length",
            $view,
            'Counting the current page made "Investors: 4" read "1" after a search.'
        );
    }

    // ── The view ─────────────────────────────────────────────────────────

    public function testTheTableSendsTheListTypeWithEveryRequest(): void
    {
        $this->assertStringContainsString('d.type = LIST_TYPE', self::view());
    }

    public function testTheStatCardsLinkToTheFilteredLists(): void
    {
        $view = self::view();

        $this->assertStringContainsString("site_url('users/vlist/investor')", $view);
        $this->assertStringContainsString("site_url('users/vlist/broker')", $view);
        $this->assertStringContainsString("site_url('users/vlist')", $view, 'and back to everyone');
    }

    public function testTheProfileButtonIsGoneAndTheRowOpensTheProfileInstead(): void
    {
        $view = self::view();

        $this->assertStringNotContainsString(
            'class="pp-btn-action view"',
            $view,
            'The first action button only opened the profile; the row does that now.'
        );
        $this->assertStringContainsString("on('click', 'tr'", $view, 'a row click must open the profile');
        $this->assertStringContainsString('PROFILE_URL + row[0]', $view);
    }

    /** The other actions were not the problem and must not be casualties. */
    public function testTheRemainingActionsAreUntouched(): void
    {
        $view = self::view();

        $this->assertStringContainsString('class="pp-btn-action tree"', $view, 'team tree');
        $this->assertStringContainsString('pp-btn-action whatsapp', $view, 'WhatsApp');
        $this->assertStringContainsString('pp-partial-pay-btn', $view, 'partial-pay toggle');
    }

    /**
     * A click on a button inside the row must reach that button, not
     * navigate away to the profile from underneath it.
     */
    public function testRowClicksOnButtonsAreLeftToTheButtons(): void
    {
        $view  = self::view();
        $start = strpos($view, "on('click', 'tr'");
        $body  = substr($view, $start, 400);

        $this->assertStringContainsString("closest('a, button, input, label, .pp-actions')", $body);
    }

    public function testBothSidebarMenusOfferTheThreeLists(): void
    {
        $menu = file_get_contents(APPPATH . 'Views/layouts/sidemenu.php');

        $this->assertSame(2, substr_count($menu, 'href="/users/vlist/investor"'), 'Users menu and Approver menu');
        $this->assertSame(2, substr_count($menu, 'href="/users/vlist/broker"'));
    }

    // ── What each page shows ─────────────────────────────────────────────
    // The admin layout pulls in partials that query the database, so the
    // page cannot be rendered here. The guards are asserted directly: for
    // each stat card, the nearest enclosing `<?php if (...)` on $listType.

    /** @return array<string,string> card label => the condition guarding it ('' = none) */
    private static function cardGuards(): array
    {
        $view  = self::view();
        $strip = substr($view, strpos($view, 'class="pp-stats-row'), 4000);

        $guards = [];
        preg_match_all('/pp-stat-label">([^<]+)</', $strip, $labels, PREG_OFFSET_CAPTURE);
        foreach ($labels[1] as [$label, $at]) {
            $before = substr($strip, 0, $at);
            // The innermost guard still open at this point.
            preg_match_all('/<\?php (if \(\$listType[^:]*?\)|endif)/', $before, $tags);
            $open = [];
            foreach ($tags[1] as $t) {
                if ($t === 'endif') {
                    array_pop($open);
                } else {
                    $open[] = $t;
                }
            }
            $guards[trim($label)] = $open ? end($open) : '';
        }

        return $guards;
    }

    /**
     * "Total Verified" is membership-wide and belongs on the all-users page
     * only. The credit-note and partial-pay cards appear on every page; on a
     * typed page the server scopes their counts to that type.
     */
    public function testTotalVerifiedAppearsOnlyOnTheAllUsersPage(): void
    {
        $g = self::cardGuards();

        $this->assertSame("if (\$listType === '')", $g['Total Verified']);
        $this->assertSame('', $g['Active Credit Notes'], 'shown on every page, scoped by the server');
        $this->assertSame('', $g['Partial Pay Enabled'], 'shown on every page, scoped by the server');
    }

    /** The credit-note and partial-pay counts follow the page's type. */
    public function testCreditNoteAndPartialPayCountsAreScopedToTheType(): void
    {
        $src = self::method(UserDataTableModel::class, 'verified_stats');

        $this->assertMatchesRegularExpression("/'active_cn'\s*=>\s*\\\$scoped\(\)/", $src);
        $this->assertMatchesRegularExpression("/'partial_pay'\s*=>\s*\\\$scoped\(\)/", $src);
        // The membership-wide three must NOT narrow, or the investor page
        // would read "Brokers: 0".
        $this->assertMatchesRegularExpression("/'total'\s*=>\s*\\\$base\(\)/", $src);
        $this->assertMatchesRegularExpression("/'investors'\s*=>\s*\\\$base\(\)/", $src);
        $this->assertMatchesRegularExpression("/'brokers'\s*=>\s*\\\$base\(\)/", $src);
    }

    public function testEachTypeCardIsHiddenOnTheOtherTypesPage(): void
    {
        $g = self::cardGuards();

        $this->assertSame("if (\$listType === '' || \$listType === 'investor')", $g['Investors'], 'no Investors card on the broker page');
        $this->assertSame("if (\$listType === '' || \$listType === 'broker')", $g['Brokers'],   'no Brokers card on the investor page');
    }

    public function testAllFiveCardsStillExist(): void
    {
        $this->assertSame(
            ['Total Verified', 'Investors', 'Sub-Brokers', 'Brokers', 'Active Credit Notes', 'Partial Pay Enabled'],
            array_keys(self::cardGuards())
        );
    }

    public function testTheHeadingAndBreadcrumbFollowTheType(): void
    {
        $view = self::view();

        $this->assertStringContainsString(
            "<h1><?= esc(\$listType === '' ? 'Verified Users' : \$listTitle) ?></h1>",
            $view
        );
        // From a typed page, the breadcrumb offers the way back to everyone.
        $this->assertStringContainsString(
            "<a href=\"<?= site_url('users/vlist') ?>\">Verified Users</a>",
            $view
        );
    }

    /** The controller only lets the two known types through to the view. */
    public function testTheControllerNormalisesTheUrlType(): void
    {
        $src = self::method(\App\Controllers\UserController::class, 'vlist');

        $this->assertStringContainsString("in_array(\$type, ['investor', 'broker', 'subbroker'], true)", $src);
        $this->assertStringContainsString("'listType'", $src);
    }
}
