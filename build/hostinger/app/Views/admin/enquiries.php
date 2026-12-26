<?= view('layouts/header'); ?>

<link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
<script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
<style>
    #enquiries-table th, #enquiries-table td { padding: 10px 12px; vertical-align: top; }
    #enquiries-table thead th { white-space: nowrap; }
    #enquiries-table .wrap { min-width: 170px; max-width: 260px; white-space: normal; }
    #enquiries-table td:nth-child(4) { min-width: 120px; }
</style>
</head>

<body>
    <div id="wrapper">

        <?= view('layouts/topbar'); ?>

        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Website Enquiries</h4>
                            </div>
                        </div>
                    </div>

                    <?= view('layouts/_alerts') ?>

                    <?php if (! $ready): ?>
                        <div class="alert alert-warning">The enquiries table is not in the database yet. Run the latest database update.</div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-3">Enquiry forms on the website, newest first.</p>
                            <div class="table-responsive">
                                <table id="enquiries-table" class="table table-striped table-hover w-100">
                                    <thead>
                                        <tr>
                                            <th>Received</th>
                                            <th>Name</th>
                                            <th>Contact</th>
                                            <th>Wants</th>
                                            <th>Details</th>
                                            <th>CRM</th>
                                            <th>Status</th>
                                            <th>From</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($rows as $r): ?>
                                            <?php
                                                $details = array_filter([
                                                    $r['visit_date'] !== '' ? 'Visit ' . $r['visit_date'] . ' ' . $r['visit_window'] : '',
                                                    $r['size'] !== '' ? 'Plot ' . $r['size'] . ' sq. yd.' : '',
                                                    $r['timeline'] !== '' ? 'Buying: ' . $r['timeline'] : '',
                                                    $r['heard'] !== '' ? 'Found us: ' . $r['heard'] : '',
                                                    (string) $r['message'],
                                                ]);
                                                $campaign = trim($r['utm_source'] . ' ' . $r['utm_campaign']);
                                                $badge    = ['sent' => 'success', 'failed' => 'danger', 'off' => 'warning', 'skipped' => 'secondary', 'pending' => 'secondary'][$r['crm_status']] ?? 'secondary';
                                            ?>
                                            <tr>
                                                <td data-order="<?= (int) $r['id'] ?>" class="text-nowrap"><?= esc($r['created_at'] ? date('d M Y, h:i A', strtotime($r['created_at'])) : '') ?></td>
                                                <td><?= esc($r['name'] ?: '—') ?></td>
                                                <td class="text-nowrap"><a href="tel:<?= esc($r['phone'], 'attr') ?>"><?= esc($r['phone']) ?></a><?= $r['email'] !== '' ? '<br><small>' . esc($r['email']) . '</small>' : '' ?></td>
                                                <td><?= esc($r['interest']) ?><br><small class="text-muted"><?= esc($r['project']) ?></small></td>
                                                <td class="wrap"><?= implode('<br>', array_map(static fn ($v) => esc($v), $details)) ?></td>
                                                <td data-export="<?= esc(ucfirst($r['crm_status']), 'attr') ?>">
                                                    <span class="badge bg-<?= $badge ?>" title="<?= esc($r['crm_reply'], 'attr') ?>"><?= esc(ucfirst($r['crm_status'])) ?></span>
                                                    <?php if ($r['crm_status'] !== 'sent'): ?>
                                                        <form action="<?= site_url('admin/enquiries/crm/' . (int) $r['id']) ?>" method="post" class="mt-1">
                                                            <?= csrf_field() ?>
                                                            <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Send to CRM</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                                <td data-search="<?= esc($statuses[$r['status']] ?? $r['status'], 'attr') ?>" data-export="<?= esc($statuses[$r['status']] ?? $r['status'], 'attr') ?>">
                                                    <form action="<?= site_url('admin/enquiries/status/' . (int) $r['id']) ?>" method="post">
                                                        <?= csrf_field() ?>
                                                        <select name="status" class="form-select form-select-sm" style="min-width:130px" aria-label="Status" onchange="this.form.submit()">
                                                            <?php foreach ($statuses as $key => $label): ?>
                                                                <option value="<?= $key ?>" <?= $r['status'] === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </form>
                                                </td>
                                                <td><small><?= esc($r['page']) ?><?= $campaign !== '' ? '<br>' . esc($campaign) : '' ?><?= $r['ref'] !== '' ? '<br>Ref ' . esc($r['ref']) : '' ?></small></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
    <script>
    $(function () {
        $('#enquiries-table').DataTable({
            pageLength: 25,
            order: [[0, 'desc']],
            dom: '<"row mb-3"<"col-md-6"B><"col-md-6 d-flex justify-content-end"f>>rtip',
            buttons: [{
                extend: 'excel',
                text: 'Export Excel',
                className: 'btn btn-sm btn-success',
                title: 'Website enquiries',
                exportOptions: {
                    format: {
                        // the CRM and Status cells hold buttons and a dropdown: export their text only
                        body: function (html, row, column, node) {
                            if (node.hasAttribute('data-export')) { return node.getAttribute('data-export'); }
                            return node.innerText.trim();
                        }
                    }
                }
            }],
            language: { search: '', searchPlaceholder: 'Search name, phone, project…', emptyTable: 'No enquiries yet.' }
        });
    });
    </script>
</body>

</html>
