<!-- Footer Start -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                <script>document.write(new Date().getFullYear())</script> &copy; GSIPL by <a href="#">iMolecule</a> 
                            </div>
                            <div class="col-md-6">
                                <div class="text-md-end footer-links d-none d-sm-block">
                                    <a href="/">GSIPL Home</a>
                                    <a href="/about">About Us</a>
                                    <a href="/tnc">Terma & Conditions</a>
                                    <a href="/privacy">Privacy Policy</a>
                                    <a href="/tnc">Return Policy</a>
                                    <!-- <a href="javascript:void(0);">FAQ / Help</a> -->
                                    <a href="/contact">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- end Footer -->

                <!-- JavaScript for handling the copy action --> 
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        /**
                         * Helper function to attach copy logic safely
                         * @param {string} btnId - The ID of the button
                         */
                        const setupCopyButton = (btnId) => {
                            const btn = document.getElementById(btnId);
                            if (!btn) return; // Exit if button doesn't exist (Hidden by PHP)

                            btn.addEventListener('click', () => {
                                try {
                                    const tempTextarea = document.createElement('textarea');
                                    tempTextarea.value = btn.dataset.id;
                                    tempTextarea.style.position = 'absolute';
                                    tempTextarea.style.left = '-9999px';
                                    document.body.appendChild(tempTextarea);

                                    tempTextarea.select();
                                    tempTextarea.setSelectionRange(0, 99999); // Mobile support
                                    document.execCommand('copy');
                                    document.body.removeChild(tempTextarea);

                                    // Show Toast
                                    const myToastEl = document.getElementById('myToast');
                                    if (myToastEl) {
                                        const myToast = new bootstrap.Toast(myToastEl, { delay: 2000 });
                                        myToast.show();
                                    }
                                    console.log(`${btnId} copied successfully`);

                                } catch (err) {
                                    console.error('Failed to copy text: ', err);  
                                }
                            });
                        };

                        // Initialize all potential buttons safely
                        setupCopyButton('copyInButton');   // Topbar Investor
                        setupCopyButton('copyBrButton');   // Topbar Broker
                        setupCopyButton('copyIn2Button');  // Mobile Sidebar Investor
                        setupCopyButton('copyBr2Button');  // Mobile Sidebar Broker
                    });
                </script>