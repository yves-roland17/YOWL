<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;

class Comment extends Model
{
    use HasFactory;
	protected $table = 'comments';

	protected $casts = [
		'user_id' => 'int',
		'url_id' => 'int',
		'parent_id' => 'int'
	];

	protected $fillable = [
		'title',
		'content',
		'user_id',
		'url_id',
		'parent_id'
	];

	public function comment()
	{
		return $this->belongsTo(Comment::class, 'parent_id');
	}

	public function url()
	{
		return $this->belongsTo(Url::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function comments()
	{
		return $this->hasMany(Comment::class, 'parent_id');
	}

	public function likes()
	{
		return $this->hasMany(Like::class);
	}
}
