<?php
session_start();
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'pl';
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    $lang = $_GET['lang'];
}
include 'includes/language.php';

// Form processing
$message_status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $name = trim($_POST['name'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validate all fields are filled
    if (empty($name) || empty($telephone) || empty($email) || empty($message)) {
        $message_status = 'validation_error';
    } else {
        // For now, let's save to a local file since external MySQL connection isn't available in Replit
        // This is a temporary solution until proper database connection is configured
        $feedback_data = [
            'timestamp' => date('Y-m-d H:i:s'),
            'name' => $name,
            'telephone' => $telephone,
            'email' => $email,
            'message' => $message
        ];
        
        try {
            // Save to a local CSV file for now
            $csv_line = date('Y-m-d H:i:s') . ',' . 
                       '"' . str_replace('"', '""', $name) . '",' . 
                       '"' . str_replace('"', '""', $telephone) . '",' . 
                       '"' . str_replace('"', '""', $email) . '",' . 
                       '"' . str_replace('"', '""', $message) . '"' . "\n";
            
            file_put_contents('feedback_submissions.csv', $csv_line, FILE_APPEND | LOCK_EX);
            $message_status = 'success';
        } catch (Exception $e) {
            $message_status = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $text['contact']; ?> - Advantex</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main>
        <section class="hero" style="position: relative;">
            <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(40,40,40,0.55);z-index:1;"></div>
            <div class="container" style="position:relative;z-index:2;">
                <div class="hero-content">
                    <h1><?php echo $text['contact']; ?></h1>
                    <p><?php echo $lang == 'pl' ? 'Skontaktuj się z nami, aby omówić swój projekt' : 'Contact us to discuss your project'; ?></p>
                </div>
            </div>
        </section>
        <section class="contact-section" style="padding: 4rem 0;">
            <div class="container">
                <div class="contact-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;">
                    <div class="contact-info">
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['phone']; ?></h3>
                            <p><a href="tel:+48123456789" style="text-decoration:none;color:inherit;">+48 693 514 289</a></p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['email']; ?></h3>
                            <p><a href="mailto:jannacorp@gmail.com" style="text-decoration:none;color:inherit;">jannacorp@gmail.com</a></p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['working_hours']; ?></h3>
                            <p><?php echo $text['weekdays']; ?><br>
                            <?php echo $text['weekend']; ?></p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['company_data']; ?></h3>
                            <p>NIP: 6783178928</p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['service_area']; ?></h3>
                            <p><strong><?php echo $text['service_area_info']; ?></strong></p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $lang == 'pl' ? 'Media społecznościowe' : 'Social Media'; ?></h3>
                            <div class="social-links" style="margin-top: 1rem;">
                                <a href="https://www.facebook.com/profile.php?id=100081200075617&rdid=2mJbdgw2dAhgOAp5#" target="_blank">Facebook</a>
                                <a href="https://www.instagram.com/advantex_jana?igsh=djJwdjd6bGNoZG03" target="_blank">Instagram</a>
                            </div>
                        </div>
                    </div>
                    <div class="feedback-form">
                        <h3><?php echo $text['feedback_form']; ?></h3>
                        
                        <?php if ($message_status === 'success'): ?>
                            <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                <?php echo $text['message_sent']; ?>
                            </div>
                        <?php elseif ($message_status === 'validation_error'): ?>
                            <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                <?php echo $text['all_fields_required']; ?>
                            </div>
                        <?php elseif ($message_status === 'error'): ?>
                            <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                <?php echo $text['message_error']; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" style="display: flex; flex-direction: column; gap: 1rem;">
                            <div>
                                <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><?php echo $text['name_field']; ?></label>
                                <input type="text" id="name" name="name" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem;" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                            
                            <div>
                                <label for="telephone" style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><?php echo $text['phone_field']; ?></label>
                                <input type="tel" id="telephone" name="telephone" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem;" value="<?php echo isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : ''; ?>">
                            </div>
                            
                            <div>
                                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><?php echo $text['email_field']; ?></label>
                                <input type="email" id="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem;" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                            
                            <div>
                                <label for="message" style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><?php echo $text['message_field']; ?></label>
                                <textarea id="message" name="message" required rows="6" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; resize: vertical;"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                            </div>
                            
                            <button type="submit" name="submit_feedback" style="background: #34495e; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; transition: background-color 0.3s;" onmouseover="this.style.background='#3498db'" onmouseout="this.style.background='#34495e'"><?php echo $text['send_message']; ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>