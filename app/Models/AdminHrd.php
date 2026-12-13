<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class AdminHrd extends Authenticatable { protected $table='admin_hrd'; public $timestamps=false; protected $fillable=['username','password_hash','foto']; protected $hidden=['password_hash']; public function getAuthPassword(){ return $this->password_hash; } }
