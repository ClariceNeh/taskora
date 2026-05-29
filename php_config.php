<!-- config/phpmailer_config.php -->
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once '../vendor/autoload.php';

function sendReminderEmail($user_email, $user_name, $task_title, $due_datetime, $priority) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@gmail.com'; // Replace with your Gmail
        $mail->Password   = 'your-app-password';     // Replace with app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('your-email@gmail.com', 'Taskora Reminder');
        $mail->addAddress($user_email, $user_name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = "Task Reminder: $task_title";
        $mail->Body    = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
                    .container { background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: auto; }
                    .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; }
                    .content { padding: 20px; }
                    .priority { display: inline-block; padding: 5px 15px; border-radius: 20px; color: white; font-weight: bold; }
                    .priority-high { background: #dc3545; }
                    .priority-medium { background: #ffc107; color: #333; }
                    .priority-low { background: #28a745; }
                    .footer { text-align: center; margin-top: 30px; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Taskora</h1>
                        <p>Plan Better. Finish Faster.</p>
                    </div>
                    <div class='content'>
                        <h2>Hello $user_name!</h2>
                        <p>This is a reminder for your upcoming task:</p>
                        <h3>$task_title</h3>
                        <p><strong>Due Date:</strong> $due_datetime</p>
                        <p><strong>Priority:</strong> <span class='priority priority-" . strtolower($priority) . "'>$priority</span></p>
                        <p style='margin-top: 30px;'>Don't forget to complete your task on time!</p>
                    </div>
                    <div class='footer'>
                        <p>Taskora - Plan Better. Finish Faster.</p>
                    </div>
                </div>
            </body>
            </html>
        ";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>