<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Url extends Model
{
     use HasFactory;
	protected $table = 'urls';

	protected $casts = [
		'user_id' => 'int'
	];

	protected $fillable = [
		'link',
		'user_id'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function comments()
	{
		return $this->hasMany(Comment::class);
	}
}
