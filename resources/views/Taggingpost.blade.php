<!DOCTYPE html>
<html>
<head>
   <title>SW&BM</title>
  <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: Arial;
  font-size: 17px;
}

#myVideo {
  position: fixed;
  right: 0;
  bottom: 0;
  min-width: 100%; 
  min-height: 100%;
}

.content {
  position: fixed;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  color: #f1f1f1;
  width: 100%;
  padding: 20px;
}

#myBtn {
  width: 200px;
  font-size: 18px;
  padding: 10px;
  border: none;
  background: #000;
  color: #fff;
  cursor: pointer;
}

#myBtn:hover {
  background: #ddd;
  color: black;
}
</style>
</head>
<body >
<video style="width:100%;max-height: 700px;" autoplay loop controls><source src="taggingpostcss/1.mp4" type="video/mp4">Your browser does not support the video tag.</video>




  <h1>DPMIS: TAGGING OF ALL OFFICES OF SOCIAL WELFARE DEPARTMENT</h1>
  <p>Both APP and video tutorial are available. This APP must be used at each field and administrative office to get a particular location. This APP will record the geo-coordinates of a particular office.</p>
  
  <button id="myBtn" > <a style="color:white" href="/apk">Download APK</a></button>
  <button id="myBtn" > <a style="color:white" href="/video">Download VIdeo</a></button>



<script>
var video = document.getElementById("myVideo");
var btn = document.getElementById("myBtn");

function myFunction() {
  if (video.paused) {
    video.play();
    btn.innerHTML = "Pause";
  } else {
    video.pause();
    btn.innerHTML = "Play";
  }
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
