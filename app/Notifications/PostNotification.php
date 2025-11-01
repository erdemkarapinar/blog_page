<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class PostNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $post;

    /**
     * Create a new notification instance.
     */
    public function __construct($post)
    {
        $this->post = $post;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail','database', 'broadcast'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->line($this->post->title' başlıklı yeni bir yazı yayınlandı.')
            ->action('Bu linkten yazıya ulaşabilirsiniz.', url('/'))
            ->line('Şimdiden iyi okumalar!!!');
    }
    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->post->title,
            'message' => "{$this->post->user->name} tarafından \"{$this->post->title}\" başlıklı yeni bir yazı yayınlandı.",
            'post_id' => $this->post->id,
            'author_name' => $this->post->user->name,
            'author_lastname' => $this->post->user->lastname,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new \Illuminate\Notifications\Messages\BroadcastMessage([
            'title' => $this->post->title,
            'message' => "{$this->post->user->name} tarafından \"{$this->post->title}\" başlıklı yeni bir yazı yayınlandı.",
            'post_id' => $this->post->id,
            'author_name' => $this->post->user->name,
            'author_lastname' => $this->post->user->lastname,
        ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
