<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ActiveSession
 * 
 * @property int $id
 * @property int|null $user_id
 * @property string $mac_address
 * @property string|null $ip_address
 * @property int|null $package_id
 * @property Carbon|null $start_time
 * @property Carbon|null $end_time
 * @property int|null $data_used_mb
 * @property bool|null $is_active
 * @property Carbon|null $created_at
 * 
 * @property User|null $user
 * @property Package|null $package
 *
 * @package App\Models
 */
class ActiveSession extends Model
{
	protected $table = 'active_sessions';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'package_id' => 'int',
		'start_time' => 'datetime',
		'end_time' => 'datetime',
		'data_used_mb' => 'int',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'user_id',
		'mac_address',
		'ip_address',
		'package_id',
		'start_time',
		'end_time',
		'data_used_mb',
		'is_active'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function package()
	{
		return $this->belongsTo(Package::class);
	}
}
