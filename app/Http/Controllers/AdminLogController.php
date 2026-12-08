<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\File;

/**
 * Super admin: read the error log (laravel*.log) and the security log (security*.log) in the browser.
 */
class AdminLogController extends Controller
{
    /** Only the end of each file is read, so a huge log never slows the page. */
    protected const READ_BYTES = 3 * 1024 * 1024;

    protected const TYPES = [
        'errors' => ['label' => '⚠️ এরর লগ', 'pattern' => 'laravel*.log'],
        'registration' => ['label' => '📝 রেজিস্ট্রেশন লগ', 'pattern' => 'registration*.log'],
        'security' => ['label' => '🛡️ সিকিউরিটি লগ (কে কী চেষ্টা করেছে)', 'pattern' => 'security*.log'],
    ];

    public function index(Request $request)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন লগ দেখতে পারেন।');

        $type = array_key_exists($request->input('type'), self::TYPES) ? $request->input('type') : 'errors';
        $files = $this->files($type);
        $file = in_array($request->input('file'), $files, true) ? $request->input('file') : ($files[0] ?? null);

        $entries = $file ? $this->parse(storage_path('logs/' . $file)) : collect();

        if ($level = $request->input('level')) {
            $entries = $entries->where('level', strtoupper($level));
        }
        if ($q = trim((string) $request->input('q'))) {
            $entries = $entries->filter(fn ($e) => stripos($e['message'] . ' ' . $e['detail'], $q) !== false);
        }

        $levels = ['ERROR', 'CRITICAL', 'WARNING', 'INFO', 'DEBUG'];
        $counts = $entries->countBy('level');

        $page = Paginator::resolveCurrentPage();
        $paged = new LengthAwarePaginator($entries->forPage($page, 40)->values(), $entries->count(), 40, $page,
            ['path' => $request->url(), 'query' => $request->query()]);

        return view('admin.logs.index', [
            'types' => self::TYPES, 'type' => $type, 'files' => $files, 'file' => $file,
            'entries' => $paged, 'levels' => $levels, 'counts' => $counts,
            'size' => $file ? File::size(storage_path('logs/' . $file)) : 0,
        ]);
    }

    /** Empty one log file (the file stays, so logging keeps working). */
    public function clear(Request $request)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন লগ মুছতে পারেন।');
        $type = array_key_exists($request->input('type'), self::TYPES) ? $request->input('type') : 'errors';
        $file = (string) $request->input('file');
        abort_unless(in_array($file, $this->files($type), true), 404);

        File::put(storage_path('logs/' . $file), '');

        return redirect()->route('admin.logs.index', ['type' => $type])->with('success', "{$file} খালি করা হয়েছে।");
    }

    /** Log files of one type, newest first (file names only, never a path from the request). */
    protected function files(string $type): array
    {
        $paths = glob(storage_path('logs/' . self::TYPES[$type]['pattern'])) ?: [];
        usort($paths, fn ($a, $b) => filemtime($b) <=> filemtime($a));

        return array_map('basename', $paths);
    }

    /** Split the log into entries: [time, level, message, detail], newest first. */
    protected function parse(string $path)
    {
        $size = @filesize($path) ?: 0;
        $fh = @fopen($path, 'rb');
        if (!$fh) {
            return collect();
        }
        if ($size > self::READ_BYTES) {
            fseek($fh, -self::READ_BYTES, SEEK_END);
            fgets($fh); // skip the partial first line
        }
        $text = stream_get_contents($fh);
        fclose($fh);

        $parts = preg_split('/^(?=\[\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2})/m', $text, -1, PREG_SPLIT_NO_EMPTY);
        $out = [];
        foreach ($parts as $raw) {
            if (!preg_match('/^\[([^\]]+)\]\s+\w+\.(\w+):\s?(.*)$/s', $raw, $m)) {
                continue;
            }
            $body = trim($m[3]);
            $firstLine = strtok($body, "\n");
            // message = text before the JSON context; detail = the rest (context / stack trace)
            $message = $firstLine;
            $detail = trim(substr($body, strlen($firstLine)));
            if (preg_match('/^(.*?)\s(\{.*|\[.*)$/s', $firstLine, $mm)) {
                $message = $mm[1];
                $detail = trim($mm[2] . "\n" . $detail);
            }
            $out[] = [
                'time' => $m[1],
                'level' => strtoupper($m[2]),
                'message' => mb_substr($message, 0, 500),
                'detail' => mb_substr($this->pretty($detail), 0, 8000),
            ];
        }

        return collect(array_reverse($out));
    }

    /** Context JSON shown as readable lines (ip: …, url: …). */
    protected function pretty(string $detail): string
    {
        $json = json_decode(strtok($detail, "\n") ?: '', true);
        if (is_array($json) && !isset($json['exception'])) {
            return collect($json)->map(fn ($v, $k) => $k . ': ' . (is_bool($v) ? ($v ? 'yes' : 'no') : (is_scalar($v) || $v === null ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE))))
                ->implode("\n");
        }

        return str_replace(['\\n', '\\"', '\\/'], ["\n", '"', '/'], $detail);
    }
}
