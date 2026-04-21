<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$my_id = $_SESSION['user_id'];
$active_partner_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;


if ($active_partner_id) {

    $conn->query("UPDATE messages SET is_read = 1 WHERE sender_id = '$active_partner_id' AND receiver_id = '$my_id'");
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message']) && $active_partner_id) {
    $msg = $conn->real_escape_string($_POST['message']);
    if (!empty($msg)) {
        $conn->query("INSERT INTO messages (sender_id, receiver_id, message_text) VALUES ('$my_id', '$active_partner_id', '$msg')");
        header("Location: chat.php?user_id=$active_partner_id");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - UniFinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
       
           
      
        :root { --primary-blue: #4A84F1; --bg-light: #F4F7F6; --text-dark: #333; --text-grey: #888; --border-light: #e6e6e6; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; font-family: 'Inter', sans-serif; height: 100vh; background-color: #fff; }
        .chat-container { display: flex; height: 100vh; width: 100%; overflow: hidden; }
        .sidebar { width: 340px; background: #fff; border-right: 1px solid var(--border-light); display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; }
        .search-wrapper { background: #F0F2F5; border-radius: 20px; padding: 10px 15px; display: flex; align-items: center; }
        .search-wrapper input { border: none; background: transparent; outline: none; width: 100%; margin-left: 10px; font-size: 14px; color: var(--text-dark); }
        .chat-list { flex: 1; overflow-y: auto; }
        .chat-item { display: flex; align-items: center; padding: 15px 20px; cursor: pointer; text-decoration: none; transition: 0.2s; border-bottom: 1px solid #f9f9f9; position: relative; }
        .chat-item.active { background-color: var(--primary-blue); }
        .chat-item .name { font-weight: 600; font-size: 15px; color: var(--text-dark); margin-bottom: 5px; }
        .chat-item.active .name { color: white; }
        .chat-item .preview { font-size: 13px; color: var(--text-grey); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px; }
        .chat-item.active .preview { color: rgba(255,255,255,0.8); }
        .chat-item .time { font-size: 11px; color: var(--text-grey); position: absolute; top: 18px; right: 20px; }
        .chat-item.active .time { color: rgba(255,255,255,0.8); }
        .avatar { width: 48px; height: 48px; border-radius: 50%; margin-right: 15px; object-fit: cover; border: 1px solid var(--border-light); }
        .chat-window { flex: 1; display: flex; flex-direction: column; background: var(--bg-light); }
        .chat-header { padding: 15px 30px; background: white; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: space-between; }
        .chat-header-info h3 { margin: 0; font-size: 17px; color: var(--text-dark); font-weight: 600; }
        .chat-header-info p { margin: 2px 0 0; font-size: 13px; color: var(--primary-blue); }
        .header-actions i { font-size: 20px; color: var(--text-grey); margin-left: 25px; cursor: pointer; }
        .messages-container { flex: 1; padding: 30px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; }
        .message-row { display: flex; align-items: flex-start; max-width: 75%; }
        .message-row.sent { align-self: flex-end; flex-direction: row-reverse; }
        .msg-avatar { width: 32px; height: 32px; border-radius: 50%; margin: 0 10px; }
        .bubble { padding: 12px 18px; border-radius: 18px; font-size: 14px; line-height: 1.5; position: relative; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .message-row.sent .bubble { background-color: var(--primary-blue); color: white; border-top-right-radius: 2px; }
        .message-row.received .bubble { background-color: white; color: var(--text-dark); border-top-left-radius: 2px; border: 1px solid #f1f1f1; }
        .msg-time { font-size: 11px; margin-top: 5px; opacity: 0.7; display: block; }
        .message-row.sent .msg-time { text-align: right; color: rgba(255,255,255,0.8); }
        .message-row.received .msg-time { text-align: left; color: var(--text-grey); }
        .input-area { padding: 15px 30px; background: white; border-top: 1px solid var(--border-light); }
        .input-form { display: flex; align-items: center; background: white; }
        .input-wrapper { flex: 1; background: #F0F2F5; padding: 10px 20px; border-radius: 30px; display: flex; align-items: center; }
        .input-wrapper input { flex: 1; border: none; background: transparent; padding: 5px; outline: none; font-size: 15px; }
        .attach-btn { color: var(--text-grey); cursor: pointer; font-size: 20px; margin-right: 15px; }
        .send-btn { background: var(--primary-blue); color: white; width: 45px; height: 45px; border-radius: 50%; border: none; margin-left: 15px; cursor: pointer; display: flex; justify-content: center; align-items: center; font-size: 18px; transition: 0.3s; }
        .send-btn:hover { background-color: #3572e4; }
        .empty-state { flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; color: #aaa; background: var(--bg-light); }
        .empty-state i { font-size: 80px; margin-bottom: 20px; color: #d0d7e5; }
        @media (max-width: 768px) { .sidebar { width: 100%; display: flex; } .chat-window { display: none; width: 100%; } .chat-container.active-mobile .sidebar { display: none; } .chat-container.active-mobile .chat-window { display: flex; } .mobile-back { display: block !important; } }
        
        /* UNREAD BADGE IN SIDEBAR */
        .unread-badge {
            background: #ef4444; color: white; font-size: 10px; font-weight: bold;
            padding: 2px 6px; border-radius: 10px; margin-left: 5px;
        }
    </style>
</head>
<body>

<div class="chat-container <?php echo $active_partner_id ? 'active-mobile' : ''; ?>">
    
    <div class="sidebar">
        <div class="sidebar-header">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                 <h2 style="margin:0; font-size: 24px; color: #333;">Chats</h2>
                 <a href="index.php" style="color:var(--text-grey); font-size:20px;"><i class="fa-solid fa-house"></i></a>
            </div>
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search chats...">
            </div>
        </div>

        <div class="chat-list">
            <?php
            // চ্যাট লিস্ট কুয়েরি
            $sql = "SELECT DISTINCT CASE WHEN sender_id = '$my_id' THEN receiver_id ELSE sender_id END AS partner_id
                    FROM messages WHERE sender_id = '$my_id' OR receiver_id = '$my_id'";
            $partners_res = $conn->query($sql);
            
            $partners = [];
            if ($partners_res->num_rows > 0) {
                while ($row = $partners_res->fetch_assoc()) {
                    $pid = $row['partner_id'];
                    $user = $conn->query("SELECT full_name FROM users WHERE id = '$pid'")->fetch_assoc();
                    $msg = $conn->query("SELECT * FROM messages WHERE (sender_id='$my_id' AND receiver_id='$pid') OR (sender_id='$pid' AND receiver_id='$my_id') ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
                    
                    // --- নির্দিষ্ট ইউজারের আনরিড মেসেজ গণনা ---
                    $unread_sql = "SELECT COUNT(*) as c FROM messages WHERE sender_id='$pid' AND receiver_id='$my_id' AND is_read=0";
                    $unread_res = $conn->query($unread_sql)->fetch_assoc();
                    $unread_count = $unread_res['c'];

                    $partners[] = [
                        'id' => $pid,
                        'name' => $user['full_name'],
                        'msg' => $msg['message_text'],
                        'time' => $msg['created_at'],
                        'unread' => $unread_count
                    ];
                }
                usort($partners, function($a, $b) { return strtotime($b['time']) - strtotime($a['time']); });
            }

            foreach($partners as $p):
                $isActive = ($p['id'] == $active_partner_id) ? 'active' : '';
                // যদি আনরিড থাকে তবে 'unread' ক্লাস যোগ হবে
                $unreadClass = ($p['unread'] > 0) ? 'unread' : '';
                $time = date('h:i A', strtotime($p['time']));
                $avatarUrl = "https://ui-avatars.com/api/?name=".urlencode($p['name'])."&background=random&color=fff";
            ?>
            <a href="chat.php?user_id=<?php echo $p['id']; ?>" class="chat-item <?php echo $isActive . ' ' . $unreadClass; ?>">
                <img src="<?php echo $avatarUrl; ?>" class="avatar" alt="">
                <div style="flex:1; overflow:hidden;">
                    <div class="name">
                        <?php echo htmlspecialchars($p['name']); ?>
                        <?php if($p['unread'] > 0): ?>
                            <span class="unread-badge"><?php echo $p['unread']; ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="preview"><?php echo htmlspecialchars($p['msg']); ?></div>
                </div>
                <div class="time"><?php echo $time; ?></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($active_partner_id): 
        $active_user = $conn->query("SELECT full_name FROM users WHERE id = '$active_partner_id'")->fetch_assoc();
        $userAvatar = "https://ui-avatars.com/api/?name=".urlencode($active_user['full_name'])."&background=random&color=fff";
    ?>
    <div class="chat-window">
        <div class="chat-header">
            <div class="chat-header-user">
                <a href="chat.php" style="margin-right:15px; color:var(--text-dark); display:none;" class="mobile-back" onclick="document.querySelector('.chat-container').classList.remove('active-mobile')">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>

                <img src="<?php echo $userAvatar; ?>" class="avatar" style="width:40px; height:40px;">
                <div class="chat-header-info">
                    <h3><?php echo htmlspecialchars($active_user['full_name']); ?></h3>
                    <p>Active now</p>
                </div>
            </div>
            <div class="header-actions">
                <i class="fa-solid fa-phone"></i>
                <i class="fa-solid fa-video"></i>
                <i class="fa-solid fa-circle-info"></i>
            </div>
        </div>

        <div class="messages-container" id="msgArea">
            <?php
            $msgs = $conn->query("SELECT * FROM messages WHERE (sender_id='$my_id' AND receiver_id='$active_partner_id') OR (sender_id='$active_partner_id' AND receiver_id='$my_id') ORDER BY created_at ASC");
            
            while($row = $msgs->fetch_assoc()):
                $type = ($row['sender_id'] == $my_id) ? 'sent' : 'received';
                $msgAvatar = "https://ui-avatars.com/api/?name=".urlencode($type=='sent' ? 'Me' : $active_user['full_name'])."&background=random&color=fff";
            ?>
            <div class="message-row <?php echo $type; ?>">
                <img src="<?php echo $msgAvatar; ?>" class="msg-avatar">
                <div class="bubble">
                    <?php echo htmlspecialchars($row['message_text']); ?>
                    <span class="msg-time">
                        <?php echo date('h:i A', strtotime($row['created_at'])); ?>
                    </span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="input-area">
            <form action="" method="POST" class="input-form">
                <i class="fa-solid fa-paperclip attach-btn"></i>
                <div class="input-wrapper">
                    <input type="text" name="message" placeholder="Type a message..." required autocomplete="off">
                </div>
                <button type="submit" class="send-btn">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
    <?php else: ?>
    <div class="chat-window empty-state">
        <i class="fa-regular fa-comments"></i>
        <h2>Select a conversation</h2>
        <p>Choose a user from the list to start chatting</p>
    </div>
    <?php endif; ?>

</div>

<script>
    var msgArea = document.getElementById("msgArea");
    if(msgArea) msgArea.scrollTop = msgArea.scrollHeight;
</script>

</body>
</html>