<?php
/**
 * 6ickzone Mailer
 * Features: Mass Mailer, Attachment Support
 */
set_time_limit(0);
error_reporting(0);
session_start();

// --- [CONFIG & AUTH] ---
// Password: 'login'
$password_hash = '$2y$10$ascRRDFKErS0o.8m6fV1ru0HEBJLsxCZg5MZKCOc310iUo.0iISfy'; 

if(!isset($_SESSION['mailer_login'])) {
    if(isset($_POST['pass']) && password_verify($_POST['pass'], $password_hash)) {
        $_SESSION['mailer_login'] = true;
        header("Location: " . $_SERVER['PHP_SELF']); exit;
    } else {
        echo '<!DOCTYPE html><html><head><title>Mailer Login</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"><style>body{background:#0d1117;color:#c9d1d9;font-family:monospace;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}form{border:1px solid #30363d;padding:40px;background:#161b22;border-radius:12px;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,0.5);}input{background:#0d1117;color:#c9d1d9;border:1px solid #30363d;padding:12px;margin:10px 0;border-radius:6px;width:100%;outline:none;}input:focus{border-color:#58a6ff;}input[type=submit]{background:#238636;color:white;cursor:pointer;border:none;font-weight:bold;}.ghost-icon{font-size:50px;color:#58a6ff;margin-bottom:20px;}</style></head><body><form method="POST"><div class="ghost-icon"><i class="fa-solid fa-paper-plane"></i></div><input type="password" name="pass" placeholder="Enter Password" autofocus><input type="submit" value="open"></form></body></html>';
        exit;
    }
}

// Default Values
$message = "<html><body><h1>Hello, how are you?</h1><p>6ickzone sender.</p></body></html>";
$subject = $_SERVER["HTTP_HOST"] ?? "New Notification";
$sender_name = "6ickzone Support";
$sender_email = "noreply@" . ($_SERVER['HTTP_HOST'] ?? "6ickzone.site");
$email_list = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_now'])) {
    $message = stripslashes($_POST['html_msg']);
    $subject = htmlspecialchars($_POST['subject']);
    $sender_email = filter_var($_POST['s_email'], FILTER_SANITIZE_EMAIL);
    $sender_name = htmlspecialchars($_POST['s_name']);
    $email_list = $_POST['emails'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>6ickzone // Mailer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #0d1117; --card: #161b22; --border: #30363d; --text: #c9d1d9; --accent: #58a6ff; --green: #238636; --red: #da3633; }
        body { background: var(--bg); color: var(--text); font-family: 'Segoe UI', Tahoma, sans-serif; padding: 20px; margin: 0; }
        .container { max-width: 950px; margin: auto; background: var(--card); padding: 30px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 10px 40px rgba(0,0,0,0.5); }
        h2 { margin: 0 0 20px 0; color: var(--accent); font-weight: normal; letter-spacing: 1px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #8b949e; font-size: 12px; text-transform: uppercase; }
        input[type="text"], input[type="file"], textarea { width: 100%; padding: 12px; background: #0d1117; border: 1px solid var(--border); border-radius: 6px; color: #fff; box-sizing: border-box; outline: none; font-family: 'Consolas', monospace; }
        input:focus, textarea:focus { border-color: var(--accent); }
        .btn-send { background: var(--green); color: white; border: none; padding: 18px; cursor: pointer; border-radius: 6px; font-weight: bold; width: 100%; font-size: 16px; margin-top: 10px; transition: 0.2s; }
        .btn-send:hover { background: #2ea043; }
        .log { margin-top: 25px; padding: 15px; background: #000; color: #3fb950; font-family: 'Consolas', monospace; font-size: 13px; border-radius: 8px; border: 1px solid #238636; max-height: 400px; overflow-y: auto; }
        .row { display: flex; gap: 15px; }
        .col { flex: 1; }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fa-solid fa-envelope-circle-check"></i> MAILER <span style="font-size:12px; opacity:0.6;">1337</span></h2>
    
    <form action="" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="form-group col">
                <label><i class="fa-solid fa-user"></i> Sender Name:</label>
                <input name="s_name" type="text" value="<?php echo $sender_name; ?>">
            </div>
            <div class="form-group col">
                <label><i class="fa-solid fa-at"></i> Sender Email:</label>
                <input name="s_email" type="text" value="<?php echo $sender_email; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label><i class="fa-solid fa-tag"></i> Subject:</label>
            <input name="subject" type="text" value="<?php echo $subject; ?>">
        </div>

        <div class="row">
            <div class="form-group" style="flex: 2;">
                <label><i class="fa-solid fa-code"></i> Message (HTML):</label>
                <textarea name="html_msg" rows="10"><?php echo htmlspecialchars($message); ?></textarea>
            </div>
            <div class="form-group" style="flex: 1;">
                <label><i class="fa-solid fa-list"></i> Email List:</label>
                <textarea name="emails" rows="10" placeholder="user@example.com"><?php echo $email_list; ?></textarea>
            </div>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-paperclip"></i> Attachment (Optional):</label>
            <input type="file" name="file_attach">
        </div>

        <button type="submit" name="send_now" class="btn-send"><i class="fa-solid fa-bolt"></i> START SENDING</button>
    </form>

    <?php
    if (isset($_POST['send_now'])) {
        echo '<div class="log"><h3><i class="fa-solid fa-terminal"></i> Log Console:</h3>';
        
        $emails = explode("\n", str_replace("\r", "", $email_list));
        $emails = array_filter(array_map('trim', $emails));
        $total  = count($emails);
        
        // Handle Attachment
        $file_tmp  = $_FILES['file_attach']['tmp_name'];
        $file_name = $_FILES['file_attach']['name'];
        $has_attach = is_uploaded_file($file_tmp);

        $boundary = md5(time());

        // Prepare Headers
        $headers   = [];
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "From: {$sender_name} <{$sender_email}>";
        $headers[] = "Reply-To: {$sender_email}";
        $headers[] = "Content-Type: multipart/mixed; boundary=\"{$boundary}\"";
        $headers[] = "X-Mailer: PHP/" . phpversion();
        $headerString = implode("\r\n", $headers);

        $count = 1;
        foreach ($emails as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "[!] Invalid Email: $email <br>";
                continue;
            }

            // Build Multipart Message
            $body = "--{$boundary}\r\n";
            $body .= "Content-Type: text/html; charset=\"UTF-8\"\r\n";
            $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
            $body .= $message . "\r\n\r\n";

            if ($has_attach) {
                $content = file_get_contents($file_tmp);
                $encoded_content = chunk_split(base64_encode($content));
                
                $body .= "--{$boundary}\r\n";
                $body .= "Content-Type: application/octet-stream; name=\"{$file_name}\"\r\n";
                $body .= "Content-Description: {$file_name}\r\n";
                $body .= "Content-Disposition: attachment; filename=\"{$file_name}\"\r\n";
                $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
                $body .= $encoded_content . "\r\n\r\n";
            }
            $body .= "--{$boundary}--";

            if (mail($email, $subject, $body, $headerString)) {
                echo "[$count/$total] <i class='fa-solid fa-check-circle'></i> <span style='color:#3fb950'>SENT</span> -> $email<br>";
            } else {
                echo "[$count/$total] <i class='fa-solid fa-times-circle' style='color:var(--red)'></i> <span style='color:var(--red)'>FAILED</span> -> $email<br>";
            }

            // Simple Throttling (2s delay every 10 emails)
            if ($count % 10 == 0) {
                flush();
                sleep(2);
            }

            flush();
            $count++;
        }
        echo "<br><strong>Task Completed!</strong></div>";
    }
    ?>
</div>

<div style="text-align:center; margin-top:20px; color:#30363d; font-size:11px; letter-spacing:1px;">
    6ickzone // php mailer 
</div>

</body>
</html>
