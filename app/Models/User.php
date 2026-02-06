<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $connection = 'user-db';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'furigana',
        'zip',
        'prefecture_id',
        'address',
        'phone_prefix',
        'phone',
        'phone_hash',
        'email',
        'email_hash',
        'password',
        'verify_code',
        'authn_cred_id',
        'authn_public_key',
        'authn_sign_count',
        'current_session_id',
        'is_active',
        'via_system',
        'deleted',
    ];

    protected $casts = [
        'name' => 'encrypted',
        'furigana' => 'encrypted',
        'zip' => 'encrypted',
        'address' => 'encrypted',
        'phone' => 'encrypted',
        'email' => 'encrypted',
    ];

    public static function gen()
    {
        $self = new self;
        $self->phone_prefix = '+81';
        $self->address = '';
        $self->deleted = false;
        return $self;
    }

    public function updateCurrentSession($sessionId)
    {
        // 古いセッションがあれば削除
        if ($this->current_session_id) {
            $this->destroySession($this->current_session_id);
        }

        // 新しいセッションIDを保存
        $this->update(['current_session_id' => $sessionId]);
    }

    public function destroySession($sessionId)
    {
        // Redisからセッションを削除
        $sessionKey = config('session.cookie') . ':' . $sessionId;
        Cache::forget($sessionKey);
    }

    public function logoutOtherSessions()
    {
        if ($this->current_session_id) {
            $this->destroySession($this->current_session_id);
        }
    }

    public static function genCode()
    {
        return str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }
}
