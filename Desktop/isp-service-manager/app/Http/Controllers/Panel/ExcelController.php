<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CsvFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExcelController extends Controller
{
    public function index()
    {
        $csvFiles = CsvFile::query()
            ->orderByDesc('id')
            ->paginate(20);

        return view('panel.excel.index', compact('csvFiles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'mimetypes:text/plain,text/csv,application/csv,application/vnd.ms-excel',
                'max:5120',
            ],
        ]);

        $uploaded = $request->file('file');

        $ext = strtolower($uploaded->getClientOriginalExtension());
        if ($ext !== 'csv') {
            return back()->withErrors(['file' => 'File extension must be .csv'])->withInput();
        }

        $title = trim($validated['title']);

        // Replace if title already exists
        $csvFile = CsvFile::query()->where('title', $title)->first();
        $isNew = false;

        if (!$csvFile) {
            $csvFile = CsvFile::create([
                'title' => $title,
                'path' => 'csv/pending.csv',
                'is_active' => true,
            ]);
            $isNew = true;
        }

        $base = Str::slug($csvFile->title, '-');
        if ($base === '') {
            $base = 'csv-' . $csvFile->id;
        }

        $filename = $base . '.csv';
        $path = 'csv/' . $filename;

        // Remove old file if path changed or replacing
        if ($csvFile->path && Storage::disk('local')->exists($csvFile->path) && $csvFile->path !== $path) {
            Storage::disk('local')->delete($csvFile->path);
        }

        // Store file (overwrite if exists)
        Storage::disk('local')->putFileAs('csv', $uploaded, $filename);

        $csvFile->update([
            'path' => $path,
        ]);

        $msg = $isNew
            ? 'CSV created and uploaded successfully.'
            : 'CSV replaced successfully.';

        return redirect()->route('panel.excel.index')->with('status', $msg);
    }

    public function toggle(CsvFile $csvFile)
    {
        $csvFile->update([
            'is_active' => !$csvFile->is_active,
        ]);

        return redirect()->route('panel.excel.index')->with('status', 'CSV status updated.');
    }

    public function destroy(CsvFile $csvFile)
    {
        if ($csvFile->path && Storage::disk('local')->exists($csvFile->path)) {
            Storage::disk('local')->delete($csvFile->path);
        }

        $csvFile->delete();

        return redirect()->route('panel.excel.index')->with('status', 'CSV deleted.');
    }
}
