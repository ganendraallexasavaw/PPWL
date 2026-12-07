<?php

namespace App\Notifications;

use App\Models\Anggota;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotifikasiPendaftaranBaru extends Notification implements ShouldQueue
{
    use Queueable;

    public Anggota $anggota;

    /**
     * Create a new notification instance.
     */
    public function __construct(Anggota $anggota)
    {
        $this->anggota = $anggota;
    }

    /**
     * Delivery Channels untuk Notifikasi Pendaftaran Admin.
     * Menggunakan channel 'database' agar langsung tersimpan ke tabel `notifications`
     * dan muncul secara real-time di lonceng notifikasi dashboard admin tanpa membebani email.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('[Perpustakaan Digital] Notifikasi Anggota Baru: ' . $this->anggota->nama)
            ->greeting('Halo Administrator Perpustakaan,')
            ->line('Terdapat anggota mahasiswa baru yang berhasil mendaftar pada sistem perpustakaan digital:')
            ->line('• Nomor Anggota: ' . $this->anggota->nomor_anggota)
            ->line('• Nama Lengkap: ' . $this->anggota->nama)
            ->line('• Email: ' . $this->anggota->email)
            ->line('• Program Studi: ' . ($this->anggota->jurusan ?? '-'))
            ->line('• No. Kontak: ' . $this->anggota->no_telp)
            ->action('Kelola Data Anggota', url('/anggota'))
            ->line('Notifikasi ini diproses secara asinkron di latar belakang menggunakan Laravel Queue.');
    }

    /**
     * Get the array representation of the notification.
     * Disimpan ke tabel database `notifications`.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'judul' => 'Pendaftaran Anggota Baru',
            'pesan' => $this->anggota->nama . ' telah mendaftar dengan nomor ' . $this->anggota->nomor_anggota,
            'anggota_id' => $this->anggota->id,
            'nomor_anggota' => $this->anggota->nomor_anggota,
            'nama' => $this->anggota->nama,
            'email' => $this->anggota->email,
            'jurusan' => $this->anggota->jurusan,
            'waktu' => now()->toDateTimeString(),
        ];
    }
}
