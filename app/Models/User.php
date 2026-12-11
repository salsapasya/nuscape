<?php

namespace App\Models;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'google_id',
        'avatar',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getAvatarUrlAttribute(): string
    {
        if (!$this->avatar) {
            return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1B4332&color=FAF7F2';
        }

        if (str_starts_with($this->avatar, 'http')) {
            return $this->avatar;
        }

        return asset('storage/' . $this->avatar);
    }

    public function sendPasswordResetNotification($token): void
    {
        $apiKey = config('services.brevo.key')
            ?: env('BREVO_API_KEY')
            ?: ($_ENV['BREVO_API_KEY'] ?? getenv('BREVO_API_KEY') ?: null);

        if (!$apiKey) {
            $this->notify(new ResetPassword($token));
            return;
        }

        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ], false));

        $senderEmail = config('mail.from.address')
            ?: ($_ENV['MAIL_FROM_ADDRESS'] ?? getenv('MAIL_FROM_ADDRESS') ?: 'nuscapeid@gmail.com');
        $senderName = config('mail.from.name')
            ?: ($_ENV['MAIL_FROM_NAME'] ?? getenv('MAIL_FROM_NAME') ?: 'NUSCAPE');

        $safeName = htmlspecialchars((string) $this->name, ENT_QUOTES, 'UTF-8');
        $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8');

        $htmlContent = <<<HTML
        <div style="font-family: 'Plus Jakarta Sans', Arial, sans-serif; background-color: #faf7f2; padding: 32px 16px; color: #1f2937;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e5e7eb; overflow: hidden;">
                <div style="background-color: #1B4332; padding: 24px; text-align: center;">
                    <h1 style="margin: 0; color: #FAF7F2; font-size: 22px; letter-spacing: 1px;">NUSCAPE</h1>
                    <p style="margin: 4px 0 0; color: #d1fae5; font-size: 12px;">JEMBER TRAVEL</p>
                </div>
                <div style="padding: 28px 24px;">
                    <p style="margin-top: 0; font-size: 15px;">Halo <strong>{$safeName}</strong>,</p>
                    <p style="font-size: 14px; line-height: 1.6; color: #4b5563;">
                        Kami menerima permintaan untuk mengatur ulang kata sandi akun NUSCAPE Anda. Klik tombol di bawah ini untuk membuat kata sandi baru:
                    </p>
                    <div style="text-align: center; margin: 28px 0;">
                        <a href="{$safeUrl}" style="display: inline-block; background-color: #e05279; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 14px; padding: 12px 28px; border-radius: 999px;">
                            Atur Ulang Kata Sandi
                        </a>
                    </div>
                    <p style="font-size: 13px; line-height: 1.6; color: #6b7280;">
                        Tautan ini berlaku selama 60 menit. Jika Anda tidak merasa meminta pengaturan ulang kata sandi, abaikan saja email ini.
                    </p>
                    <hr style="border: none; border-top: 1px solid #f3f4f6; margin: 20px 0;">
                    <p style="font-size: 12px; color: #9ca3af; word-break: break-all; margin-bottom: 0;">
                        Jika tombol di atas tidak berfungsi, salin dan buka tautan berikut di browser Anda:<br>
                        <a href="{$safeUrl}" style="color: #1B4332;">{$safeUrl}</a>
                    </p>
                </div>
            </div>
        </div>
        HTML;

        $http = Http::withHeaders([
            'api-key' => $apiKey,
            'accept' => 'application/json',
        ])->timeout(15);

        if (app()->environment('local')) {
            $http = $http->withoutVerifying();
        }

        $response = $http->post('https://api.brevo.com/v3/smtp/email', [
            'sender' => [
                'name' => $senderName,
                'email' => $senderEmail,
            ],
            'to' => [
                [
                    'email' => $this->getEmailForPasswordReset(),
                    'name' => $this->name,
                ],
            ],
            'subject' => 'Atur Ulang Kata Sandi — NUSCAPE',
            'htmlContent' => $htmlContent,
        ]);

        if (!$response->successful()) {
            $detail = $response->json('message') ?? $response->body();
            throw new RuntimeException('Brevo API (' . $response->status() . '): ' . $detail);
        }
    }
}
