# Prompt to paste into Claude on the other system

Copy everything below this line.

---

We are taking this CodeIgniter 4 (PHP) real-estate project (housing, plot and shop sales, Razorpay payments) live. Another Claude session reviewed the code at commit `edcadda` on branch `main`. It only read the code: PHP and MySQL were not available there, no PHP test was run, no payment was made, and **no application code was changed**. Only the JavaScript tests ran there (8 of 8 passed, inline-script check passed on 3 views).

## How to work

1. First compare this checkout with commit `edcadda`. We have worked here for a month, so this copy may be newer. Treat every finding below as a claim: reproduce it before fixing it, and tell me if it is already fixed or wrong. Line numbers refer to `edcadda`.
2. Edit only the active files. Files ending in `-old`, `-1`, `-new` or a date (for example `PaymentController-29052026.php`) are dead copies.
3. Use Razorpay **test** keys and a test database only. No live keys, real payments, real emails or production database changes without asking me. Never print or commit secrets.
4. Do not commit, push or deploy until I say so.
5. Run the existing tests first and record what already fails: `vendor/bin/phpunit`, `node --test tests/js/*.test.cjs`, `node scripts/check_inline_js.cjs`. Pay special attention to the double-tap and duplicate-payment tests.
6. For each fix, add a test that fails before it and passes after it.

## Part A: must fix before live

### A1. Razorpay webhook cannot reach the app
- `payments/gateway-webhook` (`app/Config/Routes.php:622`) is inside the `payments` group (line 547) that requires `auth` and a permission, and it is not in the CSRF exception list (`app/Config/Filters.php:86`).
- Move the route outside that group and exempt it from CSRF. Also exempt it, and `cron/payments/abandonStale`, from the `maintenance` filter, which redirects every non-admin when maintenance mode is on.
- Keep signature verification. When the webhook secret is missing, return a non-2xx status (today it returns 200 and drops the event). Check that the captured amount and currency match the payment row.
- Done when: a signed test event is processed with no login, and an unsigned or wrongly signed one is rejected.

### A2. A paid property goes back on sale after 30 minutes
- `ProjectPlotModel::holdForSale` sets a 30-minute hold (`app/Models/ProjectPlotModel.php:279`). Gateway success never changes it, and `reclaimExpiredHolds` (line 214) releases it. Only final approval calls `markSoldForSale`, which then matches nothing.
- Mark the plot `booked` (no expiry) as soon as the payment is recorded, on every path: browser callback, webhook, cron sweep, admin reconcile, credit-note purchase.
- Safety net: before releasing expired holds, convert to `booked` any held plot whose sale has a payment in `New`, `AVerified`, `Approved` or `Part`.
- Because a booked plot no longer expires, release it when the payment is rejected (`markBogussPayment`) and no other live payment exists for the sale. Book it again on `reopenPaymentForReview` and `processReupload`; if someone else has it by then, flag a conflict. Check refund, reversal and delete paths too.
- The pending gateway row does not appear to store the plot ID or house type. Store enough to find the plot again (a migration if needed).
- Check the database for existing paid sales whose plot was already released or sold twice, and report them to me before changing data.
- Done when: pay, wait past the hold time, and the plot is still unavailable to others; approval marks it `sold`; rejection frees it.

### A3. Captured money can go unrecorded
- The webhook acts only on `Pending` rows (`app/Controllers/PaymentController.php:6082`), and so does `cronAbandonStale` (about line 5105). A payment captured after the row became `Abandoned` or gateway-`Rejected` (late UPI approval, closed window, superseded attempt) is ignored.
- Create **one** settlement method used by callback, webhook, cron, reconcile, top-up and the API confirm paths. Rule: a row whose `transaction_id` still equals the Razorpay order ID has never been settled, whatever its status. Move it to `New` with one conditional `UPDATE`, and run side effects (plot booking, notification, email, coupon use, discount-code use, user verified status) only when that update changed a row.
- The cron sweep currently overwrites `transaction_id` with the failed payment ID. Keep the order ID. Let the sweep also re-check recent `Abandoned` and gateway-`Rejected` rows for a few days.
- If the plot was taken meanwhile, still record the money, flag the conflict clearly and notify staff so they can refund or reassign.
- Never revive a row an admin rejected after it was settled.

### A4. Retry errors that appear once the webhook works (fix with A1)
- `payment.failed` marks the row `Rejected` (line 6124), and so does the error branch of `gatewayCallback`. Razorpay allows another attempt on the same order, and the callback then refuses the successful one as `already_rejected`. Do not finalise on a failed attempt; let the sweep decide later.
- After the webhook settles a row, `transaction_id` holds the payment ID, so `gatewayCallback` (line 4716), `topupCallback`, `Api\PaymentController::topupConfirm` and `PurchaseGatewayService::confirm` cannot find it by order ID and show an error to a buyer who paid. After verifying the signature, also match by payment ID and answer "already processed" as success.
- Check that the logged-in user owns the payment row in the web callbacks.

### A5. Buyer cannot retry the same plot
- Closing the Razorpay window (`gatewayAbandon`, line 4996) leaves the plot held under the old sale ID, so the same buyer is told it is unavailable for 30 minutes.
- When the same buyer starts a new attempt, release their own unpaid checkout holds in that project (never broker holds, `BH-` sale IDs) **before** pricing, because house pricing reads the plot's `house_type_id`. Do the same on the credit-note path. Serialise one buyer's concurrent attempts (for example MySQL `GET_LOCK`) after the `request_token` check, so a double tap cannot release the winning attempt's hold.
- Show the buyer's own unpaid holds as selectable in `getPlots`, `getPlotGrid`, `getPlotMap` (today only brokers see their own holds).

### A6. KYC is a dummy
- `KycService::resolveDriver` always returns `MockKycDriver`; Aadhaar OTP `123456` is accepted and bank checks are simulated. This unlocks withdrawals.
- Do not invent a provider. Ask me which one we have. Until a real one works, block the mock in production and tell me how withdrawals will behave.

## Part B: fix next

1. Online checkout does not check a discount (ROI) code's project, expiry or minimum units (`PaymentController.php:3945`). Apply the same rules on every purchase path.
2. The server does not require a plot for plot or housing projects, so a crafted request is priced at the project base rate (`PurchaseGuard`).
3. The credit-note path accepts ₹0 paid on a milestone or custom plan with any valid credit note.
4. Two purchases in the same instant can get the same sale ID (`_nextSaleId`), and both could claim one plot.
5. Admin approval (`markVerifiedPayment`) takes units and sale ID from the form (about line 1975) and is not atomic against two approvers.
6. Checkout text says "Plot booking at Nivara Grand" for houses, shops and every project.
7. Six uploaded receipt files in `writable/secure_uploads/` are committed to Git. Tell me whether they are real before removing them.
8. `PRODUCTION_DEPLOYMENT.md` points to SQL files that do not exist; document `php spark migrate --all` after a backup.

## Part C: mobile app API (ask me first whether the app is going live)

`app/Services/PurchaseGatewayService.php` lags behind the website: old sale-ID generator (collisions), no plot reservation, no house builder pricing, no project open-for-sale check, plan kinds limited to plot and shop, client can request Broker to Investor upgrade and send broker/investor type, row insert result unchecked. `Api\PaymentController::validateTopupAmount` rejects Full Payment and delayed-plan part amounts, and the API allows online instalments although the website disables them.

## Part D: verify housing, plot, shop and GST

Test one full purchase of each type for every offered plan and compare page price, Razorpay order amount, database row, receipt and invoice.

- Plot: billable sq. yd × current rate including price steps. No GST.
- Shop plot: shop rate if set, else project rate. No GST.
- House type: plot cost + building cost; GST % applies to construction only in per-sq.ft mode.
- House builder: plot cost + construction + extras; tax rows on construction only; default is IGST at 0%.
- Open points for our CA (ask me, do not decide): GST on plot sales; CGST+SGST or IGST and the rates; invoices and receipts show only GSTIN with no GST breakup; discounts come off the GST-inclusive total; 1% TDS shown on every unit purchase.
- Website online payment covers only the first payment; instalments are manual bank transfer or UPI. Confirm with me that this is intended.
- Single online payment cap is ₹5,00,000 unless changed.

## Test cases that must pass

1. Double tap on Pay: one Razorpay order, one payment row.
2. Two buyers, same plot, same moment: exactly one succeeds.
3. Close the window, retry the same plot: works.
4. Fail once, then succeed in the same window: recorded as paid, success shown.
5. Pay, close the browser at once: webhook records it.
6. Webhook and callback together, and the webhook delivered twice: one record update, one email, coupon counted once.
7. Late capture on an abandoned order: recorded; conflict flagged if the plot was taken.
8. Pay, wait past the hold time: plot stays taken.
9. Reject, reopen and re-upload: plot freed and re-booked correctly.
10. Double-click and two-admin approval: one approval, one commission.
11. Bank transfer instalment submitted twice: one row.

## Part E: go-live (I do the account steps and type the keys)

1. Razorpay: activation complete, live website registered, per-payment limit confirmed.
2. Live API keys; live webhook `https://OUR-DOMAIN/payments/gateway-webhook` with a new secret and events `payment.captured`, `payment.authorized`, `payment.failed`; automatic capture on.
3. Enter keys in Settings → Integrations (these override `.env`, so replace saved test keys).
4. Server `.env`: `CI_ENVIRONMENT=production`, `app.baseURL`, `app.forceGlobalSecureRequests=true`, database, `encryption.key`, `EMAIL_USER`, `EMAIL_PASS`, `PAYMENT_CRON_TOKEN`, `NOTIFICATION_CRON_TOKEN`, `RAZORPAY_MAX_ORDER_AMOUNT` if raised. Confirm the `request_dedup` table and the unique index on `payments.request_token` exist after migrating.
5. Back up the database, migrate, set cron jobs (payment sweep every 15 minutes, plus `PRODUCTION_DEPLOYMENT.md` §6).
6. Rebuild or recopy `build/hostinger` after the fixes.
7. One small real payment, checked in the app, Razorpay dashboard and webhook log, then refunded.

## What to give me back

Start with a short table: each item above, confirmed / already fixed / not true. Then fix Part A, show test results, and list anything not verified. End with an updated go-live checklist and a one-page service and cost list (Razorpay, hosting, domain, email, WhatsApp, SMS, KYC, Tranquil CRM, website chatbot).
