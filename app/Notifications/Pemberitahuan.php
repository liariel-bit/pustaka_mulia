<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

// Pemberitahuan di dalam web (ikon lonceng), disimpan di tabel notifications
class Pemberitahuan extends Notification
{
    public function __construct(
        public string $judul,
        public string $pesan,
        public string $url,
        public ?string $kunci = null, // supaya pengingat yang sama tidak dikirim dua kali
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'url' => $this->url,
            'kunci' => $this->kunci,
        ];
    }
}
