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
            'holder_name' => 'required|string|max:180', 'nationality' => 'required|string|max:100',
            'passport_number' => 'required|string|max:80', 'passport_country' => 'required|string|max:100',
            'passport_issue_date' => 'required|date', 'occupation' => 'required|string|max:160',
            'employer' => 'required|string|max:180', 'employment_duration' => 'required|string|max:80',
            'valid_from' => 'required|date', 'valid_to' => 'required|date|after_or_equal:valid_from',
            'payment_amount' => 'required|numeric|min:0', 'receipt_number' => 'required|string|max:80',
            'payment_date' => 'required|date', 'photo' => ($permit ? 'nullable' : 'required').'|image|mimes:jpg,jpeg|max:5120',
            'signature' => 'nullable|image|mimes:jpg,jpeg|max:2048',
        ];
    }
    public function index(Request $r) { $permits=Permit::when($r->search,fn($q)=>$q->where(fn($w)=>$w->where('holder_name','like','%'.$r->search.'%')->orWhere('permit_number','like','%'.$r->search.'%')->orWhere('passport_number','like','%'.$r->search.'%')))->latest()->paginate(15)->withQueryString(); return view('permits.index',compact('permits')); }
    public function create() { return view('permits.form',['permit'=>new Permit]); }
    public function store(Request $r) { $d=$r->validate($this->rules()); $d['photo_path']=$r->file('photo')->store('permit-photos','local'); if($r->hasFile('signature')) $d['signature_path']=$r->file('signature')->store('permit-signatures','local'); unset($d['photo'],$d['signature']); $p=Permit::create($d); $this->makePdf($p); return redirect()->route('permits.show',$p)->with('status','Permit created.'); }
    public function show(Permit $permit) { return view('permits.show',compact('permit')); }
    public function edit(Permit $permit) { return view('permits.form',compact('permit')); }
    public function update(Request $r,Permit $permit) { $d=$r->validate($this->rules($permit)); $oldFiles=[]; if($r->hasFile('photo')){$oldFiles[]=$permit->photo_path;$d['photo_path']=$r->file('photo')->store('permit-photos','local');} if($r->hasFile('signature')){$oldFiles[]=$permit->signature_path;$d['signature_path']=$r->file('signature')->store('permit-signatures','local');} unset($d['photo'],$d['signature']); $permit->update($d); Storage::disk('local')->delete(array_filter($oldFiles)); $this->makePdf($permit); return redirect()->route('permits.show',$permit)->with('status','Permit updated.'); }
    public function destroy(Permit $permit) { Storage::disk('local')->delete([$permit->photo_path,$permit->signature_path,$permit->pdf_path]); $permit->delete(); return redirect()->route('permits.index')->with('status','Permit deleted.'); }
    public function verify(string $uuid) { $permit=Permit::whereUuid($uuid)->first(); abort_if(!$permit,404,'Record not found'); return view('permits.verify',compact('permit')); }
    public function publicPdf(string $uuid) { $permit=Permit::whereUuid($uuid)->first(); abort_if(!$permit,404,'Record not found'); abort_unless($permit->pdf_path && Storage::disk('local')->exists($permit->pdf_path),404,'Record not found'); return response()->file(Storage::disk('local')->path($permit->pdf_path),['Content-Type'=>'application/pdf','Content-Disposition'=>'inline; filename="'.$permit->permit_number.'.pdf"']); }
    public function download(Permit $permit) { abort_unless($permit->pdf_path && Storage::disk('local')->exists($permit->pdf_path),404,'Record not found'); return Storage::disk('local')->download($permit->pdf_path,$permit->permit_number.'.pdf'); }
    private function makePdf(Permit $p): void { $verifyUrl=url('/verify/'.$p->uuid); $renderer=new ImageRenderer(new RendererStyle(220),new SvgImageBackEnd()); $qrDataUri='data:image/svg+xml;base64,'.base64_encode((new Writer($renderer))->writeString($verifyUrl)); $photoPath=Storage::disk('local')->path($p->photo_path); $photoMime=Storage::disk('local')->mimeType($p->photo_path) ?: 'image/jpeg'; $photoDataUri='data:'.$photoMime.';base64,'.base64_encode(file_get_contents($photoPath)); $signatureDataUri=null; if($p->signature_path && Storage::disk('local')->exists($p->signature_path)){$signaturePath=Storage::disk('local')->path($p->signature_path);$signatureMime=Storage::disk('local')->mimeType($p->signature_path) ?: 'image/jpeg';$signatureDataUri='data:'.$signatureMime.';base64,'.base64_encode(file_get_contents($signaturePath));} $crestPath=public_path('images/mauritius-coat-of-arms.jpg'); $crestDataUri='data:image/jpeg;base64,'.base64_encode(file_get_contents($crestPath)); $html=view('pdf.permit',['permit'=>$p,'verifyUrl'=>$verifyUrl,'qrDataUri'=>$qrDataUri,'photoDataUri'=>$photoDataUri,'signatureDataUri'=>$signatureDataUri,'crestDataUri'=>$crestDataUri])->render(); $options=new Options(); $options->set('isRemoteEnabled',false); $options->setChroot(base_path()); $pdf=new Dompdf($options); $pdf->loadHtml($html,'UTF-8'); $pdf->setPaper('legal'); $pdf->render(); if($pdf->getCanvas()->get_page_count()>1) throw new \RuntimeException('Permit content exceeds the single page layout.'); $path='permits/'.$p->uuid.'.pdf'; Storage::disk('local')->put($path,$pdf->output()); $p->forceFill(['pdf_path'=>$path])->save(); }
}
