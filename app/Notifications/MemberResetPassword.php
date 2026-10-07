<?php

namespace App\Notifications;

use App\Settings\GeneralSettings;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Üye şifre sıfırlama bağlantısı. $invite=true ise yeni üyeye "hesabınızı aktifleştirin" daveti olarak gönderilir.
 */
class MemberResetPassword extends Notification
{
    public function __construct(public string $token, public bool $invite = false) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('member.password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()]);
        $site = app(GeneralSettings::class)->site_name;

        if ($this->invite) {
            return (new MailMessage)
                ->subject("{$site} üye paneli davetiniz")
                ->greeting("Merhaba {$notifiable->first_name},")
                ->line("{$site} üyeliğiniz onaylandı. Aşağıdaki bağlantıdan şifrenizi belirleyerek üye panelinize giriş yapabilir, aidatlarınızı görüntüleyip online ödeyebilirsiniz.")
                ->action('Şifremi Belirle', $url)
                ->line('Bu bağlantı 24 saat geçerlidir.');
        }

        return (new MailMessage)
            ->subject('Şifre sıfırlama talebi')
            ->greeting("Merhaba {$notifiable->first_name},")
            ->line('Hesabınız için bir şifre sıfırlama talebi aldık.')
            ->action('Şifremi Sıfırla', $url)
            ->line('Bu talebi siz yapmadıysanız bu e-postayı dikkate almayınız.');
    }
}
