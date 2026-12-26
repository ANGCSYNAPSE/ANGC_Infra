<script>
/* ─────────────────────────────────────────────────────────────────────────────
   PlanEngine — the browser half of PHASE 3b, PAYMENT_PLANS_DESIGN.md.

   A direct port of app/Services/PlanScheduleEngine.php. Given a plan's terms
   and a purchase's numbers it returns the same quote the server would: what is
   payable today, what is owed, the interest and admin fee, and the dated
   instalments.

   WHY A PORT RATHER THAN AN ENDPOINT
   ----------------------------------
   The page reprices on every quantity keystroke and every plan-tab click. A
   round trip per change would make it feel broken. Two implementations is a
   real cost, but it is bounded here for one reason: since the down-payment
   guard, the SERVER validates what is submitted against its own terms. This
   code decides what a member is SHOWN; the server decides what they are
   CHARGED. A divergence surfaces as a refused payment, not a wrong debit.

   plans:test-engine-js compares this against the PHP engine across a spread of
   inputs. If they disagree, the PHP one is right.

   Every rounding decision here mirrors the PHP deliberately, including where
   it looks arbitrary — matching it is the whole point.
   ───────────────────────────────────────────────────────────────────────── */
window.PlanEngine = (function () {
    'use strict';

    const TDS_RATE = 0.01;

    // Brackets are [upper bound inclusive, amount]; a null bound means "and above".
    function bracketAmount(brackets, qty) {
        for (const pair of (brackets || [])) {
            const upto = pair[0], amount = pair[1];
            if (upto === null || qty <= upto) return amount;
        }
        return 0;
    }

    function downPayment(terms, ctx, qty, netInvestment) {
        const dp = terms.down_payment || { type: 'none' };

        switch (dp.type) {
            case 'fixed':
                return Number(dp.amount || 0);

            case 'bracket':
                return bracketAmount(dp.brackets, qty);

            case 'member_choice': {
                // Clamped to [floor, cap]. The floor drops to the cap when the
                // whole purchase is smaller than it, so a small purchase does
                // not become unpayable.
                const cap   = Math.round(netInvestment);
                const floor = Math.min(Number(dp.min || 0), cap);
                const typed = Number(ctx.member_amount || 0);
                return typed > 0 ? Math.min(Math.max(typed, floor), cap) : cap;
            }

            case 'setting':
                // Server-side only — the page is given the resolved value.
                return Number(ctx.setting_amount || 0);

            default:
                return 0;
        }
    }

    // A credit note comes off today; an Code discount does not. Under
    // 'on_today' the down payment is already net of both, so subtracting the
    // note again would deduct it twice.
    function payableToday(terms, dp, coupon) {
        if ((terms.discount_rule || 'on_balance') === 'on_today') {
            return Math.max(0, dp);
        }
        return Math.max(0, dp - coupon);
    }

    function adminFee(terms, qty, netInvestment) {
        const f = terms.admin_fee || { type: 'none' };

        switch (f.type) {
            case 'flat':
                return Number(f.amount || 0);
            case 'percent':
                return Math.round(netInvestment * Number(f.rate || 0));
            case 'bracket_or_percent': {
                const upto = (f.per_unit_upto && f.per_unit_upto.qty) || 0;
                if (qty > 0 && qty <= upto) {
                    return Number((f.per_unit_upto && f.per_unit_upto.amount) || 0) * qty;
                }
                return Math.round(netInvestment * Number(f.percent_above || 0));
            }
            default:
                return 0;
        }
    }

    function tenureYears(terms) {
        const inst = terms.instalments || {};
        if (inst.type !== 'series') return 1;

        const count = Math.max(1, Number(inst.count || 1));
        const per   = inst.every === 'week' ? 52 : inst.every === 'year' ? 1 : 12;
        return count / per;
    }

    function interest(terms, balance) {
        const i = terms.interest || { type: 'none' };
        if (i.type !== 'flat_annual') return 0;

        return Math.round(balance * Number(i.rate || 0) * tenureYears(terms));
    }

    // ── dates ────────────────────────────────────────────────────────────────
    // Kept in UTC and formatted by hand. Date.toISOString() would shift the day
    // for anyone east of Greenwich, which is everyone using this.
    function addDays(iso, days) {
        const d = new Date(iso + 'T00:00:00Z');
        d.setUTCDate(d.getUTCDate() + days);
        return fmtDate(d);
    }

    function addPeriods(iso, every, n) {
        const d = new Date(iso + 'T00:00:00Z');
        if (every === 'week')      d.setUTCDate(d.getUTCDate() + 7 * n);
        else if (every === 'year') d.setUTCFullYear(d.getUTCFullYear() + n);
        else                       d.setUTCMonth(d.getUTCMonth() + n);
        return fmtDate(d);
    }

    function fmtDate(d) {
        const p = n => String(n).padStart(2, '0');
        return d.getUTCFullYear() + '-' + p(d.getUTCMonth() + 1) + '-' + p(d.getUTCDate());
    }

    const round2 = n => Math.round((n + Number.EPSILON) * 100) / 100;

    // The last instalment absorbs the rounding difference, so the schedule sums
    // to the financed total exactly.
    function absorbRemainder(rows, target) {
        if (!rows.length) return rows;

        const sum  = rows.reduce((a, r) => a + r.amount, 0);
        const diff = round2(target - sum);

        if (Math.abs(diff) >= 0.01) {
            rows[rows.length - 1].amount = round2(rows[rows.length - 1].amount + diff);
        }
        return rows;
    }

    function instalments(terms, financed, start) {
        const inst = terms.instalments || { type: 'none' };
        if (inst.type === 'none' || financed <= 0) return [];

        if (inst.type === 'explicit') {
            let paidSoFar = 0, n = 0;
            const out = (inst.items || []).map(item => {
                const offset = Number(item.offset_days || 0);
                const share  = Math.min(1, Math.max(0, Number(item.share || 0)));
                // Shares are cumulative: 0.5 then 1.0 means half by the first
                // date and the rest by the second.
                const cumulative = financed * share;
                const amount     = cumulative - paidSoFar;
                paidSoFar = cumulative;
                const row = { no: ++n, due_date: addDays(start, offset), amount: round2(amount), offset_days: offset };
                if (item.label) row.label = String(item.label);               // stage name, as the PHP engine
                if (item.timeline_label) row.when = String(item.timeline_label);
                return row;
            });
            return absorbRemainder(out, financed);
        }

        if (inst.type === 'series') {
            const count = Math.max(1, Number(inst.count || 1));
            const every = inst.every || 'month';
            const first = Number(inst.first_offset_days || 30);
            const each  = financed / count;
            const firstDate = addDays(start, first);
            const out = [];

            for (let i = 0; i < count; i++) {
                const due = i === 0 ? firstDate : addPeriods(firstDate, every, i);
                out.push({
                    no: i + 1,
                    due_date: due,
                    amount: round2(each),
                    offset_days: Math.round((Date.parse(due + 'T00:00:00Z') - Date.parse(start + 'T00:00:00Z')) / 86400000)
                });
            }
            return absorbRemainder(out, financed);
        }

        return [];
    }

    // TDS is informational everywhere: quoted so the member knows the figure,
    // never deducted from a payment and never added to one.
    function tds(terms, payToday, financed, netInvestment) {
        const finances = (terms.interest && terms.interest.type && terms.interest.type !== 'none');
        return finances
            ? Math.round((payToday + financed) * TDS_RATE)
            : Math.round(netInvestment * TDS_RATE);
    }

    /**
     * ctx: { gross, qty, roi_discount, coupon_discount, member_amount,
     *        start_date, tds_exempt, setting_amount }
     */
    function quote(terms, ctx) {
        ctx = ctx || {};
        const gross  = Math.max(0, Number(ctx.gross || 0));
        const qty    = Math.max(0, parseInt(ctx.qty || 0, 10));
        const roi    = Math.max(0, Number(ctx.roi_discount || 0));
        const coupon = Math.max(0, Number(ctx.coupon_discount || 0));
        const start  = ctx.start_date || fmtDate(new Date());

        const netInvestment = Math.max(0, gross - roi - coupon);

        const dp       = downPayment(terms, ctx, qty, netInvestment);
        const payToday = payableToday(terms, dp, coupon);
        const balance  = Math.max(0, netInvestment - payToday);

        const fee  = adminFee(terms, qty, netInvestment);
        const intr = interest(terms, balance);

        const financed = balance + intr + fee;
        const rows     = instalments(terms, financed, start);

        return {
            gross:           round2(gross),
            roi_discount:    round2(roi),
            coupon_discount: round2(coupon),
            net_investment:  round2(netInvestment),
            down_payment:    round2(dp),
            payable_today:   round2(payToday),
            balance:         round2(balance),
            interest:        round2(intr),
            admin_fee:       round2(fee),
            total_balance:   round2(financed),
            instalments:     rows,
            tds_amount:      ctx.tds_exempt ? 0 : tds(terms, payToday, financed, netInvestment),
            plan_code:       terms.code || null
        };
    }

    return { quote, bracketAmount };
})();
</script>
