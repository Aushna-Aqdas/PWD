<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CMS| PMA</title>
    <meta name="viewport" content="width=device-width">

    <style>
        @import 'https://fonts.googleapis.com/icon?family=Material+Icons|Roboto';

        body {
            /* background: #fff; */
            /* font-family: 'Roboto Light'; */
        }

        /* body,
        html {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        } */

        * {
            outline: none;
        }

        .recorder_wrapper {
            width: 100%;
            display: -webkit-flex;
            display: -moz-flex;
            display: -ms-flex;
            display: -o-flex;
            /* display: flex; */
            align-items: center;
            justify-content: center;
            width: 100%;
            /* height: 100%; */
        }

        .recorder {
            display: inline-block;
            text-align: center;
            /* width: 500px; */
            max-width: 100%;
        }

        .record_btn {
            /* width: 40px;
            height: 40px; */
            font-family: 'Material Icons';
            font-size: 45px;
            color: #fff;
            background: none;

            /* border: 2px solid #54656f; */
            border-radius: 50%;
            cursor: pointer;
            transition: 0.15s linear;
        }

        .record_btn:hover {
            transition: 0.15s linear;
            transform: scale(1.05);
        }

        .record_btn:active {
            background: #f5f5f5;
        }

        .record_btn:after {
            content: '\E029';
        }

        .record_btn[disabled] {
            border: 2px solid #ccc;
        }

        .record_btn[disabled]:after {
            content: '\E02B';
            color: #ccc;
        }

        .record_btn[disabled]:hover {
            transition: 0.15s linear;
            transform: none;
        }

        .record_btn[disabled]:active {
            background: none;
        }

        .recording {
            animation: recording 2s infinite ease-in-out;
            position: relative;
        }

        .recording:before {
            content: '';
            display: inline-block;
            position: absolute;


            width: 0px;
            height: 0px;
            margin: 0px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.05);
            animation: recording_before 2s infinite ease-in-out;
        }

        @keyframes recording {
            from {
                transform: scale(1.1);
            }

            50% {
                transform: none;
            }

            to {
                transform: scale(1.1);
            }
        }

        @keyframes recording_before {
            80% {
                width: 200px;
                height: 200px;
                margin: -100px;
                opacity: 0;
            }

            to {
                opacity: 0;
            }
        }

        .record_canvas {
            width: 60px;
            height: 100px;
            display: inline-block;
        }

        .txt_btn {
            color: #fff;
            text-decoration: none;
            transition: 0.15s linear;
            animation: text_btn 0.3s ease-in-out;
        }
    </style>

</head>

<body>
<!-- partial:index.partial.html -->
<div class="recorder_wrapper">
    <div class="recorder">
        <div class="record_btn" id="button"></div>
        <p id="msg_box" style="color: #fff;"></p>
        <p id="timer_display" style="color: #fff;"></p> <!-- Add this line for the timer -->
    </div>
</div>
<input type="hidden" name="complaint_audio" id="saved-value">

<!-- partial -->
<script>
    var timer = null; // Add this variable to keep track of the timer
    var timerDisplay = document.getElementById('timer_display'); // Get the timer display element

    var msg_box = document.getElementById('msg_box'),
        button = document.getElementById('button'),
        canvas = document.getElementById('canvas'),
        lang = {
            'mic_error': 'Error accessing the microphone', //Ошибка доступа к микрофону
            // 'press_to_start': 'Press to start recording', //Нажмите для начала записи
            'recording': 'Recording', //Запись
            'play': 'Play', //Воспроизвести
            'stop': 'Stop', //Остановить
            'delete': 'Delete', // Add 'Delete' to the lang variable
            // 'download': 'Download', //Скачать
            'use_https': 'This application in not working over insecure connection. Try to use HTTPS'
        },
        time;

    // msg_box.innerHTML = lang.press_to_start;

    if (navigator.mediaDevices === undefined) {
        navigator.mediaDevices = {};
    }

    if (navigator.mediaDevices.getUserMedia === undefined) {
        navigator.mediaDevices.getUserMedia = function(constrains) {
            var getUserMedia = navigator.webkitGetUserMedia || navigator.mozGetUserMedia
            if (!getUserMedia) {
                return Promise.reject(new Error('getUserMedia is not implemented in this browser'));
            }

            return new Promise(function(resolve, reject) {
                getUserMedia.call(navigator, constrains, resolve, reject);
            });
        }
    }

    if (navigator.mediaDevices.getUserMedia) {
        var btn_status = 'inactive',
            mediaRecorder,
            chunks = [],
            audio = new Audio(),
            mediaStream,
            audioSrc,
            type = {
                'type': 'audio/ogg,codecs=opus'
            },
            ctx,
            analys,
            blob;

        button.onclick = function() {
            console.log('button');
            if (btn_status == 'inactive') {
                console.log("button: ", btn_status);
                start();
            } else if (btn_status == 'recording') {
                console.log("after recording: ", btn_status);
                stop();
            }
        }

        function parseTime(sec) {
            var h = parseInt(sec / 3600);
            var m = parseInt(sec / 60);
            var sec = sec - (h * 3600 + m * 60);

            h = h == 0 ? '' : h + ':';
            sec = sec < 10 ? '0' + sec : sec;

            return h + m + ':' + sec;
        }

        function start() {
            navigator.mediaDevices.getUserMedia({
                'audio': true
            }).then(function(stream) {
                mediaRecorder = new MediaRecorder(stream);
                mediaRecorder.start();

                button.classList.add('recording');
                btn_status = 'recording';

                msg_box.innerHTML = lang.recording;

                if (navigator.vibrate) navigator.vibrate(150);

                time = Math.ceil(new Date().getTime() / 1000);

                timer = setInterval(function () {
        var now = Math.ceil(new Date().getTime() / 1000);
        var t = 60 - (now - time); // Calculate the remaining time
        if (t <= 0) {
            t = 0;
            stop();
        }
        timerDisplay.innerHTML = 'Time left: ' + t + ' seconds'; // Update the timer display
    }, 1000); // Update the timer every 1 second


                mediaRecorder.ondataavailable = function(event) {
                    chunks.push(event.data);
                }

                mediaRecorder.onstop = function() {
                    // stream.getTracks().forEach(function(track) {
                    //     track.stop()
                    // });

                    var blob = new Blob(chunks, {
                        'type': 'audio/ogg; codecs=opus'
                    });
                    var audioUrl = URL.createObjectURL(blob);
                    audio.src = audioUrl;
                    var savedValueInput = document.getElementById('saved-value');
                    savedValueInput.value = audioUrl;
                    console.log("audio blob: ", savedValueInput.value);

                    // Convert audio to Base64
                    var fileInput = document.getElementById('saved-value');
                    var audioUrl = fileInput.value;
                    // console.log("audioUrl: ", audioUrl);

                    if (audioUrl) {
                        fetch(audioUrl)
                            .then(response => response.blob())
                            .then(blob => {
                                var reader = new FileReader();
                                reader.onload = function() {
                                    var base64Audio = reader.result.split(',')[
                                        1]; // Extract the base64 data
                                    console.log('Base64 Audio:', base64Audio);
                                    fileInput.value = base64Audio;
                                    console.log("value of video: ", fileInput.value);
                                };
                                reader.readAsDataURL(blob);
                            });
                    }
                    chunks = [];
                }

            }).catch(function(error) {
                if (location.protocol != 'https:') {
                    msg_box.innerHTML = lang.mic_error + '<br>' + lang.use_https;
                } else {
                    msg_box.innerHTML = lang.mic_error;
                }
                button.disabled = true;
            });
        }

        function stop() {
            mediaRecorder.stop();
            button.classList.remove('recording');
            btn_status = 'inactive';

            if (navigator.vibrate) navigator.vibrate([200, 100, 200]);
            clearInterval(timer); // Stop the timer
            timerDisplay.innerHTML = ''; // Clear the timer display

            var now = Math.ceil(new Date().getTime() / 1000);

            var t = parseTime(now - time);

            msg_box.innerHTML = '<a href="#" onclick="play(); return false;" class="txt_btn">' + lang.play + ' (' + t +
                's)</a><br>' +
                '<a href="#" onclick="deleteRecording(); return false;" class="txt_btn">' + lang.delete +
                '</a>'; // Include the 'Delete' option

            // msg_box.innerHTML = '<a href="#" onclick="play(); return false;" class="txt_btn">' + lang.play + ' (' +
            //     t +
            's)</a><br>'
            //  +
            // '<a href="#" onclick="save(); return false;" class="txt_btn">' + lang.download + '</a>'
        }

        function clearRecording() {
            audio.pause();
            audio.currentTime = 0;
            audio.src = ''; // Clear the audio source
            var savedValueInput = document.getElementById('saved-value');
            savedValueInput.value = ''; // Clear the saved-value input
            msg_box.innerHTML = ''; // Clear the message box
        }

        function deleteRecording() {
            clearRecording();
        }

        function play() {
            audio.play();
            msg_box.innerHTML = '<a href="#" onclick="pause(); return false;" class="txt_btn">' + lang.stop +
                '</a><br>' +
                '<a href="#" onclick="deleteRecording(); return false;" class="txt_btn">' + lang.delete +
                '</a>'; // Include the 'Delete' option

            // +
            // '<a href="#" onclick="save(); return false;" class="txt_btn">' + lang.download + '</a>';
        }

        function pause() {
            audio.pause();
            audio.currentTime = 0;
            msg_box.innerHTML = '<a href="#" onclick="play(); return false;" class="txt_btn">' + lang.play +
                '</a><br>'
            // +
            // '<a href="#" onclick="save(); return false;" class="txt_btn">' + lang.download + '</a>'
        }

        function roundedRect(ctx, x, y, width, height, radius, fill) {
            ctx.beginPath();
            ctx.moveTo(x, y + radius);
            ctx.lineTo(x, y + height - radius);
            ctx.quadraticCurveTo(x, y + height, x + radius, y + height);
            ctx.lineTo(x + width - radius, y + height);
            ctx.quadraticCurveTo(x + width, y + height, x + width, y + height - radius);
            ctx.lineTo(x + width, y + radius);
            ctx.quadraticCurveTo(x + width, y, x + width - radius, y);
            ctx.lineTo(x + radius, y);
            ctx.quadraticCurveTo(x, y, x, y + radius);

            ctx.fillStyle = fill;
            ctx.fill();
        }

        function save() {
            var a = document.createElement('a');
            // console.log(a);
            a.download = 'record.ogg';
            a.href = audioSrc;
            // console.log("audioSrc", audioSrc);
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);

        }

    } else {
        if (location.protocol != 'https:') {
            msg_box.innerHTML = lang.mic_error + '<br>' + lang.use_https;
        } else {
            msg_box.innerHTML = lang.mic_error;
        }
        button.disabled = true;
    }
</script>

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>

</body>

</html>
