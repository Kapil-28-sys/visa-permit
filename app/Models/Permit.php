<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Permit extends Model
{
    protected $fillable = ['permit_number','holder_name','nationality','passport_number','passport_country','passport_issue_date','occupation','employer','employment_duration','valid_from','valid_to','payment_amount','receipt_number','payment_date','photo_path','signature_path','pdf_path'];
    protected $casts = ['passport_issue_date'=>'date','valid_from'=>'date','valid_to'=>'date','payment_date'=>'date','payment_amount'=>'decimal:2'];
    protected static function booted(): void
    {
        static::creating(function (Permit $permit) { $permit->uuid ??= (string) Str::uuid(); });
    }
}
