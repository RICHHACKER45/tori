
        function showNotification(message) {
            if (Notification.permission === 'granted') {
                const notification = new Notification('New Message', {
                    body: message,
                });
            }
        }

        async function fetchNotifications() {
            const response = await fetch('../php/notif.php');
            const notifications = await response.json();

            notifications.forEach(notification => {
                showNotification(notification.msg);
            });
        }

        // Request permission for notifications
        if (Notification.permission !== 'granted') {
            Notification.requestPermission();
        }

        // Fetch notifications periodically
        setInterval(fetchNotifications, 5000); // Fetch every 5 seconds
   
