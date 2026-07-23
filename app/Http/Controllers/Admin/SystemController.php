<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class SystemController extends Controller
{
    public function backup()
    {
        try {
            Artisan::call('backup:run', ['--only-db' => true]);
            
            $backupFiles = Storage::disk('local')->files('backups');
            $latestBackup = last($backupFiles);
            
            return back()->with('success', 'بکاپ با موفقیت گرفته شد.')->with('backup_file', $latestBackup);
        } catch (\Exception $e) {
            return back()->with('error', 'خطا در گرفتن بکاپ: ' . $e->getMessage());
        }
    }
    
    public function update()
    {
        try {
            Artisan::call('down', ['--retry' => 60]);
            
            Artisan::call('migrate', ['--force' => true]);
            
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            
            Artisan::call('up');
            
            return back()->with('success', 'سیستم با موفقیت بروزرسانی شد.');
        } catch (\Exception $e) {
            Artisan::call('up');
            return back()->with('error', 'خطا در بروزرسانی: ' . $e->getMessage());
        }
    }
}