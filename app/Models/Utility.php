<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Utility extends Model {
    protected $primaryKey = 'UtilityID';
    protected $fillable = ['PrevReading','CurrReading','Date','BillingPeriod','UtilityType','RatePerUnit','TotalAmount','RoomID'];
    protected $casts = ['Date'=>'date'];
    public function room() { return $this->belongsTo(Room::class,'RoomID','RoomID'); }
    public function getConsumptionAttribute() { return $this->CurrReading - $this->PrevReading; }
}