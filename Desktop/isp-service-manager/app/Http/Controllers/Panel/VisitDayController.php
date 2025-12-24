<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CsvFile;
use App\Models\VisitDay;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitDayController extends Controller
{
    public function index(Request $request)
    {
        $csvFiles = CsvFile::query()
            ->orderByDesc('id')
            ->get(['id', 'title', 'is_active']);

        $selectedCsvId = (int) $request->query('csv_file_id', 0);

        if ($selectedCsvId === 0) {
            $selectedCsvId = (int) ($csvFiles->first()->id ?? 0);
        }

        $selectedCsv = $selectedCsvId
            ? CsvFile::query()->find($selectedCsvId)
            : null;

        $visitDays = collect();

        if ($selectedCsv) {
            $visitDays = VisitDay::query()
                ->where('csv_file_id', $selectedCsv->id)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        }

        return view('panel.visit-days.index', [
            'csvFiles' => $csvFiles,
            'selectedCsv' => $selectedCsv,
            'visitDays' => $visitDays,
        ]);
    }

    public function store(Request $request)
    {
        $csvFileId = (int) $request->input('csv_file_id');

        $request->validate([
            'csv_file_id' => ['required', 'integer', 'exists:csv_files,id'],
            'label' => [
                'required',
                'string',
                'max:100',
                Rule::unique('visit_days', 'label')->where(fn ($q) => $q->where('csv_file_id', $csvFileId)),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        VisitDay::query()->create([
            'csv_file_id' => $csvFileId,
            'label' => trim($request->input('label')),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
            'is_active' => true,
        ]);

        return redirect()
            ->route('panel.visit_days.index', ['csv_file_id' => $csvFileId])
            ->with('status', 'روز مراجعه با موفقیت اضافه شد.');
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'visit_day_id' => ['required', 'integer', 'exists:visit_days,id'],
            'csv_file_id' => ['nullable', 'integer'],
        ]);

        $visitDay = VisitDay::query()->findOrFail((int) $request->input('visit_day_id'));

        $visitDay->update([
            'is_active' => !$visitDay->is_active,
        ]);

        $csvFileId = (int) ($request->input('csv_file_id') ?? $visitDay->csv_file_id);

        return redirect()
            ->route('panel.visit_days.index', ['csv_file_id' => $csvFileId])
            ->with('status', 'وضعیت روز مراجعه تغییر کرد.');
    }

    public function destroy(Request $request, VisitDay $visitDay)
    {
        $csvFileId = (int) ($request->input('csv_file_id') ?? $request->query('csv_file_id') ?? $visitDay->csv_file_id);

        $visitDay->delete();

        return redirect()
            ->route('panel.visit_days.index', ['csv_file_id' => $csvFileId])
            ->with('status', 'روز مراجعه حذف شد.');
    }
}
