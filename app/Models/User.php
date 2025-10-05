<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class User
 * 
 * @property int $id
 * @property string $mac_address
 * @property string|null $ip_address
 * @property string|null $username
 * @property string|null $phone_number
 * @property string|null $email
 * @property string|null $device_info
 * @property Carbon|null $connection_time
 * @property Carbon|null $last_activity
 * @property string|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|ActiveSession[] $active_sessions
 * @property Collection|Payment[] $payments
 * @property Collection|SystemLog[] $system_logs
 *
 * @package App\Models
 */
class User extends Model
{
	protected $table = 'users';

	protected $casts = [
		'connection_time' => 'datetime',
		'last_activity' => 'datetime'
	];

	protected $fillable = [
		'mac_address',
		'ip_address',
		'username',
		'phone_number',
		'email',
		'device_info',
		'connection_time',
		'last_activity',
		'status'
	];

	public function active_sessions()
	{
		return $this->hasMany(ActiveSession::class);
	}

	public function payments()
	{
		return $this->hasMany(Payment::class);
	}

	public function system_logs()
	{
		return $this->hasMany(SystemLog::class);
	}
}
