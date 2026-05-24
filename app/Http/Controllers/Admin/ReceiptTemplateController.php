<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReceiptTemplate;
use App\Services\ReceiptService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller: Template Kwitansi (ReceiptTemplateController)
 *
 * Kelola template kwitansi per lembaga (CRUD).
 * Mendukung placeholder dinamis dan preview live.
 */
class ReceiptTemplateController extends Controller
{
    public function __construct(
        protected ReceiptService $receiptService,
    ) {}

    public function index(): View
    {
        $institutionId = current_institution_id();
        $templates = ReceiptTemplate::forInstitution($institutionId)
                                    ->orderByDesc('is_default')
                                    ->orderBy('name')
                                    ->get();

        return view('admin.receipt-templates.index', compact('templates'));
    }

    public function create(): View
    {
        return view('admin.receipt-templates.form', [
            'template'  => null,
            'isEdit'    => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $institutionId = current_institution_id();
        $validated     = $request->validate($this->rules(), $this->messages());

        // Jika set default, cabut default lama
        if ($request->boolean('is_default')) {
            ReceiptTemplate::forInstitution($institutionId)
                            ->update(['is_default' => false]);
        }

        ReceiptTemplate::create(array_merge($validated, [
            'institution_id' => $institutionId,
            'is_default'     => $request->boolean('is_default', true),
            'show_qrcode'    => $request->boolean('show_qrcode', true),
            'show_watermark' => $request->boolean('show_watermark', false),
        ]));

        return redirect()->route('admin.template.index')
                         ->with('success', 'Template kwitansi berhasil dibuat.');
    }

    public function edit(ReceiptTemplate $template): View
    {
        $this->authorize($template);

        return view('admin.receipt-templates.form', [
            'template' => $template,
            'isEdit'   => true,
        ]);
    }

    public function update(Request $request, ReceiptTemplate $template): RedirectResponse
    {
        $this->authorize($template);
        $institutionId = current_institution_id();
        $validated     = $request->validate($this->rules($template->id), $this->messages());

        if ($request->boolean('is_default')) {
            ReceiptTemplate::forInstitution($institutionId)
                            ->where('id', '!=', $template->id)
                            ->update(['is_default' => false]);
        }

        $template->update(array_merge($validated, [
            'is_default'     => $request->boolean('is_default'),
            'show_qrcode'    => $request->boolean('show_qrcode'),
            'show_watermark' => $request->boolean('show_watermark'),
        ]));

        return redirect()->route('admin.template.index')
                         ->with('success', 'Template kwitansi berhasil diperbarui.');
    }

    public function destroy(ReceiptTemplate $template): RedirectResponse
    {
        $this->authorize($template);

        if ($template->is_default) {
            return back()->with('error', 'Template default tidak dapat dihapus. Atur template lain sebagai default terlebih dahulu.');
        }

        $template->delete();
        return back()->with('success', 'Template kwitansi berhasil dihapus.');
    }

    protected function authorize(ReceiptTemplate $template): void
    {
        if ($template->institution_id !== current_institution_id()) {
            abort(403);
        }
    }

    protected function rules(?int $ignoreId = null): array
    {
        return [
            'name'          => ['required', 'string', 'max:100'],
            'paper_size'    => ['required', \Illuminate\Validation\Rule::in(['a4', 'thermal-80', 'thermal-58'])],
            'primary_color' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'font_family'   => ['nullable', 'string', 'max:50'],
            'header_text'   => ['nullable', 'string', 'max:2000'],
            'footer_text'   => ['nullable', 'string', 'max:1000'],
            'custom_css'    => ['nullable', 'string', 'max:5000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required'          => 'Nama template wajib diisi.',
            'paper_size.required'    => 'Ukuran kertas wajib dipilih.',
            'primary_color.regex'    => 'Warna harus format hex valid (#RRGGBB).',
        ];
    }
}
