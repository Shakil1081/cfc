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

        return view('cpanel.dashboard', compact(
            'key',
            'dbConnected',
            'dbError',
            'storageLinked',
            'storageWritable',
            'bootstrapWritable'
        ));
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
