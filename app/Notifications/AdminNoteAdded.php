<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AdminNoteAdded extends Notification
{
    use Queueable;

    protected $task;
    protected $log;
    protected $admin;
    protected bool $sendEmail;

    public function __construct($task, $log, $admin, bool $sendEmail = false)
    {
        $this->task      = $task;
        $this->log       = $log;
        $this->admin     = $admin;
        $this->sendEmail = $sendEmail;
    }

    /**
     * - database: selalu (web notif)
     * - mail: opsional
     */
    public function via($notifiable): array
    {
        return $this->sendEmail ? ['database', 'mail'] : ['database'];
    }

    /**
     * DATABASE (WEB NOTIF)
     */
    public function toDatabase($notifiable): array
    {
        return [
            'type'       => 'admin_note',
            'task_id'    => (int) $this->task->id,
            'task_title' => (string) $this->task->title,
            'admin_name' => (string) $this->admin->name,
            'progress'   => (int) ($this->log->progress ?? 0),

            // ✅ konsisten: admin_note
            'admin_note' => (string) ($this->log->admin_note ?? ''),

            // ✅ aman: pakai id
            'url'        => route('tasks.show', $this->task->id),

            // ✅ optional (berguna untuk push/toast)
            'title'      => '📌 Catatan Admin',
            'body'       => (string) ($this->log->admin_note ?? 'Ada catatan baru dari admin'),

            'created_at' => now(),
        ];
    }

    /**
     * EMAIL (OPSIONAL)
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('📌 Catatan Admin pada Task Anda')
            ->greeting('Halo ' . $notifiable->name)
            ->line('Admin memberikan catatan pada progres task berikut:')
            ->line('📋 Task: ' . $this->task->title)
            ->line('📊 Progress: ' . $this->log->progress . '%')
            ->line('📝 Catatan Admin:')
            ->line('"' . $this->log->admin_note . '"')
            ->action('Lihat Detail Task', route('tasks.show', $this->task->id))
            ->line('Silakan cek dan tindak lanjuti jika diperlukan.');
    }
}
