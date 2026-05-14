<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Room extends Model {
    protected $primaryKey = 'RoomID';
    protected $fillable = ['RoomNumber','RoomType','MonthlyRate','Status','OwnerID'];
    public function owner() { return $this->belongsTo(Owner::class,'OwnerID','OwnerID'); }
    public function tenants() { return $this->hasMany(Tenant::class,'RoomID','RoomID'); }
    public function activeTenants() { return $this->hasMany(Tenant::class,'RoomID','RoomID')->where('Status','Active'); }
    public function utilities() { return $this->hasMany(Utility::class,'RoomID','RoomID'); }
    public function expenses() { return $this->hasMany(Expense::class,'RoomID','RoomID'); }
}