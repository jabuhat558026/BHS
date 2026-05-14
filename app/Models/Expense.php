<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Expense extends Model {
    protected $primaryKey = 'ExpenseID';
    protected $fillable = ['Description','Amount','ExpenseDate','Category','Notes','OwnerID','RoomID'];
    protected $casts = ['ExpenseDate'=>'date'];
    public function owner() { return $this->belongsTo(Owner::class,'OwnerID','OwnerID'); }
    public function room() { return $this->belongsTo(Room::class,'RoomID','RoomID'); }
}