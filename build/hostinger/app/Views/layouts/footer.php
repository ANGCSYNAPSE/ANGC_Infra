<!-- Footer Start -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-lg-3 footer-credit order-2 order-xl-1">
                                <script>document.write(new Date().getFullYear())</script> &copy; ANGC Infra powered by <a href="https://www.angcsynapse.com/" target="_blank" rel="noopener noreferrer">ANGC Synapse</a>
                            </div>
                            <div class="col-lg-9 order-1 order-xl-2">
                                <div class="text-lg-end footer-links footer-links-oneline">
                                    <a href="/">ANGC Infra Home</a>
                                    <a href="/about">About Us</a>
                                    <a href="/tnc">Terms & Conditions</a>
                                    <a href="/privacy">Privacy Policy</a>
                                    <a href="/cookie-policy">Cookie Policy</a>
                                    <a href="#" onclick="if(window.gsiplCookiePrefs){return window.gsiplCookiePrefs();}return false;">Cookie Preferences</a>
                                    <a href="/refund">Return Policy</a>
                                    <!-- <a href="javascript:void(0);">FAQ / Help</a> -->
                                    <a href="/contact">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
                <style>
                    .footer-credit { white-space: nowrap; }
                    .footer-links-oneline { display: flex !important; justify-content: flex-end; align-items: center; gap: 18px !important; white-space: nowrap; }
                    .footer-links-oneline a { margin: 0 !important; color: #8e8e93 !important; font-size: .78rem; }
                    .footer-links-oneline a:hover { color: #4a4a4f !important; }
                    .footer-links-oneline a + a { margin-left: 18px !important; }
                    @media (max-width: 1199px) { .footer-links-oneline { justify-content: flex-start; flex-wrap: wrap; white-space: normal; gap: 8px 18px !important; } .footer-links-oneline a + a { margin-left: 0 !important; } }
                    /* tablets (768-1199px): all links on one line */
                    @media (min-width: 768px) and (max-width: 1199.98px) { html body .footer-links-oneline { flex-wrap: nowrap !important; white-space: nowrap !important; gap: 10px !important; } html body .footer-links-oneline a { font-size: .7rem; } }
                    /* phones, tablets and iPad landscape (below 1200px): links first, the credit line under them, everything centred, with room above */
                    @media (max-width: 1199.98px) { html body .footer { position: static !important; left: auto !important; right: auto !important; bottom: auto !important; margin-top: 28px; padding: 18px 12px 14px !important; } html body:not(.ng-none) .content-page { padding-bottom: 12px !important; } .footer .row > div { text-align: center !important; flex: 0 0 100% !important; width: 100% !important; max-width: 100% !important; } .footer-links-oneline { justify-content: center !important; } .footer-credit { margin-top: 10px; white-space: normal; } }
                </style>
                <!-- end Footer -->

                <!-- JavaScript for handling the copy action --> 
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        /**
                         * Shows the copy success toast.
                         */
                        const showToast = () => {
                            const myToastEl = document.getElementById('myToast');
                            if (myToastEl) {
                                new bootstrap.Toast(myToastEl, { delay: 2000 }).show();
                            }
                        };

                        /**
                         * Helper function to attach copy logic safely.
                         * Uses modern Clipboard API with silent execCommand fallback.
                         * Skips silently if the button does not exist in the DOM.
                         * @param {string} btnId - The ID of the button
                         */
                        const setupCopyButton = (btnId) => {
                            // When the referral QR/share sheet is active it takes over these
                            // buttons (copy is one of its options), so skip the copy binding.
                            if (window.__refShareEnabled) return;
                            const btn = document.getElementById(btnId);
                            if (!btn) return; // Button not rendered by PHP — skip silently

                            btn.addEventListener('click', () => {
                                const text = btn.dataset.id;

                                if (navigator.clipboard && window.isSecureContext) {
                                    // Modern API (HTTPS / localhost)
                                    navigator.clipboard.writeText(text).then(showToast);
                                } else {
                                    // Silent fallback for non-secure contexts
                                    const ta = document.createElement('textarea');
                                    ta.value = text;
                                    ta.style.cssText = 'position:absolute;left:-9999px;top:-9999px;';
                                    document.body.appendChild(ta);
                                    ta.focus();
                                    ta.select();
                                    document.execCommand('copy'); // legacy — only reached when Clipboard API unavailable
                                    document.body.removeChild(ta);
                                    showToast();
                                }
                            });
                        };

                        // Initialize all potential buttons safely (missing buttons are skipped silently)
                        setupCopyButton('copyInButton');   // Topbar Investor
                        setupCopyButton('copyBrButton');   // Topbar Broker
                        setupCopyButton('copyIn2Button');  // Mobile Sidebar Investor
                        setupCopyButton('copyBr2Button');  // Mobile Sidebar Broker
                        setupCopyButton('copyBr3Button');  // Admin: My Team › Direct Team
                    });
                </script>

                <!-- Cookie consent (DPDP Act, 2023) -->
                <?= view('partials/cookie_consent') ?>

<?= view('partials/confirm_dialog') ?>
