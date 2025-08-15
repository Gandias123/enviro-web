@extends('realtime_notif.app')

@section('meta')
    <meta property="og:site_name" content="Enviro">
    <meta property="og:title" content="Enviro">
    <meta property="og:description" content="Panduan Enviro Mobile">
    <meta property="og:image" itemprop="image" content="{{ asset('enviro/media/logos/logo-baru1.png') }}">
    <meta property="og:type" content="website">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1.0">
    <title>Test notif</title>
@endsection

@section('logo')
    <a class="logo ml-md-3" href="{{ url('') }}" title="Ragaspoty"> <img width="90" height="30"
            src="{{ asset('enviro/media/logos/logo-baru-landscape-putih.png') }}" alt="Logo Enviro" /> </a>
@endsection

@section('content')
    <section>
        <div class="row g-3">
            {{-- <div class="col-md-6">
                <button onclick="startFCM()" class="btn btn-danger btn-flat">Allow notification
                </button>
            </div>
            <div class="col-md-6"></div> --}}
            <form action="{{ route('send.web-notification') }}" method="POST">
                @csrf
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="form-group">
                    <label>Message Title</label>
                    <input type="text" class="form-control" name="title">
                </div>
                <div class="form-group">
                    <label>Message Body</label>
                    <textarea class="form-control" name="body"></textarea>
                </div><br>
                <button type="submit" class="btn btn-success btn-block">Send Notification</button>
            </form>
            {{-- <button id="unsubscribeButton" class="btn btn-success btn-block">Unsubscribe topic</button> --}}
        </div>
        <div class="row mt-3">
            <div class="message" style="min-height: 80px"></div>
            <div>Device Token: </div>
        </div>
    </section>

    <!-- toast -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header" style="background-color: #F15300; color: #F0F0F0">
                <strong class="me-auto" id="toast_title">Bootstrap</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toast_content">
                Hello, world! This is a toast message.
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- The core Firebase JS SDK is always required and must be listed first -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

    <script src="https://www.gstatic.com/firebasejs/9.14.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.14.0/firebase-messaging-compat.js"></script>

    <script>
        // For Firebase JS SDK v7.20.0 and later, measurementId is optional
        const firebaseConfig = {
            apiKey: "{{ env('FIREBASE_API_KEY') }}",
            authDomain: "{{ env('FIREBASE_AUTH_DOMAIN') }}",
            projectId: "{{ env('FIREBASE_PROJECT_ID') }}",
            storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET') }}",
            messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID') }}",
            appId: "{{ env('FIREBASE_APP_ID') }}",
            measurementId: "{{ env('FIREBASE_MEASUREMENT_ID') }}"
        };
        const app = firebase.initializeApp(firebaseConfig)
        const messaging = firebase.messaging()

        var path_worker = '';
        @if (env('APP_ENV') == 'local')
            path_worker = '/website-enviro/public/firebase-messaging-sw.js';
        @elseif (env('APP_ENV') == 'development')
            path_worker = '/firebase-messaging-sw.js';
        @elseif (env('APP_ENV') == 'production')
            path_worker = '/firebase-messaging-sw.js';
        @endif

        navigator.serviceWorker.register(path_worker)
            .then(function(registration) {

                // Request permission and get token.....
                messaging.getToken({
                    serviceWorkerRegistration: registration,
                    vapidKey: "{{ env('FIREBASE_VAPID_KEY') }}"
                }).then((currentToken) => {
                    console.log(currentToken);
                    document.querySelector('body').append(currentToken)
                    sendTokenToServer(currentToken)
                    updateToken(currentToken)

                }).catch((err) => {
                    console.log(err);
                    // if error
                    setTokenSentToServer(false)
                })
            });

        messaging.onMessage((payload) => {
            console.log('Message received ', payload);

            toast(payload.data);

            const messagesElement = document.querySelector('.message')
            const dataHeaderElement = document.createElement('h5')
            const dataElement = document.createElement('pre')
            dataElement.style = "overflow-x: hidden;"
            dataHeaderElement.textContent = "Message Received:"
            dataElement.textContent = JSON.stringify(payload, null, 2)
            messagesElement.appendChild(dataHeaderElement)
            messagesElement.appendChild(dataElement)
        })

        function sendTokenToServer(currentToken) {
            if (!isTokenSentToServer()) {
                console.log('Sending token to server ...');
                setTokenSentToServer(true)
            } else {
                console.log('Token already available in the server');
            }
        }

        function isTokenSentToServer() {
            return window.localStorage.getItem('sentToServer') === '1'
        }

        function setTokenSentToServer(sent) {
            window.localStorage.setItem('sentToServer', sent ? '1' : '0')
        }

        function toast(payload) {
            const toastLiveExample = document.getElementById('liveToast');
            const toast_title = document.getElementById('toast_title')
            const toast_content = document.getElementById('toast_content')

            toast_title.textContent = payload.title
            toast_content.textContent = payload.body

            var toast = new bootstrap.Toast(toastLiveExample)

            toast.show();
        }

        // const unsubscribeButton = document.getElementById('unsubscribeButton');
        // unsubscribeButton.addEventListener('click', function () {
        //     // Panggil fungsi unsubscribeFromTopic dengan token dan nama topik yang sesuai
        //     const token = window.localStorage.getItem('tokenWebFCM'); // Gantilah dengan token perangkat Anda
        //     const topic = 'order'; // Gantilah dengan nama topik yang ingin di-unsubscribe

        //     console.log(token);
        //     unsubscribeFromTopic(token, topic);
        // });

        function updateToken(token) {

            $.ajax({
                url: '{{ route('store.token') }}',
                type: 'POST',
                data: {
                    token: token
                },
                dataType: 'JSON',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert('Token stored.');
                },
                error: function(error) {
                    alert(error);
                },
            });
        }

        function subscribeToTopic(token, topic) {
            fetch('https://iid.googleapis.com/iid/v1/' + token + '/rel/topics/' + topic, {
                method: 'POST',
                headers: new Headers({
                    'Authorization': 'key=' + '{{ env('FCM_SERVER_KEY') }}'
                })
            }).then(response => {
                if (response.status < 200 || response.status >= 400) {
                    throw 'Error subscribing to topic: ' + response.status + ' - ' + response.text();
                }
                console.log('Subscribed to "' + topic + '"');
            }).catch(error => {
                console.error(error);
            })
        }

        function unsubscribeFromTopic(token, topic) {
            fetch('https://iid.googleapis.com/iid/v1/' + token + '/rel/topics/' + topic, {
                method: 'DELETE',
                headers: new Headers({
                    'Authorization': 'key=' + '{{ env('FCM_SERVER_KEY') }}'
                })
            }).then(response => {
                if (response.status < 200 || response.status >= 400) {
                    throw 'Error unsubscribing to topic: ' + response.status + ' - ' + response.text();
                }

                navigator.serviceWorker.getRegistrations().then(function(registrations) {
                    registrations.forEach(function(registration) {
                        registration.unregister();
                    });
                });

                localStorage.removeItem('tokenWebFCM');
                localStorage.removeItem('sentToServer');
                console.log('Unsubscribed to "' + topic + '"');
            }).catch(error => {
                console.error(error);
            })
        }
    </script>
@endsection
