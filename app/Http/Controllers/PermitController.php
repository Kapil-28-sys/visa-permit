<?php

namespace App\Http\Controllers;

use App\Models\Permit;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PermitController extends Controller
{
    private function rules(?Permit $permit = null): array
    {
        return [
            'permit_number' => 'required|string|max:50|unique:permits,permit_number'.($permit ? ','.$permit->id : ''),
            'holder_name' => 'required|string|max:180',
            'nationality' => 'required|string|max:100',
            'passport_number' => 'required|string|max:80',
            'passport_country' => 'required|string|max:100',
            'passport_issue_date' => 'required|date',
            'occupation' => 'required|string|max:160',
            'employer' => 'required|string|max:180',
            'employment_duration' => 'required|string|max:80',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after_or_equal:valid_from',
            'payment_amount' => 'required|numeric|min:0',
            'receipt_number' => 'required|string|max:80',
            'payment_date' => 'required|date',
            'photo' => ($permit ? 'nullable' : 'required').'|image|mimes:jpg,jpeg|max:5120',
        ];
    }

    public function index(Request $request)
    {
        $permits = Permit::when($request->search, fn ($query) => $query->where(fn ($where) =>
            $where->where('holder_name', 'like', '%'.$request->search.'%')
                ->orWhere('permit_number', 'like', '%'.$request->search.'%')
                ->orWhere('passport_number', 'like', '%'.$request->search.'%')
        ))->latest()->paginate(15)->withQueryString();

        return view('permits.index', compact('permits'));
    }

    public function create()
    {
        return view('permits.form', ['permit' => new Permit]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['photo_path'] = $request->file('photo')->store('permit-photos', 'local');
        unset($data['photo']);

        $permit = Permit::create($data);
        $this->makePdf($permit);

        return redirect()->route('permits.show', $permit)->with('status', 'Sample record created.');
    }

    public function show(Permit $permit)
    {
        return view('permits.show', compact('permit'));
    }

    public function edit(Permit $permit)
    {
        return view('permits.form', compact('permit'));
    }

    public function update(Request $request, Permit $permit)
    {
        $data = $request->validate($this->rules($permit));
        $oldPhoto = null;
        if ($request->hasFile('photo')) {
            $oldPhoto = $permit->photo_path;
            $data['photo_path'] = $request->file('photo')->store('permit-photos', 'local');
        }
        unset($data['photo']);

        $permit->update($data);
        if ($oldPhoto) {
            Storage::disk('local')->delete($oldPhoto);
        }
        $this->makePdf($permit);

        return redirect()->route('permits.show', $permit)->with('status', 'Sample record updated.');
    }

    public function destroy(Permit $permit)
    {
        Storage::disk('local')->delete([$permit->photo_path, $permit->signature_path, $permit->pdf_path]);
        $permit->delete();

        return redirect()->route('permits.index');
    }

    public function verify(string $uuid)
    {
        $permit = Permit::whereUuid($uuid)->first();
        abort_if(! $permit, 404, 'Record not found');

        return view('permits.verify', compact('permit'));
    }

    public function publicPdf(string $uuid)
    {
        $permit = Permit::whereUuid($uuid)->first();
        abort_if(! $permit, 404, 'Record not found');
        abort_unless($permit->pdf_path && Storage::disk('local')->exists($permit->pdf_path), 404, 'Record not found');

        return response()->file(Storage::disk('local')->path($permit->pdf_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$permit->permit_number.'.pdf"',
        ]);
    }

    public function download(Permit $permit)
    {
        abort_unless($permit->pdf_path && Storage::disk('local')->exists($permit->pdf_path), 404, 'Record not found');

        return Storage::disk('local')->download($permit->pdf_path, $permit->permit_number.'.pdf');
    }

    private function makePdf(Permit $permit): void
    {
        $verifyUrl = url('/verify/'.$permit->uuid);
        $renderer = new ImageRenderer(new RendererStyle(220), new SvgImageBackEnd());
        $qrDataUri = 'data:image/svg+xml;base64,'.base64_encode((new Writer($renderer))->writeString($verifyUrl));
        $photoPath = Storage::disk('local')->path($permit->photo_path);
        $photoMime = Storage::disk('local')->mimeType($permit->photo_path) ?: 'image/jpeg';
        $photoDataUri = 'data:'.$photoMime.';base64,'.base64_encode(file_get_contents($photoPath));

        $html = view('pdf.permit', compact('permit', 'verifyUrl', 'qrDataUri', 'photoDataUri'))->render();
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->setChroot(base_path());
        $pdf = new Dompdf($options);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('legal');
        $pdf->render();
        if ($pdf->getCanvas()->get_page_count() > 1) {
            throw new \RuntimeException('Sample record content exceeds the single page layout.');
        }

        $path = 'permits/'.$permit->uuid.'.pdf';
        Storage::disk('local')->put($path, $pdf->output());
        $permit->forceFill(['pdf_path' => $path])->save();
    }
}
