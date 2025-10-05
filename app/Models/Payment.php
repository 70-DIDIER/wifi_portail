<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Payment
 * 
 * @property int $id
 * @property int|null $user_id
 * @property int|null $package_id
 * @property float $amount
 * @property string|null $currency
 * @property string $payment_method
 * @property string|null $transaction_id
 * @property string|null $payment_status
 * @property Carbon|null $payment_time
 * @property Carbon|null $expiry_time
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User|null $user
 * @property Package|null $package
 *
 * @package App\Models
 */
class Payment extends Model
{
	protected $table = 'payments';

	protected $casts = [
		'user_id' => 'int',
		'package_id' => 'int',
		'amount' => 'float',
		'payment_time' => 'datetime',
		'expiry_time' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'package_id',
		'amount',
		'currency',
		'payment_method',
		'transaction_id',
		'payment_status',
		'payment_time',
		'expiry_time'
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
