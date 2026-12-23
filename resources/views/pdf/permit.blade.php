<!doctype html>
<html><head><meta charset="utf-8"><style>
@page{size:legal;margin:12mm}body{font-family:DejaVu Sans,sans-serif;font-size:10pt;line-height:1.35;color:#172033;margin:0}.sample-stamp{position:fixed;top:40%;left:7%;width:86%;box-sizing:border-box;text-align:center;font:bold 30pt DejaVu Sans;color:#a00000;border:5px solid #a00000;padding:12px;transform:rotate(-17deg);opacity:.75;z-index:5}.title{text-align:center;border-bottom:2px solid #263d5a;padding:0 0 12px}.title h1{font-size:18pt;margin:0 0 5px}.title p{font-size:12pt;margin:0}.banner{text-align:center;font-size:15pt;font-weight:bold;margin:18px 0;padding:8px;background:#e9eef5}.meta{text-align:right;font-weight:bold}.body{width:100%;margin-top:18px}.photo{width:105px;height:128px;object-fit:cover;border:1px solid #777}.details{padding-left:14px;vertical-align:top}.section{margin-top:16px}.qr{width:68px;height:68px}.footer{margin-top:20px;border-top:1px solid #9aa4b2;padding-top:10px;font-size:9pt}.curator{text-align:right}
</style></head><body>
<div class="sample-stamp">SAMPLE – NOT VALID</div>
<header class="title"><h1>Aurora Guild of Lunaria</h1><p>Lunar Work Record Code · Fictional Sample Record</p></header>
<div class="banner">SAMPLE WORK RECORD</div>
<div class="meta">Record No: {{$permit->permit_number}}</div>
<table class="body"><tr><td style="width:120px"><img class="photo" src="{{$photoDataUri}}" alt="Sample portrait"></td><td class="details"><b>{{strtoupper($permit->holder_name)}}</b><br>Nationality: {{$permit->nationality}}<br>Passport: {{$permit->passport_number}} (issued in {{$permit->passport_country}} on {{$permit->passport_issue_date->format('d-m-Y')}})<br>Sample role: {{strtoupper($permit->occupation)}}<br>Organisation: {{strtoupper($permit->employer)}}<br>Sample duration: {{$permit->employment_duration}}<br>Fictional destination: Lunaria</td></tr></table>
<div class="section"><b>Sample dates</b><br>Generated: {{now()->format('d M Y')}}<br>From {{$permit->valid_from->format('d M Y')}} to {{$permit->valid_to->format('d M Y')}}</div>
<div class="section"><b>Sample payment data</b><br>Amount: Rs {{number_format((float)$permit->payment_amount,2)}} · Receipt: {{$permit->receipt_number}} · Date: {{$permit->payment_date->format('d M Y')}}</div>
<div class="section"><b>Sample conditions</b><br>This fictional record is for demonstration only. It grants no permission, status, employment rights, or travel authorization. The Aurora Guild of Lunaria and Lunar Work Record Code are invented.</div>
<table class="footer"><tr><td><img class="qr" src="{{$qrDataUri}}" alt="Sample record lookup QR"></td><td class="curator"><b>Elowen Starling</b><br>Sample Records Curator<br>Aurora Guild of Lunaria<br><br>Record lookup: {{$verifyUrl}}</td></tr></table>
</body></html>
