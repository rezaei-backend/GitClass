<?php

namespace App\Http\Controllers;

use App\Models\CustomerRequest;
use App\Models\Service;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class RequestWizardController extends Controller
{
    // STEP 1: فرم تلفن ثابت
    public function showPhoneForm()
    {
        return view('wizard.phone');
    }

    // STEP 1: پردازش تلفن ثابت (خواندن از CSV)
    public function handlePhoneForm(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'digits:10'],
        ], [
            'phone.required' => 'لطفاً شماره تلفن ثابت را وارد کنید.',
            'phone.digits'   => 'شماره تلفن ثابت باید ۱۰ رقم باشد.',
        ]);

        $inputPhone = $validated['phone'];

        $filePath = storage_path('app/qomphone.csv');

        if (!file_exists($filePath)) {
            return back()->withErrors([
                'phone' => 'فایل qomphone.csv پیدا نشد. مسیر: storage/app/qomphone.csv',
            ])->withInput();
        }

        if (($handle = fopen($filePath, 'r')) === false) {
            return back()->withErrors([
                'phone' => 'امکان خواندن فایل شماره تلفن‌ها وجود ندارد.',
            ])->withInput();
        }

        $header = fgetcsv($handle, 0, ',');
        if ($header === false) {
            fclose($handle);
            return back()->withErrors([
                'phone' => 'فایل qomphone.csv خالی است یا ساختار آن نادرست است.',
            ])->withInput();
        }

        $phoneColumnIndex = null;
        foreach ($header as $index => $title) {
            if (trim($title) === 'شماره تلفن') {
                $phoneColumnIndex = $index;
                break;
            }
        }

        if ($phoneColumnIndex === null) {
            fclose($handle);
            return back()->withErrors([
                'phone' => 'ستون "شماره تلفن" در فایل qomphone.csv پیدا نشد.',
            ])->withInput();
        }

        $exists = false;
        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            if (!isset($row[$phoneColumnIndex])) continue;

            $phoneValue = preg_replace('/\D+/', '', (string)$row[$phoneColumnIndex]);
            if ($phoneValue === $inputPhone) {
                $exists = true;
                break;
            }
        }
        fclose($handle);

        if (!$exists) {
            return back()
                ->withErrors(['phone' => 'این شماره شامل طرح نمی‌شود یا در لیست مجاز نیست.'])
                ->withInput();
        }

        session([
            'eligible_phone' => $inputPhone,
        ]);

        return redirect()->route('wizard.mobile');
    }

    // STEP 2: فرم موبایل (فقط موبایل)
    public function showMobileForm()
    {
        if (!session()->has('eligible_phone')) {
            return redirect()->route('wizard.phone');
        }

        return view('wizard.mobile');
    }

    // STEP 2: ذخیره موبایل و رفتن به فرم اصلی
    public function submitMobile(Request $request)
    {
        if (!session()->has('eligible_phone')) {
            return redirect()->route('wizard.phone');
        }

        $data = $request->validate([
            'mobile' => ['required', 'regex:/^09[0-9]{9}$/'],
        ], [
            'mobile.required' => 'لطفاً شماره موبایل را وارد کنید.',
            'mobile.regex'    => 'شماره موبایل نامعتبر است.',
        ]);

        session([
            'verified_mobile' => $data['mobile'],
        ]);

        return redirect()->route('wizard.request');
    }

    // STEP 3: نمایش فرم اصلی
    public function showRequestForm()
    {
        if (!session()->has('eligible_phone') || !session()->has('verified_mobile')) {
            return redirect()->route('wizard.phone');
        }

        $services = Service::where('is_active', true)->get();

        $a = random_int(1, 9);
        $b = random_int(1, 9);
        session(['captcha_result' => $a + $b]);

        return view('wizard.request-form', [
            'services'  => $services,
            'phone'     => session('eligible_phone'),
            'mobile'    => session('verified_mobile'),
            'captcha_a' => $a,
            'captcha_b' => $b,
        ]);
    }

    // // STEP 3: ذخیره درخواست + آدرس جدا + آپلود + CSV UTF-8
    // public function storeRequest(Request $request)
    // {
    //     if (!session()->has('eligible_phone') || !session()->has('verified_mobile')) {
    //         return redirect()->route('wizard.phone');
    //     }

    //     // کپچا
    //     $request->validate([
    //         'captcha' => ['required', 'numeric'],
    //     ], [
    //         'captcha.required' => 'لطفاً مقدار کپچا را وارد کنید.',
    //         'captcha.numeric'  => 'کپچا باید عدد باشد.',
    //     ]);

    //     if ((int)$request->input('captcha') !== (int)session('captcha_result')) {
    //         return back()
    //             ->withErrors(['captcha' => 'کپچا اشتباه وارد شده است. دوباره تلاش کنید.'])
    //             ->withInput();
    //     }

    //     // ✅ ولیدیشن فرم (آدرس جدید)
    //     $data = $request->validate([
    //         'first_name'              => 'required|string|max:50',
    //         'last_name'               => 'required|string|max:50',
    //         'father_name'             => 'nullable|string|max:50',
    //         'national_id'             => 'required|digits:10',
    //         'birth_date'              => 'nullable|string',

    //         // ✅ Address fields
    //         'city'         => 'nullable|string|max:255',
    //         'neighborhood' => 'nullable|string',
    //         'complex'      => 'nullable|string',
    //         'street'       => 'required|string',
    //         'alley'        => 'nullable|string',
    //         'side_street'  => 'nullable|string',
    //         'house_number' => 'nullable|string|max:255',
    //         'floor'        => 'nullable|string|max:255',
    //         'unit'         => 'nullable|string|max:255',

    //         'postal_code'             => 'nullable|digits:10',
    //         'service_id'              => 'required|exists:services,id',

    //         'current_provider'        => 'required|in:mokhaberat,other,none',
    //         'current_provider_name'   => 'required_if:current_provider,other|nullable|string|max:100',

    //         'current_days_left'       => 'nullable|integer|min:1|max:365',
    //         'current_traffic_left_mb' => 'nullable|integer|min:0',
    //         'visit_date'              => 'required|string',
    //         'visit_period'            => 'required|in:morning,evening',

    //         'national_card_image'     => 'nullable|image|max:4096',
    //         'bank_receipt_image'      => 'nullable|image|max:4096',
    //         'current_panel_image'     => 'nullable|image|max:4096',
    //     ], [
    //         'first_name.required'  => 'لطفاً نام را وارد کنید.',
    //         'last_name.required'   => 'لطفاً نام خانوادگی را وارد کنید.',
    //         'national_id.required' => 'کد ملی الزامی است.',
    //         'national_id.digits'   => 'کد ملی باید ۱۰ رقم باشد.',
    //         'street.required'      => 'آدرس را وارد کنید.',
    //         'service_id.required'  => 'انتخاب سرویس الزامی است.',
    //         'service_id.exists'    => 'سرویس انتخاب‌شده نامعتبر است.',
    //         'current_provider.required' => 'لطفاً سرویس‌دهنده فعلی را مشخص کنید.',
    //         'current_provider_name.required_if' => 'لطفاً نام شرکت ارائه‌دهنده را وارد کنید.',
    //         'visit_date.required'  => 'تاریخ مراجعه را وارد کنید.',
    //         'visit_period.required'=> 'لطفاً بازه زمانی را انتخاب کنید.',
    //     ]);

    //     // اگر سرویس ندارد، این فیلدها بی‌معنی‌اند → پاک
    //     if (($data['current_provider'] ?? null) === 'none') {
    //         $data['current_days_left'] = null;
    //         $data['current_traffic_left_mb'] = null;
    //     }

    //     // اگر other نبود، اسم شرکت null
    //     if (($data['current_provider'] ?? null) !== 'other') {
    //         $data['current_provider_name'] = null;
    //     }

    //     // شماره‌ها از سشن
    //     $data['phone']  = session('eligible_phone');
    //     $data['mobile'] = session('verified_mobile');

    //     // اطلاعات سیستمی
    //     $data['submit_ip']         = $request->ip();
    //     $data['submit_user_agent'] = $request->userAgent();
    //     $data['status']            = 'new';
    //     $data['is_seen']           = false;

    //     /**
    //      * ✅ 1) ساخت Address و ذخیره address_id
    //      */
    //     $address = Address::create([
    //         'city'         => $data['city'] ?? null,
    //         'street'       => $data['street'],
    //         'neighborhood' => $data['neighborhood'] ?? null,
    //         'alley'        => $data['alley'] ?? null,
    //         'side_street'  => $data['side_street'] ?? null,
    //         'house_number' => $data['house_number'] ?? null,
    //         'floor'        => $data['floor'] ?? null,
    //         'unit'         => $data['unit'] ?? null,
    //         'complex'      => $data['complex'] ?? null,
    //     ]);

    //     $data['address_id'] = $address->id;

    //     // این فیلدها نباید تو جدول requests ذخیره شوند
    //     unset(
    //         $data['city'],
    //         $data['street'],
    //         $data['neighborhood'],
    //         $data['alley'],
    //         $data['side_street'],
    //         $data['house_number'],
    //         $data['floor'],
    //         $data['unit'],
    //         $data['complex']
    //     );

    //     /**
    //      * ✅ 2) آپلود استاندارد روی هاست (disk public)
    //      */
    //     $phoneDir = 'requests/' . $data['phone'];
    //     Storage::disk('public')->makeDirectory($phoneDir);

    //     $data['national_card_image'] = $this->storeImageIfExists($request, 'national_card_image', $phoneDir);
    //     $data['bank_receipt_image']  = $this->storeImageIfExists($request, 'bank_receipt_image', $phoneDir);

    //     if (($data['current_provider'] ?? null) !== 'none') {
    //         $data['current_panel_image'] = $this->storeImageIfExists($request, 'current_panel_image', $phoneDir);
    //     } else {
    //         $data['current_panel_image'] = null;
    //     }

    //     /**
    //      * ✅ 3) ذخیره درخواست
    //      */
    //     $customerRequest = CustomerRequest::create($data);

    //     /**
    //      * ✅ 4) CSV UTF-8 با BOM + آدرس کامل از جدول addresses
    //      */
    //     $customerRequest->load('address');
    //     $csvPath = $phoneDir . '/info.csv';
    //     $csvContent = $this->makeUtf8BomCsv($customerRequest);
    //     Storage::disk('public')->put($csvPath, $csvContent);

    //     // پاک کردن سشن‌ها
    //     session()->forget([
    //         'eligible_phone',
    //         'verified_mobile',
    //         'captcha_result',
    //     ]);

    //     return redirect()
    //         ->route('wizard.phone')
    //         ->with('status', 'درخواست شما با موفقیت ثبت شد.');
    // }


    public function storeRequest(Request $request)
{
    if (!session()->has('eligible_phone') || !session()->has('verified_mobile')) {
        return redirect()->route('wizard.phone');
    }

    // Captcha validation
    $request->validate([
        'captcha' => ['required', 'numeric'],
    ], [
        'captcha.required' => 'لطفاً مقدار کپچا را وارد کنید.',
        'captcha.numeric'  => 'کپچا باید عدد باشد.',
    ]);

    if ((int)$request->input('captcha') !== (int)session('captcha_result')) {
        return back()
            ->withErrors(['captcha' => 'کپچا اشتباه وارد شده است. دوباره تلاش کنید.'])
            ->withInput();
    }

    // Main form validation (kept as-is; bank receipt conditional is enforced after validation)
    $data = $request->validate([
        'first_name'              => 'required|string|max:50',
        'last_name'               => 'required|string|max:50',
        'father_name'             => 'nullable|string|max:50',
        'national_id'             => 'required|digits:10',
        'birth_date'              => 'nullable|string',

        // Address fields
        'city'         => 'nullable|string|max:255',
        'neighborhood' => 'nullable|string',
        'complex'      => 'nullable|string',
        'street'       => 'required|string',
        'alley'        => 'nullable|string',
        'side_street'  => 'nullable|string',
        'house_number' => 'nullable|string|max:255',
        'floor'        => 'nullable|string|max:255',
        'unit'         => 'nullable|string|max:255',

        'postal_code'             => 'nullable|digits:10',
        'service_id'              => 'required|exists:services,id',

        'current_provider'        => 'required|in:mokhaberat,other,none',
        'current_provider_name'   => 'required_if:current_provider,other|nullable|string|max:100',

        'current_days_left'       => 'nullable|integer|min:1|max:365',
        'current_traffic_left_mb' => 'nullable|integer|min:0',
        'visit_date'              => 'required|string',
        'visit_period'            => 'required|in:morning,evening',

        'national_card_image'     => 'nullable|image|max:4096',
        'bank_receipt_image'      => 'nullable|image|max:4096',
        'current_panel_image'     => 'nullable|image|max:4096',
    ], [
        'first_name.required'  => 'لطفاً نام را وارد کنید.',
        'last_name.required'   => 'لطفاً نام خانوادگی را وارد کنید.',
        'national_id.required' => 'کد ملی الزامی است.',
        'national_id.digits'   => 'کد ملی باید ۱۰ رقم باشد.',
        'street.required'      => 'آدرس را وارد کنید.',
        'service_id.required'  => 'انتخاب سرویس الزامی است.',
        'service_id.exists'    => 'سرویس انتخاب‌شده نامعتبر است.',
        'current_provider.required' => 'لطفاً سرویس‌دهنده فعلی را مشخص کنید.',
        'current_provider_name.required_if' => 'لطفاً نام شرکت ارائه‌دهنده را وارد کنید.',
        'visit_date.required'  => 'تاریخ مراجعه را وارد کنید.',
        'visit_period.required'=> 'لطفاً بازه زمانی را انتخاب کنید.',
    ]);

    // Normalize provider-dependent fields
    if (($data['current_provider'] ?? null) === 'none') {
        $data['current_days_left'] = null;
        $data['current_traffic_left_mb'] = null;
    }

    if (($data['current_provider'] ?? null) !== 'other') {
        $data['current_provider_name'] = null;
    }

    // Phone/mobile from session
    $data['phone']  = session('eligible_phone');
    $data['mobile'] = session('verified_mobile');

    // System fields
    $data['submit_ip']         = $request->ip();
    $data['submit_user_agent'] = $request->userAgent();
    $data['status']            = 'new';
    $data['is_seen']           = false;

    // --- IMPORTANT: enforce receipt rule based on service payment_type (NEW) ---
    $service = Service::query()->select('id', 'payment_type')->findOrFail($data['service_id']);

    // If service is not prepaid, ignore any uploaded bank receipt (even if user manipulates the form)
    if (($service->payment_type ?? null) !== 'prepaid') {
        $data['bank_receipt_image'] = null;
    }
    // --- END NEW ---

    /**
     * 1) Create Address and store address_id
     */
    $address = Address::create([
        'city'         => $data['city'] ?? null,
        'street'       => $data['street'],
        'neighborhood' => $data['neighborhood'] ?? null,
        'alley'        => $data['alley'] ?? null,
        'side_street'  => $data['side_street'] ?? null,
        'house_number' => $data['house_number'] ?? null,
        'floor'        => $data['floor'] ?? null,
        'unit'         => $data['unit'] ?? null,
        'complex'      => $data['complex'] ?? null,
    ]);

    $data['address_id'] = $address->id;

    // Remove address fields from request table payload
    unset(
        $data['city'],
        $data['street'],
        $data['neighborhood'],
        $data['alley'],
        $data['side_street'],
        $data['house_number'],
        $data['floor'],
        $data['unit'],
        $data['complex']
    );

    /**
     * 2) Uploads (public disk)
     */
    $phoneDir = 'requests/' . $data['phone'];
    Storage::disk('public')->makeDirectory($phoneDir);

    $data['national_card_image'] = $this->storeImageIfExists($request, 'national_card_image', $phoneDir);

    // --- IMPORTANT: store receipt only for prepaid (NEW) ---
    $data['bank_receipt_image'] = (($service->payment_type ?? null) === 'prepaid')
        ? $this->storeImageIfExists($request, 'bank_receipt_image', $phoneDir)
        : null;
    // --- END NEW ---

    if (($data['current_provider'] ?? null) !== 'none') {
        $data['current_panel_image'] = $this->storeImageIfExists($request, 'current_panel_image', $phoneDir);
    } else {
        $data['current_panel_image'] = null;
    }

    /**
     * 3) Save request
     */
    $customerRequest = CustomerRequest::create($data);

    /**
     * 4) Create UTF-8 BOM CSV
     */
    $customerRequest->load('address');
    $csvPath = $phoneDir . '/info.csv';
    $csvContent = $this->makeUtf8BomCsv($customerRequest);
    Storage::disk('public')->put($csvPath, $csvContent);

    // Clear wizard session
    session()->forget([
        'eligible_phone',
        'verified_mobile',
        'captcha_result',
    ]);

    return redirect()
        ->route('wizard.phone')
        ->with('status', 'درخواست شما با موفقیت ثبت شد.');
}

    private function storeImageIfExists(Request $request, string $field, string $dir): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        if (!$file->isValid()) {
            return null;
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $field . '_' . now()->format('Ymd_His') . '_' . uniqid() . '.' . $ext;

        return $file->storeAs($dir, $filename, 'public');
    }

    private function makeUtf8BomCsv(CustomerRequest $r): string
    {
        $a = $r->address;

        // ✅ ساخت متن آدرس کامل برای CSV
        $addressTextParts = array_filter([
            $a?->city ? "شهر: {$a->city}" : null,
            $a?->neighborhood ? "محله: {$a->neighborhood}" : null,
            $a?->complex ? "مجتمع: {$a->complex}" : null,
            $a?->street ? "آدرس: {$a->street}" : null,
            $a?->alley ? "کوچه: {$a->alley}" : null,
            $a?->side_street ? "فرعی: {$a->side_street}" : null,
            $a?->house_number ? "پلاک: {$a->house_number}" : null,
            $a?->floor ? "طبقه: {$a->floor}" : null,
            $a?->unit ? "واحد: {$a->unit}" : null,
        ]);

        $fullAddressText = implode(' | ', $addressTextParts);

        $header = [
            'id',
            'phone',
            'mobile',
            'first_name',
            'last_name',
            'father_name',
            'national_id',
            'birth_date',
            'address_id',
            'address_text',
            'postal_code',
            'service_id',
            'current_provider',
            'current_provider_name',
            'current_days_left',
            'current_traffic_left_mb',
            'visit_date',
            'visit_period',
            'national_card_image',
            'bank_receipt_image',
            'current_panel_image',
            'created_at',
        ];

        $row = [
            $r->id,
            $r->phone,
            $r->mobile,
            $r->first_name,
            $r->last_name,
            $r->father_name,
            $r->national_id,
            $r->birth_date,
            $r->address_id,
            $fullAddressText,
            $r->postal_code,
            $r->service_id,
            $r->current_provider,
            $r->current_provider_name,
            $r->current_days_left,
            $r->current_traffic_left_mb,
            $r->visit_date,
            $r->visit_period,
            $r->national_card_image,
            $r->bank_receipt_image,
            $r->current_panel_image,
            $r->created_at,
        ];

        $stream = fopen('php://temp', 'r+');

        // اگر اکسل ایران داری، بهتره ; بذاری
        fputcsv($stream, $header, ';');
        fputcsv($stream, $row, ';');

        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return "\xEF\xBB\xBF" . $csv; // BOM
    }
}
