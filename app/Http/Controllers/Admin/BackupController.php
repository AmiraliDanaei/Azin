<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    // صفحه اصلی مدیریت بکاپ (لیست بکاپ‌ها)
    public function index()
    {
        $disk = Storage::disk('local');
        $backupPath = 'HRDC_System';
        
        $backups = [];
        if ($disk->exists($backupPath)) {
            $files = $disk->files($backupPath);
            foreach ($files as $file) {
                if (str_ends_with($file, '.zip')) {
                    $backups[] = [
                        'name' => basename($file),
                        'size' => $disk->size($file),
                        'last_modified' => $disk->lastModified($file),
                        'path' => $file,
                    ];
                }
            }
            usort($backups, fn($a, $b) => $b['last_modified'] <=> $a['last_modified']);
        }
        
        return view('admin.backups.index', compact('backups'));
    }
    
    // گرفتن بکاپ جدید (نسخه اصلاح شده با exec)
    public function create()
    {
        try {
            // مسیر مستقیم PHP در XAMPP
            $phpPath = 'D:\Xampp\php\php.exe';
            
            // مسیر پروژه
            $projectPath = base_path();
            
            // دستور بکاپ
            $command = '"' . $phpPath . '" "' . $projectPath . '\artisan" backup:run 2>&1';
            
            // اجرای دستور
            exec($command, $output, $returnCode);
            
            if ($returnCode === 0) {
                return redirect()->route('admin.backups.index')
                    ->with('success', '✅ بکاپ با موفقیت گرفته شد.');
            } else {
                return redirect()->route('admin.backups.index')
                    ->with('error', '❌ خطا در گرفتن بکاپ: ' . implode("\n", $output));
            }
            
        } catch (\Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', '❌ خطا: ' . $e->getMessage());
        }
    }
    
    // دانلود بکاپ
    public function download($filename)
    {
        $disk = Storage::disk('local');
        $backupPath = 'HRDC_System/' . $filename;
        
        if ($disk->exists($backupPath)) {
            return $disk->download($backupPath, $filename);
        }
        
        return redirect()->route('admin.backups.index')
            ->with('error', '❌ فایل بکاپ یافت نشد.');
    }
    
    // حذف بکاپ
    public function destroy($filename)
    {
        $disk = Storage::disk('local');
        $backupPath = 'HRDC_System/' . $filename;
        
        if ($disk->exists($backupPath)) {
            $disk->delete($backupPath);
            return redirect()->route('admin.backups.index')
                ->with('success', '✅ بکاپ با موفقیت حذف شد.');
        }
        
        return redirect()->route('admin.backups.index')
            ->with('error', '❌ فایل بکاپ یافت نشد.');
    }
    
    // نمایش فرم ریستور بکاپ
    public function restoreForm()
    {
        $disk = Storage::disk('local');
        $backupPath = 'HRDC_System';
        
        $backups = [];
        if ($disk->exists($backupPath)) {
            $files = $disk->files($backupPath);
            foreach ($files as $file) {
                if (str_ends_with($file, '.zip')) {
                    $backups[] = [
                        'name' => basename($file),
                        'size' => $disk->size($file),
                        'last_modified' => $disk->lastModified($file),
                        'path' => $file,
                    ];
                }
            }
            usort($backups, fn($a, $b) => $b['last_modified'] <=> $a['last_modified']);
        }
        
        return view('admin.backups.restore', compact('backups'));
    }
    
    // اجرای ریستور بکاپ
    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|string',
            'confirm' => 'required|accepted',
        ]);
        
        $filename = $request->backup_file;
        $disk = Storage::disk('local');
        $backupPath = 'HRDC_System/' . $filename;
        
        if (!$disk->exists($backupPath)) {
            return redirect()->route('admin.backups.index')
                ->with('error', '❌ فایل بکاپ یافت نشد.');
        }
        
        try {
            // ایجاد پوشه موقت
            $tempPath = storage_path('app/temp/restore_' . time());
            if (!is_dir($tempPath)) {
                mkdir($tempPath, 0777, true);
            }
            
            // کپی فایل بکاپ به پوشه موقت
            $zipPath = $tempPath . '/' . $filename;
            file_put_contents($zipPath, $disk->get($backupPath));
            
            // Extract فایل Zip
            $zip = new \ZipArchive();
            if ($zip->open($zipPath) === TRUE) {
                $zip->extractTo($tempPath);
                $zip->close();
            }
            
            // ریستور دیتابیس
            $sqlFiles = glob($tempPath . '/db-dumps/*.sql');
            if (!empty($sqlFiles)) {
                $sql = file_get_contents($sqlFiles[0]);
                \DB::unprepared($sql);
            }
            
            // ریستور فایل‌ها (عکس‌ها)
            $photosPath = $tempPath . '/public/uploads/employees/photos';
            if (is_dir($photosPath)) {
                $destinationPath = public_path('uploads/employees/photos');
                if (!is_dir($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $files = scandir($photosPath);
                foreach ($files as $file) {
                    if ($file != '.' && $file != '..') {
                        copy($photosPath . '/' . $file, $destinationPath . '/' . $file);
                    }
                }
            }
            
            // پاک کردن پوشه موقت
            $this->deleteDirectory($tempPath);
            
            return redirect()->route('admin.backups.index')
                ->with('success', '✅ بکاپ با موفقیت ریستور شد.');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', '❌ خطا در ریستور بکاپ: ' . $e->getMessage());
        }
    }
    
    // متد کمکی برای حذف پوشه
    private function deleteDirectory($dir)
    {
        if (!file_exists($dir)) {
            return true;
        }
        if (!is_dir($dir)) {
            return unlink($dir);
        }
        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }
            if (!$this->deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }
        }
        return rmdir($dir);
    }
}