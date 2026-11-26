# Go-live report (26 November 2026)

> Internal: lists open security and payment problems. Do not upload this file to the web server or share it publicly.

## 1. Verdict

**Not ready to take live payments yet.** Items 1 to 5 can delay or lose a payment record, block a buyer, or sell one property twice. Fix them before switching to live keys.

**How this was checked:** by reading the code. PHP and MySQL are not installed on this Mac, so the PHP tests (`tests/unit`) were **not run** and no payment was made. The JavaScript tests passed (8 of 8) and the inline-script syntax check passed for 3 pages. Findings below are from the code and still need to be reproduced in a test run.

## 2. Must fix before live

| # | Problem | Effect | Where |
|---|---|---|---|
| 1 | The Razorpay webhook route requires a login and a CSRF token. Razorpay has neither. | The webhook never works. If the buyer's browser closes after paying, the payment stays *Pending* until the cron sweep or an admin reconcile picks it up. | `app/Config/Routes.php:547,622`, `app/Config/Filters.php:86` |
| 2 | A plot, house or shop is held for 30 minutes. A successful payment does not extend the hold; only final admin approval marks it sold. | A paid property goes back on sale after 30 minutes and can be sold again. Approval then marks nothing as sold. | `app/Models/ProjectPlotModel.php:214,279` |
| 3 | A payment marked *Abandoned* (window closed, or a newer attempt started) is ignored by the webhook and the cron job. | A late UPI approval takes the money, with no record in the app. | `PaymentController.php:5105,6082` |
| 4 | Hidden until #1 is fixed: (a) one failed try marks the payment *Rejected*, so a successful retry in the same window is refused; (b) the webhook overwrites the order ID, so the browser then says "Payment reference not found". | Buyer pays and sees an error. Fix together with #1. | `PaymentController.php:6124`, `:4716` |
| 5 | Closing the Razorpay window keeps the plot held under the old attempt. | The same buyer cannot retry that plot for 30 minutes. | `PaymentController.php:4996` |
| 6 | KYC uses a dummy provider. Aadhaar OTP `123456` is accepted and bank checks are simulated. No real provider is coded. | Anyone can pass KYC, which unlocks withdrawals. Keep withdrawals under manual checks or off until replaced. | `app/Services/KycService.php` (`resolveDriver`) |

### Only if the mobile app goes live too
The app's purchase code (`app/Services/PurchaseGatewayService.php`) is behind the website: it uses the old sale-ID generator (two buyers can share an ID), does not reserve the plot, ignores the house builder, does not check whether the project is open for sale, and lets the app request a Broker to Investor change. App instalments also reject valid Full Payment part-amounts, and allow online payment although the website does not.

## 3. Fix soon

- **Discount (ROI) codes:** online checkout does not check the code's project, expiry date or minimum units (`PaymentController.php:3945`).
- **Plot not required:** the server does not insist on a chosen plot for plot or housing projects, so a hand-made request is priced at the base project rate.
- **Zero payment:** the credit-note path accepts ₹0 paid on a milestone or custom plan with any valid credit note. Admin approval is the only stop.
- **Same sale ID:** two purchases started in the same instant can get one sale ID, and then both could claim the same plot (noted in the code comment at `_nextSaleId`).
- **Webhook and browser at the same moment:** both can process one payment (duplicate email, discount counted twice). Cron and manual reconcile never mark coupons or codes used.
- **Admin approval:** unit count is taken from the form, not the payment record, and two approvers at the same instant are not blocked (`PaymentController.php:1975`).
- **Checkout text** says "Plot booking at Nivara Grand" for houses, shops and every project.
- **Repository:** 6 uploaded receipt files in `writable/secure_uploads/` are committed to Git. Remove them.
- **Deployment guide:** `PRODUCTION_DEPLOYMENT.md` points to SQL files that do not exist. Use `php spark migrate --all` after a database backup.

## 4. Housing, plot, shop and GST (code reading only)

| Type | Price the server charges | GST | Check |
|---|---|---|---|
| Plot | Billable sq. yd × current rate (price steps included) | None | CA to confirm no GST on your plot sales |
| Shop plot | Shop rate if set, else project rate | None | Same |
| House or commercial building (house type) | Plot cost + building cost | Admin's % on construction, **only in per-sq.ft mode** | Every house type has the right % |
| House builder | Plot cost + construction + extras | Admin's tax rows on construction only | Rows default to **IGST 0%**. Set the correct type and rate (usually CGST + SGST for a same-state property) |

- **Invoices and receipts show the company GSTIN but no GST breakup.** Ask your CA; this is likely needed for houses.
- Discounts are taken off the GST-inclusive total; GST is not recalculated. CA to confirm.
- A 1% TDS figure is shown on every unit purchase (not deducted). Property TDS normally has a ₹50 lakh threshold. CA to confirm.
- Online payment covers only the **first** payment on the website. Instalments are bank transfer or UPI with manual approval. Confirm this is intended.
- Single online payments are capped at ₹5,00,000 unless you change the setting.

## 5. Double-tap and failed-payment tests

In place: button lock, one-time token with a unique database index, 8-second repeat blocker (needs the `request_dedup` table), one open attempt per buyer per project.

| Test | Expected today |
|---|---|
| Double-tap Pay | Pass: one record |
| Two buyers, same plot, same moment | Usually one wins; see "Same sale ID" |
| Close window, retry same plot | **Fail** (#5) |
| Pay, wait 35 minutes, check plot is still taken | **Fail** (#2) |
| Pay, close browser at once | **Delayed**: only the cron sweep or admin reconcile records it (#1) |
| Fail once, succeed in the same window | Passes now, **fails once the webhook is switched on** unless #4 is fixed |
| Double-click admin approval | Pass for one user; two users at once is unguarded |

## 6. Switching Razorpay to live

1. Fix items 1 to 5 and test them with the **test** keys first.
2. Razorpay account: finish business KYC and activation, register the live website address, ask for the per-payment limit you need.
3. In **Live mode**, create API keys.
4. In **Live mode**, add a webhook: `https://YOUR-DOMAIN/payments/gateway-webhook`, a new secret, events `payment.captured`, `payment.authorized`, `payment.failed`.
5. Set payment capture to **automatic**.
6. Enter Key ID, Secret and Webhook Secret in **Settings → Integrations**. These override `.env`, so replace any test keys saved there. Type them yourself; do not commit or chat them.
7. Server `.env`: `CI_ENVIRONMENT = production`, correct `app.baseURL`, `app.forceGlobalSecureRequests = true`, database, `encryption.key`, `EMAIL_USER`, `EMAIL_PASS`, `PAYMENT_CRON_TOKEN`, `NOTIFICATION_CRON_TOKEN`, `RAZORPAY_MAX_ORDER_AMOUNT` if raised.
8. Back up the database, then run migrations.
9. Add cron jobs: payment sweep every 15 minutes (`/cron/payments/abandonStale?token=…`) plus the jobs in `PRODUCTION_DEPLOYMENT.md` §6.
10. Make one small real payment, confirm it in the app, the Razorpay dashboard and the webhook log, then refund it.
11. Rebuild or recopy `build/hostinger` after any fix, so the server does not get old code.

## 7. Services and cost

Public list prices, mostly from third-party pages, checked 26 November 2026. Taxes extra unless stated. Confirm against your own invoices.

| Service | Used for | State in code | Indicative cost |
|---|---|---|---|
| Razorpay | Online payments | Active | 2% per payment + 18% GST on the fee; some card types about 3%. ₹21,000 payment ≈ ₹496; ₹91,000 ≈ ₹2,148. UPI rate: sources differ, check your agreement |
| Hosting (Hostinger, per deployment notes) | Website, database, cron | Planned or active | Business plan about ₹249/month on a 48-month offer, renews about ₹649/month |
| Domain and SSL | Web address | Needed | Per registrar invoice; SSL usually included |
| Gmail SMTP | All app email | Active when `EMAIL_USER` is set | Free, about 500 recipients/day. Workspace about ₹144/user/month (unconfirmed) |
| ZeptoMail | Email (alternative) | Removed in the latest commit | About US$2.50 per 10,000 emails |
| WhatsApp: Tata Tele Smartflo or Meta Cloud API | Messages | Coded, off by default | Meta about ₹0.115 utility/OTP, ₹0.86 marketing per message; Tata platform fee needs a quote |
| SMS | Messages | Settings screen only, nothing sends | ₹0 |
| KYC (e.g. Surepass) | PAN, Aadhaar, bank checks | Dummy only | ₹0 now. A June 2024 Surepass quote showed ₹2 to ₹3.25 per check; get a current one |
| Tranquil CRM | Website enquiry leads | Active when `crm.apiKey` is set | Per your contract |
| Website chatbot (digitalmbg) | Chat widget | Loaded on public pages | Per your contract |
| Google Fonts, cdnjs, jsDelivr, jQuery, Tailwind CDN | Page assets | Active | Free |
| CodeIgniter, Dompdf | Framework, PDFs | Active | Free (open source) |
| GitHub | Code storage | Active | Depends on your plan |
| App push notifications | Mobile alerts | Device tokens stored, no sender found | ₹0 |

**Price sources:** [Razorpay](https://razorpay.com/blog/razorpay-payment-gateway-pricing-explained/) · [Hostinger](https://mohitkoli.in/blog/hostinger-plans-pricing-india-2026) · [Gmail limits](https://www.smartlead.ai/blog/gmail-sending-limits) · [Workspace India](https://techbliss.in/blog/g-suite-email-pricing-india/) · [ZeptoMail](https://www.zoho.com/zeptomail/pricing.html) · [WhatsApp India](https://myoperator.com/blog/whatsapp-business-api-pricing-india-2026) · [Surepass quote (2024)](https://www.scribd.com/document/844125187/Surepass-Proposal-IDCS-India)
