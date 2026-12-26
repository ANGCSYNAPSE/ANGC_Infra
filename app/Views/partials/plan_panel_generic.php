<!-- ═══════════════════════════════════════════════════════════════════════════
     Generic plan panel — PHASE 3b of PAYMENT_PLANS_DESIGN.md.

     One panel that renders ANY plan from its terms, replacing four hand-written
     ones. A plan added through the admin screen appears here with no markup.

     Shown only when the project has plans_generic_renderer enabled. Until then
     the four original panels render exactly as before, so this can be compared
     against them on one project before it replaces them everywhere.
     ═══════════════════════════════════════════════════════════════════════ -->
<div id="generic-plan-wrap" style="display:none;">

    <div class="plan-tabs" id="generic-plan-tabs"></div>

    <div class="plan-panel active" id="generic-plan-panel">
        <div class="plan-info-box" id="gp-headline"
             style="background:#f4f8ff;border:1px solid #d6e4ff;">
            <div class="pi-title" id="gp-title" style="color:#2952cc;"></div>
            <div class="pi-cols" id="gp-schedule-strip"></div>
        </div>

        <!-- Where the member types their own amount, for plans that let them.
             The real input is MOVED here rather than copied: duplicating it
             would put two elements under id="full_amount", and the validation,
             the "pay everything" button and the gateway all look it up by id. -->
        <div id="gp-amount-slot" style="display:none;"></div>

        <table class="w-100" style="border-collapse:collapse;font-size:0.84rem;margin-top:10px;">
            <tbody id="gp-rows"></tbody>
        </table>

        <div id="gp-schedule-wrap" style="margin-top:10px;display:none;">
            <button type="button" class="btn btn-sm btn-outline-secondary"
                    style="font-size:0.74rem;" id="gp-schedule-toggle">Show the full schedule</button>
            <div id="gp-schedule" style="display:none;margin-top:8px;">
                <table class="w-100" style="border-collapse:collapse;font-size:0.78rem;">
                    <thead>
                        <tr style="color:#6c757d;">
                            <th style="text-align:left;padding:4px 6px;">#</th>
                            <th style="text-align:left;padding:4px 6px;">Due</th>
                            <th style="text-align:right;padding:4px 6px;">Amount</th>
                        </tr>
                    </thead>
                    <tbody id="gp-schedule-body"></tbody>
                </table>
            </div>
        </div>

        <ul id="gp-terms" style="margin-top:12px;padding-left:18px;font-size:0.8rem;color:#4a5260;"></ul>

        <div class="blink-warning" id="gp-penalty-note" style="display:none;">
            <i class="fas fa-exclamation-triangle me-1"></i>Missed instalments attract a penalty
        </div>
    </div>
</div>

<script>
/* ─────────────────────────────────────────────────────────────────────────────
   The renderer. Everything a member reads about a plan is derived from its
   terms -- the schedule, the obligations, the tab caption. Nothing is written
   per plan, which is the whole point: a fifth plan needs no markup.
   ───────────────────────────────────────────────────────────────────────── */
(function () {
    'use strict';

    const inr = n => '₹' + Number(n || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });

    // "15 Mar 2026" — the format the existing panels use.
    function niceDate(iso) {
        const d = new Date(iso + 'T00:00:00Z');
        return d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', timeZone: 'UTC' });
    }

    /**
     * Each plan's colours and icon.
     *
     * The four original panels each had their own scheme, and members know them
     * by it -- flattening every plan to one colour is why the cards "looked
     * different" after switching. The known four keep exactly what they had; a
     * plan added later takes the next palette rather than being left unstyled.
     */
    const PALETTES = {
        part:    { bg: '#fbf3dd', border: '#ecc872', title: '#e2b84d', icon: 'fa-hand-holding-usd' },
        emi:     { bg: '#e8f7ff', border: '#b8e0f7', title: '#0d9ac0', icon: 'fa-calendar-alt' },
        full:    { bg: '#e8f5e9', border: '#a5d6a7', title: '#2e7d32', icon: 'fa-money-bill-wave' },
        '90day': { bg: '#f3f0ff', border: '#d4c8ff', title: '#333333', icon: 'fa-calendar-check' }
    };
    const SPARE = [
        { bg: '#fdecf0', border: '#fecdd3', title: '#b23a57', icon: 'fa-file-invoice-dollar' },
        { bg: '#e7f6f1', border: '#bfe6da', title: '#15803d', icon: 'fa-seedling' },
        { bg: '#fefce8', border: '#fef08a', title: '#8a6414', icon: 'fa-coins' }
    ];

    function paletteFor(code, index) {
        return PALETTES[code] || SPARE[index % SPARE.length];
    }

    function activePlans() {
        // plots, or the house / rental set (purchase.php planRuleSet)
        const set = typeof window.planRuleSet === 'function' ? window.planRuleSet() : (window.PLAN_RULES || {})[window.SELECTED_PROJECT_ID];
        if (!set || !set.plans) return [];
        return Object.values(set.plans).sort((a, b) => (a.order || 0) - (b.order || 0));
    }

    window.genericRendererEnabled = function () {
        // Houses / rental use it only while one of the admin's own plans is selected (purchase.php adds their tabs).
        const houseCustom = !!window.IS_HOUSING && typeof window.customPlanRule === 'function' && !!window.customPlanRule();
        return (!!window.PLAN_GENERIC_RENDER || houseCustom)
            && document.getElementById('generic-plan-wrap') !== null
            && activePlans().length > 0;
    };

    /**
     * A plan's obligations, in words, from its terms.
     *
     * These used to be sentences typed into each panel -- "Balance must be paid
     * within 30 days", "50% of remaining balance due on Day 45". Typed text
     * cannot follow a plan an admin edits: change the window to 45 days and the
     * page still promises 30.
     */
    function obligationsFor(plan, q) {
        const out  = [];
        const inst = plan.instalments || {};

        if (plan.down_payment && plan.down_payment.type === 'member_choice') {
            out.push('You choose today\'s amount, from ' + inr(plan.down_payment.min)
                   + ' up to the full total.');
        } else {
            out.push('Pay ' + inr(q.payable_today) + ' today to confirm the purchase.');
        }

        if (inst.type === 'explicit' && (inst.items || []).length) {
            let prev = 0;
            inst.items.forEach(item => {
                const slice = Math.round((item.share - prev) * 100);
                prev = item.share;
                const due = item.timeline_label ? item.timeline_label.charAt(0).toLowerCase() + item.timeline_label.slice(1) : 'by day ' + item.offset_days;
                const text = (slice >= 100 ? 'the balance' : slice + '% of the balance') + ' is due ' + due + '.';
                out.push(item.label ? item.label + ': ' + text : text.charAt(0).toUpperCase() + text.slice(1));
            });
        } else if (inst.type === 'series') {
            const every = inst.every === 'week' ? 'weekly' : inst.every === 'year' ? 'yearly' : 'monthly';
            out.push('The balance is repaid in ' + inst.count + ' equal ' + every
                   + ' instalments, the first ' + inst.first_offset_days + ' days from today.');
        } else if (q.total_balance <= 0) {
            out.push('Nothing further is owed — this settles the purchase in one payment.');
        }

        if (q.interest > 0) {
            const pct = plan.interest && plan.interest.rate ? (plan.interest.rate * 100) : 0;
            out.push('Interest of ' + inr(q.interest) + ' applies'
                   + (pct ? ' (' + pct.toFixed(pct % 1 ? 2 : 0) + '% flat per year)' : '') + '.');
        }
        if (q.admin_fee > 0) {
            out.push('Admin charges of ' + inr(q.admin_fee) + ' are included in the balance.');
        }

        // TDS wording is identical across plans and legally specific, so it is
        // stated the same way rather than generated loosely.
        out.push('TDS of ' + inr(q.tds_amount) + ' (1%) is paid separately by you as a '
               + 'self-assessment. It is not deducted from any payment and not added to one.');

        if (plan.overdue_window_days) {
            out.push('A payment more than ' + plan.overdue_window_days
                   + ' days past its due date attracts a penalty.');
        }

        return out;
    }

    /**
     * Whether a plan may be offered at all, for this quantity and this buyer.
     *
     * Mirrors the original tab logic exactly. An ineligible plan is NOT shown
     * greyed out -- it is not shown. The first version of this renderer greyed
     * them, which put the 90-day plan in front of a single-unit buyer with a
     * "10+ units" badge, an offer they cannot take.
     *
     * The first-time-broker exclusion on instalment plans is part of that
     * logic and was missed entirely: such a buyer is registering, not
     * financing, and must not be offered credit.
     */
    function isOffered(plan) {
        if (typeof paymentType !== 'undefined' && paymentType === 'registration') {
            return false;   // registration is a flat fee, no plans
        }

        const eligible = typeof planEligible === 'function'
            ? planEligible(plan.code, masterSoldUnits)
            : true;

        if (!eligible) return false;

        const financed = plan.instalments && plan.instalments.type !== 'none';
        if (financed && typeof IS_FIRST_TIME_BROKER !== 'undefined' && IS_FIRST_TIME_BROKER) {
            return false;
        }

        return true;
    }

    function renderTabs(q) {
        const row = document.getElementById('generic-plan-tabs');
        if (!row || window.IS_HOUSING) return;   // houses: the tabs are the main row's

        row.innerHTML = '';
        const offered = activePlans().filter(isOffered);

        offered.forEach(plan => {
            const tab = document.createElement('div');
            tab.className = 'plan-tab' + (plan.code === selectedPlan ? ' active' : '');
            tab.setAttribute('data-plan', plan.code);
            tab.id = 'plan-tab-' + plan.code;

            // The caption is the admin's subtitle when set, otherwise derived,
            // so a new plan is never captionless.
            const caption = plan.subtitle || derivedCaption(plan);
            tab.innerHTML = '<span class="plan-tab-title">' + escapeHtml(plan.label) + '</span>'
                          + '<span class="plan-tab-sub">' + escapeHtml(caption) + '</span>';

            tab.onclick = () => selectPlan(plan.code);
            row.appendChild(tab);
        });
        if (typeof markPlanOffBadges === 'function') markPlanOffBadges();

        // The columns follow the number actually shown, as the original row did.
        row.style.gridTemplateColumns = offered.length === 1 ? '1fr'
            : offered.length === 2 ? 'repeat(2, 1fr)'
            : 'repeat(3, 1fr)';

        // If the selected plan is no longer offered -- the member lowered the
        // quantity below its minimum -- move to the first one that is, rather
        // than leaving a panel on screen for a plan they cannot buy.
        //
        // selectPlan() calls refreshSummary(), which comes back through here,
        // so this is guarded. One pass would settle on its own since the new
        // plan is offered by definition, but relying on that is a loop waiting
        // for a rule that makes it untrue.
        if (offered.length && !offered.some(p => p.code === selectedPlan) && !switching) {
            switching = true;
            try {
                selectPlan(offered[0].code);
            } finally {
                switching = false;
            }
        }
    }

    function derivedCaption(plan) {
        const inst = plan.instalments || {};
        if (inst.type === 'series')   return inst.count + ' instalments';
        if (inst.type === 'explicit') return 'Day ' + (inst.items || []).map(i => i.offset_days).join(' + ');
        return 'Settle in one payment';
    }

    const escapeHtml = s => String(s == null ? '' : s)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    let rowBorder = '#e6e9ef';
    let switching = false;   // re-entrancy guard, see renderTabs()

    function row(label, value, opts) {
        opts = opts || {};
        return '<tr style="border-bottom:1px solid ' + rowBorder + ';">'
             + '<td style="padding:5px 6px;color:#6c757d;' + (opts.strong ? 'font-weight:700;color:#0c4a6e;' : '') + '">'
             + escapeHtml(label)
             + (opts.sub ? '<small class="d-block text-muted" style="font-size:0.7rem;">' + escapeHtml(opts.sub) + '</small>' : '')
             + '</td>'
             + '<td style="padding:5px 6px;text-align:right;font-weight:' + (opts.strong ? '800' : '700') + ';'
             + (opts.colour ? 'color:' + opts.colour + ';' : '') + '">' + value + '</td></tr>';
    }

    /** Repaint the panel for the selected plan. Called from refreshSummary(). */
    window.renderGenericPlanPanel = function () {
        if (!window.genericRendererEnabled()) return;

        const plan = activePlans().find(p => p.code === selectedPlan);
        if (!plan) return;

        const q = window.PlanEngine.quote(plan, {
            gross:           masterGross,
            qty:             masterSoldUnits,
            roi_discount:    roiDiscount + (typeof planOff === 'function' ? planOff() : 0),   // Discount code + the plan's own % off
            coupon_discount: couponDiscount,
            // Nothing typed yet: the first payment is the minimum (one online payment now, the rest later
            // from Pay Now), the same default as the Full Payment panel — never the whole total.
            member_amount:   (typeof fullAmount !== 'undefined' && fullAmount > 0)
                                 ? Math.min(fullAmount, (typeof fullMaxFirst === 'function' ? fullMaxFirst() : fullAmount))
                                 : (typeof fullMinFirst === 'function' ? fullMinFirst() : 0),
            tds_exempt:      (typeof IS_FIRST_TIME_BROKER !== 'undefined' && IS_FIRST_TIME_BROKER)
        });

        const plans = activePlans();
        const pal   = paletteFor(plan.code, plans.findIndex(p => p.code === plan.code));

        const box = document.getElementById('gp-headline');
        box.style.background = pal.bg;
        box.style.border     = '1px solid ' + pal.border;

        const titleEl = document.getElementById('gp-title');
        titleEl.style.color = pal.title;
        titleEl.innerHTML = '<i class="fas ' + pal.icon + ' me-1"></i>' + escapeHtml(plan.label);

        // Plans where the member names the amount need the real input on
        // screen. Borrow it from the (hidden) original panel for as long as
        // this plan is selected, and give it back afterwards so the original
        // panels still work when the flag is turned off.
        const slot  = document.getElementById('gp-amount-slot');
        const block = document.getElementById('full-amount-block');
        const wantsInput = plan.down_payment && plan.down_payment.type === 'member_choice';

        if (slot && block) {
            if (wantsInput && block.parentNode !== slot) {
                slot.appendChild(block);
            } else if (!wantsInput && block.parentNode === slot) {
                const home = document.getElementById('panel-full');
                if (home) home.appendChild(block);
            }
            slot.style.display = wantsInput ? '' : 'none';
        }

        // Strip: today, then each instalment, as the 90-day panel used to show.
        const strip = [{ label: 'Pay now', value: q.payable_today }]
            .concat(q.instalments.map(i => ({ label: i.when || i.label || 'Day ' + i.offset_days, value: i.amount })));
        document.getElementById('gp-schedule-strip').innerHTML = strip.slice(0, 4).map(s =>
            '<div class="pi-col"><div class="pi-label">' + escapeHtml(s.label) + '</div>'
            + '<div class="pi-val">' + inr(s.value) + '</div></div>').join('');

        rowBorder = pal.border;

        let html = row('Gross Amount', inr(q.gross));
        const pOff = typeof planOff === 'function' ? planOff() : 0;
        if (q.roi_discount - pOff > 0.004) html += row('Code Discount', '− ' + inr(q.roi_discount - pOff), { colour: '#43a88f' });
        if (pOff > 0)              html += row('Plan Discount (' + planPctOff() + '%)', '− ' + inr(pOff), { colour: '#43a88f' });
        if (q.coupon_discount > 0) html += row('Credit Note', '− ' + inr(q.coupon_discount), { colour: '#43a88f' });
        if (q.roi_discount > 0 || q.coupon_discount > 0) html += row('Net Investment', inr(q.net_investment));

        html += row('Paid today', inr(q.payable_today), { colour: '#0d9ac0' });
        if (q.balance > 0)   html += row('Balance', inr(q.balance));
        if (q.interest > 0)  html += row('Interest', inr(q.interest));
        if (q.admin_fee > 0) html += row('Admin Charges', inr(q.admin_fee));
        if (q.total_balance > 0) {
            html += row('Total Balance', inr(q.total_balance), { strong: true, sub: 'Balance + interest + admin' });
        }
        html += row('TDS Amount', inr(q.tds_amount), { sub: '1% · paid separately by you' });

        document.getElementById('gp-rows').innerHTML = html;

        // Full schedule, collapsed. Shown for any plan with instalments, not
        // only EMI as before.
        const wrap = document.getElementById('gp-schedule-wrap');
        if (q.instalments.length) {
            wrap.style.display = '';
            document.getElementById('gp-schedule-body').innerHTML = q.instalments.map(i =>
                '<tr><td style="padding:3px 6px;">' + i.no + (i.label ? ' · ' + escapeHtml(i.label) : '') + '</td>'
                + '<td style="padding:3px 6px;">' + niceDate(i.due_date) + (i.when ? ' <span style="color:#8a93a0;">(' + escapeHtml(i.when) + ')</span>' : '') + '</td>'
                + '<td style="padding:3px 6px;text-align:right;font-weight:600;">' + inr(i.amount) + '</td></tr>'
            ).join('');
        } else {
            wrap.style.display = 'none';
        }

        document.getElementById('gp-terms').innerHTML =
            obligationsFor(plan, q).map(t => '<li class="mb-1">' + escapeHtml(t) + '</li>').join('');

        document.getElementById('gp-penalty-note').style.display = q.instalments.length ? '' : 'none';

        renderTabs(q);
    };

    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('gp-schedule-toggle');
        if (!btn) return;
        btn.addEventListener('click', function () {
            const s = document.getElementById('gp-schedule');
            const open = s.style.display !== 'none';
            s.style.display = open ? 'none' : '';
            btn.textContent = open ? 'Show the full schedule' : 'Hide the schedule';
        });
    });
})();
</script>
