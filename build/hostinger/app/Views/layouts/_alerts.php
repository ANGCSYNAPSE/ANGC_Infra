<?php
                                    // Display standard success/error messages set by the Controller
                                    if (session()->getFlashdata('success')):
                                    ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <?= session()->getFlashdata('success') ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php
                                    endif;

                                    if (session()->getFlashdata('error')):
                                    ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <?= session()->getFlashdata('error') ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php
                                    endif;

                                    // Display validation errors passed using with('errors', $this->model->errors())
                                    if (session('errors')):
                                    ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <h5 class="alert-heading">Validation Errors</h5>
                                            <ul class="mb-0">
                                                <?php foreach (session('errors') as $error): ?>
                                                    <li><?= esc($error) ?></li>
                                                <?php endforeach ?>
                                            </ul>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php
                                    endif;
                                    ?>