<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    //
    use HasFactory;
    protected $fillable = [
    'name', 'code', 'plate', 'year', 'occupant_capacity', 'load_capacity',
    'fuel_capacity', 'compaction_capacity', 'description', 'status',
    'brand_id', 'model_id', 'type_id', 'color_id',
    ];

    public function brand()  { return $this->belongsTo(Brand::class); }
    public function model()  { return $this->belongsTo(Brandmodel::class, 'model_id'); }
    public function type()   { return $this->belongsTo(Vehicletype::class, 'type_id'); }
    public function color()  { return $this->belongsTo(Vehiclecolor::class, 'color_id'); }
    public function images() { return $this->hasMany(Vehicleimage::class); }
    public function timetables() { return $this->hasMany(Maintenancetimetable::class, 'vehicle_id'); }

    public function getProfileImageUrlAttribute(): string
    {
        $image = $this->images->firstWhere('profile', 1) ?? $this->images->first();

        return $image ? asset('storage/' . $image->image) : asset('images/no_logo.svg');
    }
}
