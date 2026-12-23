@extends('layouts.app')
@section('content')
<style>
.permit-card{position:relative;overflow:hidden;background:#fff;border:1px solid #d8dce2;border-radius:8px;padding:24px;box-shadow:0 2px 10px #1823350d}.permit-card:before{content:"";position:absolute;right:5%;top:18%;width:340px;height:340px;background:url('/images/mauritius-coat-of-arms.jpg') center/contain no-repeat;opacity:.045;pointer-events:none}.permit-card>*{position:relative}.permit-heading{display:flex;align-items:center;gap:16px;border-bottom:2px solid #173b63;padding-bottom:14px;margin-bottom:20px}.permit-heading img{width:64px;height:64px;object-fit:contain}.permit-heading h1{font-size:1.25rem;margin:0;color:#173b63}.permit-heading p{margin:3px 0 0;color:#5f6874}
</style>
<div class="permit-card">
<div class="permit-heading"><img src="{{asset('images/mauritius-coat-of-arms.jpg')}}" alt="Mauritius coat of arms"><div><h1>Ministry of Labour and Industrial Relations</h1><p>Work Permit Record</p></div></div>
<h2 class="h4 mb-3">{{ $permit->exists?'Edit':'Create' }} permit</h2>
<form method="post" enctype="multipart/form-data" action="{{ $permit->exists?route('permits.update',$permit):route('permits.store') }}">@csrf @if($permit->exists)@method('PUT')@endif
<div class="row g-3">
@foreach(['permit_number'=>'Permit number','holder_name'=>'Holder name','nationality'=>'Nationality','passport_number'=>'Passport number','passport_country'=>'Passport issuing country','passport_issue_date'=>'Passport issue date','occupation'=>'Occupation','employer'=>'Employer','employment_duration'=>'Employment duration','valid_from'=>'Validity start date','valid_to'=>'Validity end date','payment_amount'=>'Amount (Rs)','receipt_number'=>'Receipt number','payment_date'=>'Payment date'] as $key=>$label)
<div class="col-md-6"><label class="form-label" for="{{$key}}">{{$label}}</label><input id="{{$key}}" class="form-control" name="{{$key}}" value="{{old($key,$permit->$key)}}" type="{{str_contains($key,'date')||in_array($key,['valid_from','valid_to'])?'date':'text'}}" required></div>
@endforeach
<div class="col-md-6"><label class="form-label" for="photo">Holder photo (JPG/JPEG, maximum 5 MB)</label><input id="photo" class="form-control" type="file" name="photo" accept="image/jpeg,.jpg,.jpeg" {{ $permit->exists?'':'required' }}>@if($permit->exists)<div class="form-text">Leave blank to keep the current photo.</div>@endif</div>
<div class="col-md-6"><label class="form-label" for="signature">Authorized signature image (optional, JPG/JPEG; maximum 2 MB)</label><input id="signature" class="form-control" type="file" name="signature" accept="image/jpeg,.jpg,.jpeg">@if($permit->signature_path)<div class="form-text">A signature image is currently saved. Upload another to replace it.</div>@else<div class="form-text">The signature image will appear above the signatory name.</div>@endif</div>
</div><button class="btn btn-primary mt-4">Save and generate one-page PDF</button></form>
</div>
@endsection
