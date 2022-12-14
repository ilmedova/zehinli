<!DOCTYPE html>
<head>
  <title>Pusher Test</title>
  <script src="/pusher.min.js"></script>
  <script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('zehinliQazwsx12', {
        wsHost: 'zehinli.com.tm',
        wsPort: 6001,
        wssPort: 6001,
        //forceTLS: true,
        //wsPath: '/app'
        disableStats: true,
        enabledTransports: ['ws', 'wss'], // <- added this param
        cluster: 'mt1'
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function(data) {
        console.log(data.message)
        document.getElementById('messages').innerHTML = document.getElementById('messages').innerHTML + '<br/>' + data.message;
    });
  </script>
</head>
<body>
  <p id="messages"></p>
</body>
