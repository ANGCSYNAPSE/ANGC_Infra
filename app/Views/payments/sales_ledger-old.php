<?= view('layouts/header') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Approved Sales Ledger</h4>
                    <table class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Sale ID</th>
                                <th>Total Received</th>
                                <th>Total TDS</th>
                                <th>TDS Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sales as $sale): 
                                $tdsPending = (strpos($sale['tds_statuses'], 'Pending') !== false);
                            ?>
                            <tr>
                                <td><?= esc($sale['sale_id']) ?></td>
                                <td><?= number_format($sale['total_received'], 2) ?></td>
                                <td><?= number_format($sale['total_tds'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $tdsPending ? 'bg-warning' : 'bg-success' ?>">
                                        <?= $tdsPending ? 'Pending' : 'Received' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= site_url('user/view/' . $sale['id_user']) ?>" class="btn btn-sm btn-info">View User</a>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="reverseSale('<?= $sale['sale_id'] ?>')">Reverse Sale</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function reverseSale(saleId) {
    if (confirm('Are you sure you want to reverse this entire sale? This will return the total payment amount.')) {
        window.location.href = "<?= site_url('payment/reverseSale/') ?>" + saleId;
    }
}
</script>

<?= view('layouts/adminfooter') ?>