<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Dompdf\Dompdf;
use Dompdf\Options;

class InstallVazirFont extends Command
{
    protected $signature = 'dompdf:install-vazir';
    protected $description = 'Install Vazir font for dompdf';

    public function handle()
    {
        $fontDir = storage_path('fonts/');

        if (!is_dir($fontDir)) {
            mkdir($fontDir, 0755, true);
        }

        $fonts = [
            'vazir_normal_normal' => storage_path('fonts/Vazir.ttf'),
            'vazir_bold_normal'   => storage_path('fonts/Vazir-Bold.ttf'),
        ];

        foreach ($fonts as $name => $path) {
            if (!file_exists($path)) {
                $this->error("فایل پیدا نشد: $path");
                continue;
            }

            $font = \FontLib\Font::load($path);
            $font->parse();
            $font->saveAdobeFontMetrics($fontDir . $name . '.ufm');
            $font->close();

            $this->info("نصب شد: $name");
        }

        // آپدیت کردن font cache
        $options = new Options();
        $options->setFontDir($fontDir);
        $options->setFontCache($fontDir);

        $dompdf = new Dompdf($options);

        $this->info('فونت Vazir با موفقیت نصب شد!');
    }
}