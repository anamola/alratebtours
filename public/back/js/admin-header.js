(function ($) {
    'use strict';

    var pollUrl = window.adminHeaderPollUrl;
    if (!pollUrl) {
        return;
    }

    var pollInterval = 45000;
    var lastUnread = parseInt($('[data-header-unread]').attr('data-header-unread') || '0', 10);

    function escapeHtml(text) {
        return $('<div>').text(text || '').html();
    }

    function renderMessages(messages) {
        var $list = $('#headerMessagesList');
        if (!$list.length) {
            return;
        }

        if (!messages.length) {
            $list.html('<div class="header-msg-empty">لا توجد رسائل بعد</div>');
            return;
        }

        var html = messages.map(function (msg) {
            var unreadClass = msg.is_read ? '' : ' unread';
            var avatarClass = msg.is_read ? 'avatar-online' : 'avatar-busy';
            return (
                '<a class="header-msg-item' + unreadClass + '" href="' + escapeHtml(msg.url) + '">' +
                '<div class="media">' +
                '<div class="media-left">' +
                '<span class="avatar avatar-sm ' + avatarClass + ' rounded-circle">' +
                '<img src="' + escapeHtml(window.adminHeaderLogo || '') + '" alt="">' +
                '</span></div>' +
                '<div class="media-body">' +
                '<h6 class="media-heading">' + escapeHtml(msg.name) + '</h6>' +
                '<p class="notification-text font-small-3 text-muted">' + escapeHtml(msg.preview) + '</p>' +
                '<small><time class="media-meta text-muted">' + escapeHtml(msg.time) + '</time></small>' +
                '</div></div></a>'
            );
        }).join('');

        $list.html(html);
    }

    function renderNotifications(notifications) {
        var $list = $('#headerNotificationsList');
        if (!$list.length) {
            return;
        }

        if (!notifications.length) {
            $list.html('<div class="header-notif-empty">لا توجد إشعارات جديدة</div>');
            return;
        }

        var html = notifications.map(function (item) {
            return (
                '<a class="header-notif-item" href="' + escapeHtml(item.url) + '">' +
                '<div class="media">' +
                '<div class="media-left align-self-center">' +
                '<span class="avatar-icon bg-notif"><i class="ft-bell"></i></span>' +
                '</div>' +
                '<div class="media-body">' +
                '<h6 class="media-heading">' + escapeHtml(item.title) + '</h6>' +
                '<p class="notification-text font-small-3 text-muted">' + escapeHtml(item.body) + '</p>' +
                '<small><time class="media-meta text-muted">' + escapeHtml(item.time) + '</time></small>' +
                '</div></div></a>'
            );
        }).join('');

        $list.html(html);
    }

    function updateBadges(unread) {
        var $mailBadge = $('#headerMailBadge');
        var $notifBadge = $('#headerNotifBadge');
        var $mailTag = $('#headerMailTag');
        var $notifTag = $('#headerNotifTag');

        if (unread > 0) {
            $mailBadge.text(unread).show();
            $notifBadge.text(unread).show();
            $mailTag.text(unread + ' جديد').show();
            $notifTag.text(unread + ' جديد').show();
        } else {
            $mailBadge.hide();
            $notifBadge.hide();
            $mailTag.hide();
            $notifTag.hide();
        }

        if (unread > lastUnread) {
            $('#headerMailToggle, #headerNotifToggle').addClass('header-pulse');
            setTimeout(function () {
                $('#headerMailToggle, #headerNotifToggle').removeClass('header-pulse');
            }, 3000);
        }

        lastUnread = unread;
        $('[data-header-unread]').attr('data-header-unread', unread);
    }

    function poll() {
        $.getJSON(pollUrl)
            .done(function (data) {
                updateBadges(data.unread_messages || 0);
                renderMessages(data.messages || []);
                renderNotifications(data.notifications || []);
            })
            .fail(function () {
                // silent fail
            });
    }

    $(document).ready(function () {
        setInterval(poll, pollInterval);
    });
})(jQuery);
