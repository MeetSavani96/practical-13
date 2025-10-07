<?php
/**
 * Contact/Feedback Form - Practice 13
 * Simple contact form with basic validation and spam protection
 */

require_once 'config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic validation
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $feedback = sanitizeInput($_POST['message'] ?? '');
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($subject) || empty($feedback)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($feedback) < 10) {
        $error = 'Message must be at least 10 characters long.';
    } else {
        // Simple spam protection - check for excessive links
        if (substr_count(strtolower($feedback), 'http') > 2) {
            $error = 'Message contains too many links. Please remove some and try again.';
        } else {
            // Save to file (in a real application, you'd save to database or send email)
            $timestamp = date('Y-m-d H:i:s');
            $contactData = "--- Contact Form Submission ---\n";
            $contactData .= "Date: {$timestamp}\n";
            $contactData .= "Name: {$name}\n";
            $contactData .= "Email: {$email}\n";
            $contactData .= "Subject: {$subject}\n";
            $contactData .= "Message: {$feedback}\n";
            $contactData .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n\n";
            
            // Create feedback directory if it doesn't exist
            if (!is_dir('feedback')) {
                mkdir('feedback', 0755, true);
            }
            
            file_put_contents('feedback/contacts.txt', $contactData, FILE_APPEND | LOCK_EX);
            
            // Log the contact attempt
            logSecurityEvent('CONTACT_FORM_SUBMITTED', "From: {$email}, Subject: {$subject}");
            
            $message = 'Thank you for your feedback! We will get back to you soon.';
            
            // Clear form data
            $name = $email = $subject = $feedback = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - SecureAuth Pro</title>
    <link rel="stylesheet" href="css/basic_style.css">
    <style>
        .contact-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(124, 60, 33, 0.1);
        }
        
        .contact-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            margin-bottom: 5px;
            color: #7C3C21;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            padding: 12px;
            border: 2px solid #F9C49A;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #EC823A;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #EC823A, #F9C49A);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #EC823A;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }
        
        .message.success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .message.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <div class="contact-header">
            <h1>Contact Us</h1>
            <p>We'd love to hear your feedback about SecureAuth Pro!</p>
        </div>
        
        <?php if ($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="contact-form">
            <div class="form-group">
                <label for="name">Your Name *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="subject">Subject *</label>
                <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>" placeholder="Brief description of your message" required>
            </div>
            
            <div class="form-group">
                <label for="message">Your Message *</label>
                <textarea id="message" name="message" placeholder="Tell us about your experience, suggestions, or questions..." required><?php echo htmlspecialchars($feedback ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Send Message</button>
        </form>
        
        <div class="back-link">
            <a href="landing.html">← Back to Home</a>
        </div>
    </div>
</body>
</html>
