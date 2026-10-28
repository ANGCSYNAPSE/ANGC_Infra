# Nivara Grand hierarchy review

Reviewed against the working-tree code on 27 October 2026, including existing uncommitted changes. No application code was modified for this task. Live database configuration and deployed behavior were not tested.

The two supplied reference PDFs determine the numbered, nested checklist presentation. Existing matching HTML references in docs/ were used as the structural starting point. Reference wording was adapted for Nivara Grand, including current plot/housing setup, price components, milestone plans and conditional access. The hierarchy is a screen/action guide, not an API inventory or an authorization audit.

Primary implementation evidence:
- app/Config/Routes.php: reachable controllers and screens.
- app/Views/layouts/sidemenu.php and settingsnav.php: menu order and role gates. Payments is commented out in the member sidebar; its available screen is described under Property rather than as a visible menu item.
- app/Controllers/AuthController.php; CheckoutController.php; FrontController.php: login, account setup and canonical Nivara Grand public page.
- app/Views/layouts/user_dashboard.php; dashboard.php; dashboard/_staff_dashboard.php: dashboard cards and role-specific work.
- app/Views/projects/createform.php; app/Controllers/ProjectController.php: current create/edit form (both paths use createform), plot/housing configuration and pricing.
- app/Views/properties/purchase.php; app/Controllers/PropertyController.php; app/Services/PurchaseGatewayService.php: selection, review and payment flow.
- app/Services/MilestonePlanService.php: optional plot stages, housing stages and fallback templates. Saved project stages override defaults.
- app/Views/settings/paymentplans.php: configurable plan terms; older reference plan quantities/dates are not presented as universal rules.
- app/Controllers/ProjectPlotController.php; app/Models/ProjectPlotModel.php; app/Views/plots/: inventory, phases, maps, schedule and khasra assignment.
- app/Views/payments/member_ledger.php; app/Controllers/PaymentController.php: ledger and payment processing.
- app/Services/PenaltyService.php: configurable penalty rates rather than a fixed universal percentage.

Other shared areas were cross-checked against route groups, active sidebar entries and available current views: user/profile management, banks, teams, income, withdrawals, registry, credit notes, notifications and settings. Old/dated copies of application files are not treated as active screens.

Editable HTML companions are supplied alongside both PDFs. Rebuild source: tmp/pdfs/build_hierarchies.py.
