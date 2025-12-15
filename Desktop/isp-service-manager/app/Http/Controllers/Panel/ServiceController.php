<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::query()->latest()->paginate(20);

        return view('panel.services.index', compact('services'));
    }

    public function create()
    {
        return view('panel.services.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        // checkbox اگر نیاد یعنی false
        $data['is_active'] = $request->boolean('is_active');

        // چون price VARCHAR هست، عدد رو تمیز ذخیره کن (مثلاً 250,000 -> 250000)
        $data['price'] = $this->normalizePrice($data['price']);

        Service::create($data);

        return redirect()
            ->route('panel.services.index')
            ->with('status', 'سرویس با موفقیت اضافه شد.');
    }

    public function edit(Service $service)
    {
        return view('panel.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request);

        $data['is_active'] = $request->boolean('is_active');
        $data['price'] = $this->normalizePrice($data['price']);

        $service->update($data);

        return redirect()
            ->route('panel.services.index')
            ->with('status', 'سرویس با موفقیت ویرایش شد.');
    }

    public function toggle(Service $service)
    {
        $service->is_active = ! $service->is_active;
        $service->save();

        return back()->with('status', 'وضعیت سرویس تغییر کرد.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string', 'min:3'],
            'price'        => ['required', 'string', 'max:255'],
            'payment_type' => ['required', Rule::in(array_keys(Service::paymentTypes()))],
            'is_active'    => ['nullable'],
        ], [
            'title.required'        => 'عنوان سرویس الزامی است.',
            'description.required'  => 'توضیحات سرویس الزامی است.',
            'description.min'       => 'توضیحات سرویس باید حداقل ۳ کاراکتر باشد.',
            'price.required'        => 'قیمت سرویس الزامی است.',
            'payment_type.required' => 'نوع پرداخت الزامی است.',
            'payment_type.in'       => 'نوع پرداخت نامعتبر است.',
        ]);
    }

    private function normalizePrice(string $price): string
    {
        // فقط عدد نگه می‌داریم (برای اینکه کاربر 250,000 یا ۲۵۰۰۰۰ هم زد مشکلی نباشه)
        $digits = preg_replace('/[^\d]/u', '', $price);

        // اگر خالی شد یعنی قیمت واقعاً معتبر نبوده
        if ($digits === '') {
            // اینجا بهتره ولیدیشن fail بشه، ولی چون بعد از validate هستیم
            // با exception ساده به همان شکل برمی‌گردونیم
            abort(422, 'قیمت نامعتبر است.');
        }

        return $digits;
    }
}
