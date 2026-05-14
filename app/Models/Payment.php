<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model {
    protected $primaryKey = 'PaymentID';
    protected $fillable = ['Amount','Date','PaymentMethod','PaymentType','Status','Notes','TenantID'];
    protected $casts = ['Date'=>'date'];
    public function tenant() { return $this->belongsTo(Tenant::class,'TenantID','TenantID'); }
}