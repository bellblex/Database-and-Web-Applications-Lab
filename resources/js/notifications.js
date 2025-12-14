export function setupRealtimeNotifications() {
    const meta = document.querySelector('meta[name="user-id"]');

    if (!meta?.content) {
        console.warn('No valid user id');
        return;
    }

    const userId = meta.content;

    if (!window.Echo) {
        console.error('Echo not initialized');
        return;
    }

    const subscribe = () => {
        console.log('Subscribing to user channel', userId);

        window.Echo
            .private(`user.${userId}`)
            .listen('.notification-created', (e) => {
                console.log('Notification received', e);

                const list = document.querySelector('#notifications-list');

                if (list) {
                    list.insertAdjacentHTML('afterbegin', e.notification_card);
                } else {
                    console.log('ℹNotifications page not open');
                }
            });
    };

    if (window.Echo.connector.pusher.connection.state === 'connected') {
        subscribe();
        return;
    }

    console.log('Waiting for Pusher connection...');
    window.Echo.connector.pusher.connection.bind('connected', subscribe);
}
