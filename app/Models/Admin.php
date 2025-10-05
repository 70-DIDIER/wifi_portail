<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Admin
 * 
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property string|null $email
 * @property string|null $role
 * @property bool|null $is_active
 * @property Carbon|null $last_login
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Admin extends Model
{
	protected $table = 'admins';

	protected $casts = [
		'is_active' => 'bool',
		'last_login' => 'datetime'
	];

	protected $fillable = [
		'username',
		'password_hash',
		'email',
		'role',
		'is_active',
		'last_login'
	];
}
