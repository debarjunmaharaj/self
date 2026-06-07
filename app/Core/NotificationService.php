<?php
namespace App\Core;

class NotificationService {
    protected $db;
    protected $settings;

    public function __construct($db, $settings) {
        $this->db = $db;
        $this->settings = $settings;
    }

    public function send($user_id, $message, $type = 'info', $channels = ['web']) {
        // Always record in web notifications table
        $stmt = $this->db->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $message, $type]);

        // Email Notification
        if (in_array('email', $channels) && ($this->settings['toggle_notification_email'] ?? '0') == '1') {
            $this->sendEmail($user_id, $message);
        }

        // SMS Notification (Stub)
        if (in_array('sms', $channels) && ($this->settings['toggle_notification_sms'] ?? '0') == '1') {
            // Integrate SMS API here
        }

        // WhatsApp Notification (Stub)
        if (in_array('whatsapp', $channels) && ($this->settings['toggle_notification_whatsapp'] ?? '0') == '1') {
            // Integrate WhatsApp Business API here
        }
    }

    protected function sendEmail($user_id, $message) {
        $stmt = $this->db->prepare("SELECT email FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $email = $stmt->fetchColumn();

        if ($email) {
            $subject = "Update from " . ($this->settings['site_name'] ?? 'Earning Hub');
            $headers = "From: no-reply@" . $_SERVER['HTTP_HOST'] . "\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            
            // mail($email, $subject, $message, $headers); 
            // In production, use PHPMailer with SMTP settings from $this->settings
        }
    }
}
