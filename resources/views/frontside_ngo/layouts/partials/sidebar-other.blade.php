<style>
    .sidbarContainer{
        
        width: 17%;
        height: 122%;
        overflow: auto;
        margin-top:20%;
        background-color:#0e3e66;
    }
    .sidbarContainer a{
        display:flex;
        justify-content:center;
        padding: 5px;
        text-decoration: none;
        color:white;
        
    }
    .custom-font-size{
        font-size:10px;
    }
    .sidbarContainer > a:hover {
        background-color: #fff;
        color:#0e3e66
    }
    @media (min-width: 768px) {
        .animate {
            animation-duration: 0.3s !important;
            -webkit-animation-duration: 0.3s !important;
            animation-fill-mode: both !important;
            -webkit-animation-fill-mode: both;
        }
    }
    @keyframes slideIn {
        0% {
            transform: translateY(1rem);
            opacity: 0;
        }

        100% {
            transform: translateY(3rem);
            opacity: 1;
        }

        0% {
            transform: translateY(1rem);
            opacity: 0;
        }
    }

    @-webkit-keyframes slideIn {
        0% {
            -webkit-transform: transform;
            -webkit-opacity: 0;
        }

        100% {
            -webkit-transform: translateY(0);
            -webkit-opacity: 1;
        }

        0% {
            -webkit-transform: translateY(1rem);
            -webkit-opacity: 0;
        }
    }

    .slideIn {
        -webkit-animation-name: slideIn;
        animation-name: slideIn;
    }
    ul.animate > li:hover  {
        /* color:#0e3e66; */
    }
    ul.animate > li > a{

        color:black;
        /* background-color:#0e3e66 */
    }
    ul.animate > li > a:hover{

        color:#0e3e66;
        /* background-color:#0e3e66 */
    }
    /* .text-font-size{
      font-size:14px;
    } */
    .dropdown-menu{
        padding:0 !important;
        min-width:9rem !important;
    }
    @media screen and (max-width: 700px) {
        .sidbarContainer {
            width: 100%;
            height: auto;
            /* position: relative; */
            margin-top:0% !important;
        }
        .sidbarContainer a {float: left;}
        div.content {margin-left: 0;}
    }
    @media (min-width: 768px) and (max-width:1024px){
        .sidbarContainer {
            height:143% !important;
        }
    }
    @media screen and (max-width: 400px) {
        .sidbarContainer a {
            text-align: center;
            float: none;
        }
    }
    #navbar-logo-calendar{
        width: 80px !important;
        height: 80px!important;
        display: flex !important;
        justify-content: center !important;
        border-radius: 20px;
        top:5%;
    }
    .margin-top{
        margin-top:34%;
    }
  
</style>
<div class="sidbarContainer m-0 p-0 position-absolute">
    <div>
        <span class="navbar-brand">
            <img class="rounded float-left mx-auto mr-4" src="{{asset('frontside/dist/img/favicon.jpeg')}}" id="navbar-logo-calendar">
        </span>
    </div>
    <a class="active text-font-size text-uppercase mt-3 p-3 d-flex text-justify justify-content-center dropdown dropright" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Dab
        <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
    </a>
    <ul class="dropdown-menu animate slideIn ml-5">
        <li><a class="p-2" href="https://stackoverflow.com/questions/56607716/open-drop-down-menu-onclick-in-sidebar">District</a></li>
        <li><a class="p-2" href="">Calendar</a></li>
    </ul>
    <a class="active text-font-size text-uppercase p-3 d-flex text-justify justify-content-center" href="">doctor</a>
    <a class="active text-font-size text-uppercase p-3 d-flex text-justify justify-content-center" href="">labour</a>
    <a class="active text-font-size text-uppercase p-3 d-flex text-justify justify-content-center" href="">tevta</a>       
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(".dropdown").on('show.bs.dropdown', function(){
         
        $('.fa-chevron-right').removeClass()
        $('.').addClass('fa-chevron-down');
    })
</script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
