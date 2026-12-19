<?php

namespace App\Support;

use App\Mail\SiteMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Notifier
{
    public static function send(string $to, string $subject, string $view, array $data = [], ?string $replyTo = null): void
    {
        try {
            Mail::to($to)->send(new SiteMail($subject, $view, $data, $replyTo));
        } catch (\Throwable $e) {
            Log::warning('Mail to '.$to.' failed: '.$e->getMessage());
        }
    }

    public static function admin(string $subject, string $view, array $data = [], ?string $replyTo = null): void
    {
        self::send(Site::get('admin_email'), $subject, $view, $data, $replyTo);
    }
}
