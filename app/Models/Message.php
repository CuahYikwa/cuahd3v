<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'subject',
        'message',
        'status',
        'ip_address',
    ];

    public function getWhatsappUrlAttribute(): string
    {
        $cleanNumber = preg_replace('/[^0-9]/', '', $this->whatsapp);

        if (str_starts_with($cleanNumber, '0')) {
            $cleanNumber = '62' . substr($cleanNumber, 1);
        }

        $text = urlencode("Halo {$this->name}, terima kasih telah menghubungi CUAHD3V terkait \"{$this->subject}\". ");

        return "https://wa.me/{$cleanNumber}?text={$text}";
    }
}