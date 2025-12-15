<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CustomerRequest;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class RequestController extends Controller
{
    public function index()
    {
        $requests = CustomerRequest::with(['service', 'address'])
            ->latest()
            ->paginate(20);

        return view('panel.requests.index', compact('requests'));
    }

    public function show(CustomerRequest $request)
    {
        $request->load(['service', 'address']);

        $files = [
            'national_card_image' => 'کارت ملی',
            'bank_receipt_image'  => 'فیش بانکی',
            'current_panel_image' => 'تصویر پنل سرویس فعلی',
        ];

        $imgExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        return view('panel.requests.show', compact('request', 'files', 'imgExt'));
    }
    public function download(CustomerRequest $request)
    {
        $phone = $request->phone ?: ('request_' . $request->id);

        // مسیر پوشه فایل‌های این کاربر روی disk public
        $dir = 'requests/' . $phone;

        // اسم فایل زیپ
        $zipFileName = $phone . '.zip';

        // ساخت فایل زیپ در storage/app/tmp
        Storage::disk('local')->makeDirectory('tmp');
        $zipPath = storage_path('app/tmp/' . $zipFileName);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Cannot create zip file');
        }

        // 1) CSV اگر وجود داشت
        $csvRel = $dir . '/info.csv';
        if (Storage::disk('public')->exists($csvRel)) {
            $zip->addFromString('info.csv', Storage::disk('public')->get($csvRel));
        }

        // 2) عکس‌ها (هرچی DB ذخیره کرده)
        $imageFields = ['national_card_image', 'bank_receipt_image', 'current_panel_image'];

        foreach ($imageFields as $field) {
            $path = $request->{$field};
            if (!$path) continue;

            if (Storage::disk('public')->exists($path)) {
                $content = Storage::disk('public')->get($path);
                $zip->addFromString('images/' . basename($path), $content);
            }
        }

        $zip->close();

        // دانلود + حذف بعد از ارسال
        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }
}
