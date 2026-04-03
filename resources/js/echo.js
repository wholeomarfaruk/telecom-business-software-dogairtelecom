import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import axios from 'axios';
window.Pusher = Pusher;

const deviceToken = '2|jw1jZDp77d6OcDaZG7LwB9rKEfW0FiCyLBDYHLwBb20726e3';
window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST ?? '127.0.0.1',
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
    forceTLS: false,
    enabledTransports: ['ws'],
     authorizer: (channel, options) => {
        console.log('Authorizing channel:', channel.name);
        return {
            authorize: (socketId, callback) => {
                console.log('Authorizing with socket ID:', socketId);
                axios.post('/api/broadcasting/auth', {
                    socket_id: socketId,
                    channel_name: channel.name,
                }, {
                    headers: {
                        Authorization: `Bearer ${deviceToken}`,
                    }
                })
                .then(response => callback(false, response.data))
                .catch(error => callback(true, error));
            }
        };
    },
});