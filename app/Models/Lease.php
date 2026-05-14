<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lease extends Model {
    protected $primaryKey = 'LeaseID';
    protected $fillable = ['StartDate','EndDate','SecurityDeposit','Status','TenantID'];
    protected $casts = ['StartDate'=>'date','EndDate'=>'date'];
    public function tenant() { return $this->belongsTo(Tenant::class,'TenantID','TenantID'); }
}