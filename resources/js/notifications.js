export function setupRealtimeNotifications() {
    const meta = document.querySelector('meta[name="user-id"]');

    console.log('user-id meta:', meta?.content);

    if (!meta?.content) {
        console.warn('No valid user id');
        return;
    }

    const userId = meta.content;

    if (!window.Echo) {
        console.error('Echo not initialized');
        return;
    }

    console.log('Subscribing to user channel', userId);

        window.Echo
    .private(`user.${userId}`)
    .listen('.notification-created', (e) => {
        console.log('Notification received', e);

        const list = document.querySelector('#notifications-list');

        if (list) {
            list.insertAdjacentHTML('afterbegin', e.notification_card);
        } else {
            console.log('Notifications page not open, skipping DOM insert');
        }
    });


}
