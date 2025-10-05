<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Package
 * 
 * @property int $id
 * @property string $name
 * @property int $duration_hours
 * @property float $price_fcfa
 * @property string|null $description
 * @property bool|null $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|ActiveSession[] $active_sessions
 * @property Collection|Payment[] $payments
 *
 * @package App\Models
 */
class Package extends Model
{
	protected $table = 'packages';

	protected $casts = [
		'duration_hours' => 'int',
		'price_fcfa' => 'float',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'name',
		'duration_hours',
		'price_fcfa',
		'description',
		'is_active'
	];

	public function active_sessions()
	{
		return $this->hasMany(ActiveSession::class);
	}

	public function payments()
	{
		return $this->hasMany(Payment::class);
	}
}
