<div class="message" id="message-{{ $msg->id }}" style="border-bottom: 1px solid #eee; padding: 15px; background: white;">
    <div style="display: flex; justify-content: space-between;">
        <strong>
            <a href="/user/{{ $msg->name }}" style="color: #1da1f2; text-decoration: none;">@\{{ $msg->name }}</a> <!--ники делаем ссылками-->
        </strong>
        <small style="color: #657786;">{{ $msg->created_at->format('H:i d.m.Y') }}</small>
    </div>
    <p style="margin: 10px 0; font-size: 1.1em;">{{ $msg->message }}</p>
    <button onclick="window.deletePost({{ $msg->id }})" 
            style="background: none; border: none; color: #e0245e; cursor: pointer; font-size: 0.9em; padding: 0;">
        Удалить
    </button>
</div>