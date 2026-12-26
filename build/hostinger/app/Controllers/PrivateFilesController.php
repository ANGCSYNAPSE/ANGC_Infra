<?php

namespace App\Controllers;

use App\Services\PrivateFileMover;

/** Admin button: move documents that older code saved in the web folder into private storage. */
class PrivateFilesController extends BaseController
{
    public function move()
    {
        try {
            $r = (new PrivateFileMover())->run();
        } catch (\Throwable $e) {
            log_message('error', 'Moving old documents failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Could not move the old documents. Please check the server log.');
        }

        return redirect()->back()->with('success', 'Moved ' . $r['moved'] . ' document record(s) to private storage.'
            . ($r['missing'] ? ' ' . $r['missing'] . ' record(s) point at files that are not on this server.' : ''));
    }
}
