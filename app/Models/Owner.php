<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Owner extends Model {
    protected $primaryKey = 'OwnerID';
    protected $fillable = ['FirstName','LastName','ContactNum'];
    public function rooms() { return $this->hasMany(Room::class,'OwnerID','OwnerID'); }
    public function expenses() { return $this->hasMany(Expense::class,'OwnerID','OwnerID'); }
    public function getFullNameAttribute() { return $this->FirstName.' '.$this->LastName; }
}