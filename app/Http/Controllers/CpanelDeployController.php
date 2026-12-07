<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CpanelDeployController extends Controller
{
    /**
     * Verify authorization via secret key from .env or session.
     */
    protected function authorizeRequest(Request $request): bool
    {
        $setupKey = (string) env('CPANEL_SETUP_KEY', '');
        $providedKey = $request->query('key') ?? $request->input('key');

        if (auth()->check() && (auth()->user()->role === 'super_admin' || auth()->user()->role === 'admin')) {
            return true;
        }

        // Key login works only when a strong key (12+ chars) is set in .env
        return strlen($setupKey) >= 12 && !empty($providedKey) && hash_equals($setupKey, (string) $providedKey);
    }

    /**
     * Deployment dashboard for cPanel hosting.
     */
    public function dashboard(Request $request)
    {
        if (!$this->authorizeRequest($request)) {
            return response()->view('cpanel.unauthorized', [], 403);
        }

        $key = $request->query('key') ?? '';

        // Check DB Connection
        $dbConnected = false;
        $dbError = null;
        try {
            DB::connection()->getPdo();
            $dbConnected = true;
        } catch (\Exception $e) {
            $dbError = $e->getMessage();
        }

        // Check Storage Link
        $storageLinked = File::exists(public_path('storage'));

        // Check Directory Permissions
        $storageWritable = is_writable(storage_path());
        $bootstrapWritable = is_writable(base_path('bootstrap/cache'));
        $lastError = $this->lastLoggedError();
        $pendingMigrations = $this->pendingMigrations();

        return view('cpanel.dashboard', compact(
            'lastError',
            'pendingMigrations',
            'key',
            'dbConnected',
            'dbError',
            'storageLinked',
            'storageWritable',
            'bootstrapWritable'
        ));
    }

    /**
     * The most recent ERROR entry from storage/logs (message + first lines of the trace).
     */
    protected function lastLoggedError(): ?array
    {
        $files = glob(storage_path('logs/*.log')) ?: [];
        if (!$files) {
            return null;
        }
        usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));
        $file = $files[0];

        // Read only the end of the file (logs can be large)
        $size = filesize($file);
        $fh = fopen($file, 'r');
        fseek($fh, max(0, $size - 200000));
        $tail = stream_get_contents($fh);
        fclose($fh);

        if (!preg_match_all('/^\[(\d{4}-\d{2}-\d{2} [\d:]+)\] \w+\.(ERROR|CRITICAL|EMERGENCY|ALERT): (.*)$/m', $tail, $m, PREG_OFFSET_CAPTURE)) {
            return null;
        }
        $i = count($m[0]) - 1;
        $start = $m[0][$i][1];
        $block = substr($tail, $start, 6000);
        $lines = array_slice(explode("\n", $block), 0, 25);

        // Hide anything that looks like a password or key
        $text = preg_replace('/(password|passwd|secret|key|token)([\'"]?\s*[=:>]+\s*)[^\s,\'")]+/i', '$1$2***', implode("\n", $lines));

        return ['time' => $m[1][$i][0], 'file' => basename($file), 'text' => $text];
    }

    /**
     * Migration files that have not been run yet.
     */
    protected function pendingMigrations(): array
    {
        try {
            $ran = \Illuminate\Support\Facades\DB::table('migrations')->pluck('migration')->all();
        } catch (\Throwable $e) {
            return [];
        }
        $files = array_map(fn ($f) => basename($f, '.php'), glob(database_path('migrations/*.php')) ?: []);

        return array_values(array_diff($files, $ran));
    }

    /**
     * Run migrations.
     */
    public function migrate(Request $request)
    {
        if (!$this->authorizeRequest($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            $output = Artisan::output();
            return back()->with('success', "ডাটাবেজ মাইগ্রেশন সম্পন্ন হয়েছে:\n" . $output);
        } catch (\Exception $e) {
            return back()->with('error', 'মাইগ্রেশন ব্যর্থ হয়েছে: ' . $e->getMessage());
        }
    }

    /**
     * Run seeders (sample data and admin accounts).
     */
    public function seed(Request $request)
    {
        if (!$this->authorizeRequest($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        try {
            Artisan::call('db:seed', ['--force' => true]);
            $output = Artisan::output();
            return back()->with('success', "ডাটাবেজ সিডার সম্পন্ন হয়েছে:\n" . $output);
        } catch (\Exception $e) {
            return back()->with('error', 'সিডার ব্যর্থ হয়েছে: ' . $e->getMessage());
        }
    }

    /**
     * Create storage symlink.
     */
    public function storageLink(Request $request)
    {
        if (!$this->authorizeRequest($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        try {
            if (File::exists(public_path('storage'))) {
                File::delete(public_path('storage'));
            }

            Artisan::call('storage:link');
            return back()->with('success', 'স্টোরেজ সিমলিংক (Storage Link) সফলভাবে তৈরি হয়েছে!');
        } catch (\Exception $e) {
            // Fallback manual symlink / folder copy if symlink function disabled on shared host
            try {
                @symlink(storage_path('app/public'), public_path('storage'));
                return back()->with('success', 'স্টোরেজ লিংক ম্যানুয়ালি সম্পন্ন হয়েছে!');
            } catch (\Exception $ex) {
                return back()->with('error', 'স্টোরেজ লিংক ব্যর্থ: ' . $ex->getMessage());
            }
        }
    }

    /**
     * Clear and optimize caches.
     */
    public function optimize(Request $request)
    {
        if (!$this->authorizeRequest($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        try {
            Artisan::call('optimize:clear');
            Artisan::call('optimize');
            return back()->with('success', 'ক্যাশ সম্পূর্ণ ক্লিয়ার ও অ্যাপ্লিকেশন অপটিমাইজ করা হয়েছে!');
        } catch (\Exception $e) {
            return back()->with('error', 'অপটিমাইজেশন ব্যর্থ: ' . $e->getMessage());
        }
    }
}
