
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white p-2 rounded-top">
                <h2 class="h4 mb-0">Create New Project</h2>
            </div>
            <div class="card-body p-4">
                <form action="/projects/update/<?= $project['id'] ?>" method="post">
                    <div class="row g-3 mb-3">
                        <?= csrf_field() ?>
                        <!-- Hidden input for the project ID -->
                        <input type="hidden" name="id" value="<?= $project['id'] ?>">
                        <div class="col-md-3">
                            <label for="project_name" class="form-label">Project Name</label>
                            <input type="text" name="project_name" id="project_name" class="form-control" maxlength="100" value="<?= (isset($project['project_name'])? $project['project_name'] : '') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="khasra_number" class="form-label">Khasra Numbers (comma-separated)</label>
                            <input type="text" name="khasra_number" id="khasra_number" value="<?= (isset($project['khasra_number'])? implode(',', $project['khasra_number']) : '') ?>" placeholder="e.g., 123,456,789" maxlength="100" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label for="project_size" class="form-label">Project Size (in Sq. Meters)</label>
                            <input type="number" step="0.01" name="project_size" id="project_size" value="<?= (isset($project['project_size'])? $project['project_size'] : '') ?>" class="form-control" maxlength="5" required>
                        </div>
                        <div class="col-md-2">
                            <label for="project_size_unit" class="form-label">Project Size Unit</label>
                            <input type="text" name="project_size_unit" id="project_size_unit" value="<?= (isset($project['project_size_unit'])? $project['project_size_unit'] : '') ?>" placeholder="e.g., Sq. Meters" class="form-control" maxlength="10" required>
                        </div>
                        <div class="col-md-2">
                            <label for="total_units" class="form-label">Total Units</label>
                            <input type="number" name="total_units" id="total_units" value="<?= (isset($project['total_units'])? $project['total_units'] : '') ?>" class="form-control" maxlength="4" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        
                        <div class="col-md-2">
                            <label for="unit_base_price" class="form-label">Unit Base Price</label>
                            <input type="number" step="0.01" name="unit_base_price" id="unit_base_price" value="<?= (isset($project['unit_base_price'])? $project['unit_base_price'] : '') ?>" class="form-control" maxlength="7" required>
                        </div>
                        <div class="col-md-2">
                            <label for="project_base_percent" class="form-label">Project Share Percentage</label>
                            <input type="number" step="0.01" name="project_base_percent" id="project_base_percent" value="<?= (isset($project['project_base_percent'])? $project['project_base_percent'] : '') ?>" class="form-control" maxlength="5" required>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3 mt-3 mt-sm-0">
                                <label class="form-label">Price Increase Unit</label>
                                <select data-plugin="customselect" class="form-select" name="price_increase_unit" id="price_increase_unit">
                                    <option value="percentage" <?= ((isset($project['price_increase_unit']) && (isset($project['price_increase_unit']) == 'percentage'))? 'selected' : '') ?>>Percentage %</option>
                                    <option value="amount" <?= ((isset($project['price_increase_unit']) && (isset($project['price_increase_unit']) == 'amount'))? 'selected' : '') ?>>Amount in INR</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label for="price_increase_value" class="form-label">Price Increase Value</label>
                            <input type="number" name="price_increase_value" id="price_increase_value" value="<?= (isset($project['price_increase_value'])? $project['price_increase_value'] : '') ?>" class="form-control" maxlength="5" required>
                        </div>
                        <div class="col-md-2">
                            <label for="price_increase_threshold" class="form-label">Price Increase Threshold (No. of Sold Units)</label>
                            <input type="number" name="price_increase_threshold" id="price_increase_threshold" value="<?= (isset($project['price_increase_threshold'])? $project['price_increase_threshold'] : '') ?>" class="form-control" maxlength="5" required>
                        </div>
                        <div class="col-md-2">
                            <label for="min_withdrawal_value" class="form-label">Min Withdrawal Value</label>
                            <input type="text" name="min_withdrawal_value" id="min_withdrawal_value" class="form-control" maxlength="7" value="<?= (isset($project['min_withdrawal_value'])? $project['min_withdrawal_value'] : '') ?>" required onkeypress="return isNumberKey(event)">
                            <small>Minimum Amount User can withdraw</small>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        
                    </div>

                    <div class="mb-3">
                        <label for="project_address" class="form-label">Project Address</label>
                        <input type="text" name="project_address" id="project_address" value="<?= (isset($project['project_address'])? $project['project_address'] : '') ?>" maxlength="250" class="form-control" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" name="city" id="city" value="<?= (isset($project['city'])? $project['city'] : '') ?>" class="form-control" maxlength="100" required>
                        </div>
                        <div class="col-md-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" name="state" id="state" value="<?= (isset($project['state'])? $project['state'] : '') ?>" class="form-control" maxlength="100" required>
                        </div>
                        <div class="col-md-3">
                            <label for="pin_code" class="form-label">Pin Code</label>
                            <input type="text" name="pin_code" id="pin_code" value="<?= (isset($project['pin_code'])? $project['pin_code'] : '') ?>" class="form-control" maxlength="100" required>
                        </div>
                        <div class="col-md-3">
                            <label for="country" class="form-label">Country</label>
                            <input type="text" name="country" id="country" value="<?= (isset($project['country'])? $project['country'] : '') ?>" class="form-control" Value="IN" readonly>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        
                    </div>

                    
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-1">Project Description</h4>
                                    <input type="hidden" name="description" id="description">
                                    <div id="snow-editor" style="height: 300px;">
                                        <?= (isset($project['description'])? $project['description'] : '') ?>
                                        
                                    </div> <!-- end Snow-editor-->
                                </div>
                            </div> <!-- end card-->
                        </div> <!-- end col-->
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="location" class="form-label">Location (Google Maps URL)</label>
                            <input type="text" name="location" id="location" value="<?= (isset($project['location'])? $project['location'] : '') ?>" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="map" class="form-label">Map (Embed Code or URL)</label>
                            <textarea name="map" id="map" rows="5" class="form-control"><?= (isset($project['map'])? $project['map'] : '') ?></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="project_images" class="form-label">Project Images (comma-separated URLs)</label>
                        <input type="text" name="project_images" id="project_images" value="<?= (isset($project['project_images'])? implode(',', $project['project_images']) : '') ?>" placeholder="e.g., http://img1.com,http://img2.com" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Update Project</button>
                </form>
            </div>
        </div>
