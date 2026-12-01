<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/video.js/6.7.1/video-js.min.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/videojs-record/2.0.6/css/videojs.record.min.css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <div style="margin-top:10px;" class="text-center">
        <i class="fa fa-solid fa-file" id="video_camera" style="font-size:36px; color:#54656f;"></i>
        <p style="margin-top: 36px;">Upload Disability Certicate</p>
    </div>

    <!-- partial:index.partial.html -->
    <div style="display:none;" id="newdiv">
        {{-- <video id="myVideo" class="video-js vjs-default-skin"></video><br> --}}
        <input type="file" name="complaint_video" id="complaint_video">
    </div>
    {{-- <input type="hidden" name="complaint_video" id="base64_data"> --}}
    <!-- partial -->
    <script src='https://cdnjs.cloudflare.com/ajax/libs/video.js/6.7.1/video.min.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/webrtc-adapter/6.1.1/adapter.min.js'></script>
    <script src='https://cdn.WebRTC-Experiment.com/RecordRTC.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/videojs-record/2.0.6/videojs.record.min.js'></script>

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>

    <script>
        var player = videojs('myVideo', {
            controls: true,
            width: 320,
            height: 240,
            plugins: {
                record: {
                    maxLength: 90,
                    debug: true,
                    audio: true,
                    video: true,
                }
            }
        }, function() {
            videojs.log('Using video.js', videojs.VERSION,
                'with videojs-record', videojs.getPluginVersion('record'),
                'and recordrtc', RecordRTC.version);
        });

        function blobToBase64(blob, callback) {
            var reader = new FileReader();
            reader.onload = function() {
                callback(reader.result);
            };
            reader.readAsDataURL(blob);
        }

        player.on('finishRecord', function() {
            blobToBase64(player.recordedData.video, function(base64Data) {
                document.getElementById('base64_data').value = base64Data;
                console.log('Blob converted to base64:', base64Data);
            });
        });
    </script>

    <script>
        const video_camera = document.getElementById('video_camera');
        const newdiv = document.getElementById('newdiv');
        let isVideoVisible = true;

        video_camera.addEventListener("click", function() {
            if (isVideoVisible) {
                newdiv.style.display = "block"; // Show the video
            } else {
                newdiv.style.display = "none"; // Hide the video
            }
            isVideoVisible = !isVideoVisible;
        });
    </script>

</body>

</html>
