<?php
// Lấy thông tin người dùng từ session nếu có
$is_logged_in = isset($_SESSION['id']);
$user_fullname = $is_logged_in ? ($_SESSION['username'] ?? '') : '';
$user_email = $is_logged_in ? ($_SESSION['email'] ?? '') : '';
?>
<style>
    :root {
        --chat-primary: #6366f1;
        --chat-bg: #ffffff;
        --chat-text: #1e293b;
        --chat-slate: #f1f5f9;
    }

    /* Floating Bubbles Container */
    .floating-btns {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        z-index: 9999;
    }

    .f-bubble {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
    }

    .f-bubble:hover { transform: scale(1.1); }

    .bubble-chat { background: var(--chat-primary); }
    .bubble-support { background: #ef4444; }

    /* Windows */
    .floating-window {
        position: fixed;
        bottom: 6rem;
        right: 2rem;
        width: 380px;
        background: var(--chat-bg);
        border-radius: 1.25rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        display: none;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.05);
        z-index: 10000;
    }

    .floating-window.active {
        display: flex;
        animation: slideIn 0.3s ease-out;
    }

    #chat-window { height: 500px; }
    #support-window { height: auto; }

    @keyframes slideIn {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Header */
    .chat-header {
        background: var(--chat-primary);
        color: white;
        padding: 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .header-support { background: #ef4444; }

    .chat-header h6 { margin: 0; font-weight: 700; font-size: 1rem; }

    /* Messages Area */
    #chat-messages {
        height: 380px;
        padding: 1.25rem;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .msg {
        max-width: 80%;
        padding: 0.75rem 1rem;
        border-radius: 1rem;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .msg-bot {
        align-self: flex-start;
        background: white;
        color: var(--chat-text);
        border-bottom-left-radius: 0.25rem;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }

    .msg-user {
        align-self: flex-end;
        background: var(--chat-primary);
        color: white;
        border-bottom-right-radius: 0.25rem;
    }

    /* Footer / Input */
    .chat-footer {
        padding: 1rem;
        background: white;
        border-top: 1px solid var(--chat-slate);
    }

    .chat-input-group {
        display: flex;
        gap: 0.5rem;
        background: var(--chat-slate);
        padding: 0.5rem;
        border-radius: 0.75rem;
    }

    .chat-input-group input {
        flex: 1;
        border: none;
        background: transparent;
        outline: none;
        padding: 0.25rem;
        font-size: 0.9rem;
    }

    .btn-send {
        background: var(--chat-primary);
        color: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    /* Support Form Section */
    .support-content { 
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .form-control-sm {
        display: block;
        width: 100%;
        font-size: 0.85rem;
        border-radius: 0.75rem;
        padding: 0.75rem;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        transition: all 0.2s;
        outline: none;
        color: #1e293b;
    }
    .form-control-sm:focus { 
        background: white; 
        border-color: #ef4444; 
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1); 
    }
</style>

<!-- Floating Bubbles -->
<div class="floating-btns">
    <div class="f-bubble bubble-support" id="support-bubble" title="Yêu cầu hỗ trợ">
        <i data-lucide="headphones"></i>
    </div>
    <div class="f-bubble bubble-chat" id="chat-bubble" title="Chat với Bot">
        <i data-lucide="bot"></i>
    </div>
</div>

<!-- Chat Window -->
<div id="chat-window" class="floating-window">
    <div class="chat-header">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 10px; height: 10px; background: #22c55e; border-radius: 50%; border: 2px solid white;"></div>
            <h6>Trợ lý ảo Bake n Take</h6>
        </div>
        <button class="close-btn" data-target="chat-window" style="background:none; border:none; color:white; cursor:pointer;">
            <i data-lucide="x" style="width: 20px;"></i>
        </button>
    </div>

    <div id="chat-messages">
        <div class="msg msg-bot">
            Xin chào! Tôi là trợ lý ảo. Bạn cần tôi giải đáp thông tin gì về thực đơn không?
        </div>
    </div>

    <div class="chat-footer">
        <div class="chat-input-group">
            <input type="text" id="chat-input" placeholder="Nhập câu hỏi...">
            <button class="btn-send" id="send-chat">
                <i data-lucide="send" style="width: 16px;"></i>
            </button>
        </div>
    </div>
</div>

<!-- Support Window -->
<div id="support-window" class="floating-window">
    <div class="chat-header header-support">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <i data-lucide="life-buoy" style="width: 20px;"></i>
            <h6>Yêu cầu hỗ trợ nhân viên</h6>
        </div>
        <button class="close-btn" data-target="support-window" style="background:none; border:none; color:white; cursor:pointer;">
            <i data-lucide="x" style="width: 20px;"></i>
        </button>
    </div>

    <div class="support-content">
        <?php if($is_logged_in): ?>
            <p class="text-muted mb-3" style="font-size: 0.8rem;">Vui lòng nhập vấn đề bạn gặp phải, nhân viên sẽ phản hồi sớm nhất.</p>
            <input type="text" id="support-subject" class="form-control form-control-sm mb-3" placeholder="Chủ đề: Giao hàng, Hoàn tiền...">
            <textarea id="support-msg" class="form-control form-control-sm mb-3" rows="4" placeholder="Nhập nội dung chi tiết..."></textarea>
            <button id="send-ticket-btn" class="btn btn-danger btn-block" style="font-weight: 700; border-radius: 0.75rem; padding: 0.75rem;">Gửi yêu cầu hỗ trợ</button>
        <?php else: ?>
            <div class="text-center py-4">
                <i data-lucide="lock" style="width: 48px; height: 48px; color: #cbd5e1; margin-bottom: 1rem;"></i>
                <p class="text-muted small mb-3">Vui lòng đăng nhập để gửi yêu cầu hỗ trợ trực tiếp tới nhân viên.</p>
                <a href="login.php" class="btn btn-outline-danger btn-sm px-4" style="font-weight: 700; border-radius: 0.5rem;">Đăng nhập ngay</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    $(document).ready(function() {
        // Toggle Windows
        $('#chat-bubble').click(function() {
            $('#support-window').removeClass('active');
            $('#chat-window').toggleClass('active');
            if($('#chat-window').hasClass('active')) {
                $('#chat-input').focus();
                scrollChat();
            }
        });

        $('#support-bubble').click(function() {
            $('#chat-window').removeClass('active');
            $('#support-window').toggleClass('active');
        });

        $('.close-btn').click(function() {
            const target = $(this).data('target');
            $(`#${target}`).removeClass('active');
        });

        function scrollChat() {
            const el = $('#chat-messages')[0];
            if(el) el.scrollTop = el.scrollHeight;
        }

        function appendMessage(sender, text) {
            const side = sender === 'bot' ? 'bot' : 'user';
            const html = `<div class="msg msg-${side}">${text}</div>`;
            $('#chat-messages').append(html);
            scrollChat();
        }

        // Chat Logic
        $('#send-chat').click(function() {
            const val = $('#chat-input').val().trim();
            if(!val) return;
            appendMessage('user', val);
            $('#chat-input').val('');
            $.post('action_support.php', { action: 'chat', text: val }, function(res) {
                appendMessage('bot', res);
            });
        });

        $('#chat-input').keypress(function(e) { if(e.which == 13) $('#send-chat').click(); });

        // Ticket Logic
        $('#send-ticket-btn').click(function() {
            const subject = $('#support-subject').val().trim();
            const msg = $('#support-msg').val().trim();

            if(!subject || !msg) {
                alert('Vui lòng điền đầy đủ thông tin.');
                return;
            }

            $(this).prop('disabled', true).text('Đang gửi yêu cầu...');

            $.post('action_support.php', { 
                action: 'send_ticket', 
                subject: subject, 
                message: msg 
            }, function(res) {
                try {
                    const data = JSON.parse(res);
                    if(data.success) {
                        alert('Yêu cầu hỗ trợ đã được gửi! Hệ thống sẽ kiểm tra và phản hồi cho bạn sớm nhất.');
                        $('#support-subject').val('');
                        $('#support-msg').val('');
                        $('#support-window').removeClass('active');
                    } else { alert('Lỗi: ' + data.error); }
                } catch(e) { alert('Hệ thống đang bận, vui lòng thử lại sau.'); }
                $('#send-ticket-btn').prop('disabled', false).text('Gửi yêu cầu hỗ trợ');
            });
        });
    });
</script>
