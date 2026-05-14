<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Tenant extends Model {
    protected $primaryKey = 'TenantID';
    protected $fillable = ['FirstName','LastName','ContactNum','RoomID','Status'];
    public function room() { return $this->belongsTo(Room::class,'RoomID','RoomID'); }
    public function lease() { return $this->hasOne(Lease::class,'TenantID','TenantID'); }
    public function payments() { return $this->hasMany(Payment::class,'TenantID','TenantID'); }
    public function getFullNameAttribute() { return $this->FirstName.' '.$this->LastName; }
}