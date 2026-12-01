

 <x-app-layout>

    <x-slot name="header" >
    @section('content')
      <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>PSPA</title>
        <link
          rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"/>
        <script
          src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
        <script
          src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
        <script
          src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
          integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
          crossorigin="anonymous"
          src="//ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js"></script>
           <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
       
        <style>
          .card {
            margin-top: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 3px 3px 6px;
          }
          .cardimages {
            margin-top: 20px;
            height: 80px;
            width: 80px;
          }
          .colstyle {
            text-align: center;
            padding: 10px;
          }
          .footerlogo {
            text-align: center;
            height: 30px;
            width: 30px;
            margin: 20px;
          }
          .vl {
            border-left: 4px solid white;
            height: 50px;
            position: absolute;
            left: 50%;
            top: 20px;
          }
          .card[data-clickable="true"] {
            cursor: pointer;
          }
          @media (max-width: 576px) {
            .card {
              width: 195px;
              font-size: 14px;
            }
          }
          .nav {
              margin-top: -20px;
                    display: block;
                    text-align: center;
                    font-family: 'Segoe UI';
                }
                
                .nav li {
                    display: inline-block;
                    list-style: none;
                }
                
                .nav .button-dropdown {
                    position: relative;
                }
                
                .nav li a {
                    display: block;
                    color: #333;
                    background-color: #fff;
                    padding: 10px 20px;
                    text-decoration: none;
                }
                
                .nav li a span {
                    display: inline-block;
                    margin-left: 5px;
                    font-size: 10px;
                    color: #999;
                }
                
                .nav li .dropdown-menu {
                    display: none;
                    position: absolute;
                    left: 0;
                    padding: 0;
                    margin: 0;
                    text-align: left;
                }
                
                .nav li .dropdown-menu.active {
                    display: block;
                }
                
                .nav li .dropdown-menu a {
                    width: 200px;
                }
                .box {
                    direction: rtl;
                    display: flex;
                    justify-content: center;
            }
          
        </style>
      </head>
      <body>
        <div class="container-fluid">
          <div class="row" style="background-color: #6286c2">
            <div class="col-sm-12 col-md-3">
                <div
                  class="card mx-auto"
                  data-clickable="true"
                  data-href="{{route('PSPAlist')}}"
                >
                  <img
                    src="images/mr.png"
                    class="card-img-top cardimages mx-auto"
                    alt="..."
                  />
                  <div class="card-body">
                    <p
                      id="pwd"
                      class="card-text"
                      style="
                        text-align: center;
                        margin-top: -10px;
                        font-family: 'Segoe UI';
                      "
                    >
                    PWDs Online Data(After April-2022)
                    </p>
                  </div>
                </div>
              </div>
          </div>
          <div class="box" style="background-color: white">
            <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
            <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
            <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
          </div>
        </div>
      </body>
      <script>
        $(document).ready(() => {
          $(document.body).on("click", ".card[data-clickable=true]", (e) => {
            var href = $(e.currentTarget).data("href");
            window.location = href;
          });
        });
        jQuery(document).ready(function (e) {
        function t(t) {
            e(t).bind("click", function (t) {
                t.preventDefault();
                e(this).parent().fadeOut()
            })
        }
        e(".dropdown-toggle").click(function () {
            var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
            e(".button-dropdown .dropdown-menu").hide();
            e(".button-dropdown .dropdown-toggle").removeClass("active");
            if (t) {
                e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(".button-dropdown").children(".dropdown-toggle").addClass("active")
            }
        });
        e(document).bind("click", function (t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
        });
        e(document).bind("click", function (t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle").removeClass("active");
        })
    });
      </script>
      
  @endsection
  </x-app-layout>
  