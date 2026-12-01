<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    /**
     * Show the General Settings page.
     */
    public function index()
    {
        return view('admin.settings.index');
    }

    /**
     * Save the General Settings.
     */
    public function updateGeneral(Request $request)
    {
        $data = $request->validate([
            'school_name'    => 'required|string|max:255',
            'school_email'   => 'required|email',
            'contact_phone'  => 'required|string|max:20',
            'physical_address' => 'required|string',
        ]);

        // Save simple text settings
        Setting::set('school_name', $data['school_name']);
        Setting::set('school_email', $data['school_email']);
        Setting::set('contact_phone', $data['contact_phone']);
        Setting::set('physical_address', $data['physical_address']);

        // Save toggle settings (checkboxes send "1" when checked, "0" or nothing when unchecked)
        Setting::set('maintenance_mode', $request->has('maintenance_mode') ? '1' : '0');
        Setting::set('public_registration', $request->has('public_registration') ? '1' : '0');
        Setting::set('email_notifications', $request->has('email_notifications') ? '1' : '0');

        return back()->with('status', 'Settings saved successfully.');
    }

    /**
     * Show the Academic Session Settings.
     */
    public function academic()
    {
        return view('admin.settings.academic');
    }

    /**
     * Save Academic Session Settings.
     */
    public function updateAcademic(Request $request)
    {
        $data = $request->validate([
            'current_session' => 'required|string|max:20',
            'current_term'    => 'required|string|max:20',
            'term_start'      => 'required|date',
            'term_end'        => 'required|date',
        ]);

        Setting::set('current_session', $data['current_session']);
        Setting::set('current_term', $data['current_term']);
        Setting::set('term_start', $data['term_start']);
        Setting::set('term_end', $data['term_end']);

        return back()->with('status', 'Academic settings saved.');
    }

    /**
     * Show the Roles & Permissions settings.
     */
    public function roles()
    {
        $roles = \App\Models\Role::with('permissions')->get();
        return view('admin.settings.roles', compact('roles'));
    }

    /**
     * Show the System/Maintenance settings.
     */
    public function system()
    {
        return view('admin.settings.system');
    }
    
    
        /**
     * Clear the application cache.
     */
    public function clearCache()
    {
        try {
            \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            return back()->with('status', 'System cache cleared successfully!');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Cache clear failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Download a full SQL dump of the database.
     */
    public function downloadBackup()
    {
        try {
            $database = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');
            $host     = env('DB_HOST', '127.0.0.1');

            $filename = 'gwiss-backup-' . date('Y-m-d_H-i-s') . '.sql';
            $path     = storage_path('app/' . $filename);

            // Try mysqldump first (fastest & most reliable)
            $command = sprintf(
                'mysqldump --user=%s --password=%s --host=%s %s > %s',
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($host),
                escapeshellarg($database),
                escapeshellarg($path)
            );

            exec($command, $output, $returnCode);

            if ($returnCode !== 0 || !file_exists($path)) {
                // Fallback: Use a simple PHP-based export if mysqldump fails
                throw new \Exception('mysqldump failed or is not installed on this server.');
            }

            return response()->download($path)->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Backup failed: ' . $e->getMessage() . ' You may need to install mysqldump on your server.']);
        }
    }

    /**
     * Toggle Maintenance Mode.
     */
    public function toggleMaintenance()
    {
        if (app()->isDownForMaintenance()) {
            \Illuminate\Support\Facades\Artisan::call('up');
            \App\Models\Setting::set('maintenance_mode', '0');
            return back()->with('status', 'Maintenance mode disabled. The site is now live.');
        } else {
            \Illuminate\Support\Facades\Artisan::call('down', ['--secret' => 'gwiss-admin-access']);
            \App\Models\Setting::set('maintenance_mode', '1');
            return back()->with('status', 'Maintenance mode enabled. You can bypass with /gwiss-admin-access.');
        }
    }
    public function content()
{
    $contents = \App\Models\PageContent::orderBy('page')->orderBy('id')->get()->groupBy('page');
    return view('admin.settings.content', compact('contents'));
}

public function updateContent(Request $request)
{
    $data = $request->validate([
        'contents'   => 'array',
        'contents.*' => 'nullable|string',
    ]);

    $touchedPages = [];

    foreach ($data['contents'] ?? [] as $id => $value) {
        $row = \App\Models\PageContent::find($id);
        if (!$row) continue;

        $row->value = $value;
        if ($row->isDirty()) {
            $row->save();
        }
        $touchedPages[$row->page] = true;
    }

    // Flush cache per page (matches Option 3's key scheme)
    foreach (array_keys($touchedPages) as $page) {
        \Illuminate\Support\Facades\Cache::forget("{$page}_page_content");
    }

    return back()->with('status', 'Content updated successfully. Public site now shows the new text.');
}
}