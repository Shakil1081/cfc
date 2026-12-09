<?php

namespace App\Support;

/** Server-side A4 PDF with the Bangla font (mPDF). Built twice so "পৃষ্ঠা ১ / ৩" prints in Bangla digits. */
class BanglaPdf
{
    public static function download(string $view, array $data, string $title, string $asciiName = 'report.pdf', bool $landscape = false)
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');
        $tmp = storage_path('app/mpdf');
        if (!is_dir($tmp)) {
            @mkdir($tmp, 0775, true);
        }
        $defaults = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDefaults = (new \Mpdf\Config\FontVariables())->getDefaults();

        $build = function (?int $total) use ($view, $data, $title, $tmp, $defaults, $fontDefaults, $landscape) {
            $html = view($view, $data + ['title' => $title])->render();
            $html = strtr($html, ['{PAGENO} / {nbpg}' => '{PAGENO} / ' . ($total ? bn_num($total) : '{nbpg}')]);
            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8', 'format' => $landscape ? 'A4-L' : 'A4',
                'margin_left' => 10, 'margin_right' => 10, 'margin_top' => 32, 'margin_bottom' => 14,
                'margin_header' => 8, 'margin_footer' => 6,
                'tempDir' => $tmp,
                'fontDir' => array_merge($defaults['fontDir'], [resource_path('fonts')]),
                'fontdata' => $fontDefaults['fontdata'] + [
                    'hindsiliguri' => ['R' => 'HindSiliguri-Regular.ttf', 'B' => 'HindSiliguri-Bold.ttf', 'useOTL' => 0xFF],
                ],
                'default_font' => 'hindsiliguri',
            ]);
            $mpdf->SetTitle($title);
            $mpdf->SetAuthor(setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব'));
            $mpdf->PageNumSubstitutions[] = ['from' => 1, 'reset' => 1, 'type' => 'bengali', 'suppress' => 'off'];
            $mpdf->WriteHTML($html);
            return $mpdf;
        };
        $mpdf = $build(count($build(null)->pages));

        $file = preg_replace('~[\\/:*?"<>|]+~u', '-', $title) . '.pdf';

        return response($mpdf->Output('', \Mpdf\Output\Destination::STRING_RETURN), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$asciiName}\"; filename*=UTF-8''" . rawurlencode($file),
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
