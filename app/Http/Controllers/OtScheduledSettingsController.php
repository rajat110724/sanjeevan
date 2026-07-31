<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;

class OtScheduledSettingsController extends Controller
{
    public function index()
    {
        $meta = otScheduledSettingsMeta();

        return view('masters.ot-scheduled-settings', [
            'approvalRequired' => (int) ($meta['approval_required'] ?? 1) === 1,
            'updatedAt' => !empty($meta['updated_at']) ? (string) $meta['updated_at'] : null,
        ]);
    }

    public function update(Request $request)
    {
        $approvalRequired = $request->input('approval_required', '0') === '1' ? 1 : 0;

        saveOtScheduledSettings([
            'approval_required' => $approvalRequired,
            'updated_at' => now()->format('d/m/Y H:i'),
            'updated_by' => Session::get('UserId'),
        ]);

        return redirect('/otScheduledSettings')->with('success', 'OT Scheduled settings updated successfully.');
    }
}
