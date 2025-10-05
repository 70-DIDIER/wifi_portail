<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Statistic
 * 
 * @property int $id
 * @property Carbon $date
 * @property int|null $total_users
 * @property float|null $total_payments
 * @property int|null $total_data_mb
 * @property int|null $peak_users
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Statistic extends Model
{
	protected $table = 'statistics';

	protected $casts = [
		'date' => 'datetime',
		'total_users' => 'int',
		'total_payments' => 'float',
		'total_data_mb' => 'int',
		'peak_users' => 'int'
	];

	protected $fillable = [
		'date',
		'total_users',
		'total_payments',
		'total_data_mb',
		'peak_users'
	];
}
