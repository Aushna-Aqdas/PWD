<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <title>SW&BM</title>
  <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
      integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
      crossorigin="anonymous"
    />
    <script
      src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
      integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
      integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
      integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
      crossorigin="anonymous"
    ></script>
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
    </style>
  </head>
  <body>
    <nav class="navbar" style="background-color: #0e3e65">
      <span
        style="color: white; font-size: 3vw; text-align: center"
        class="navbar-brand h4 mx-auto"
        >Disabled Persons Management Information System (DPMIS)</span
      >
    </nav>
    <div class="container-fluid" style="background-color: #6286c2">
      <div class="row" style="background-color: #6286c2">
        <div class="col-6 col-sm-6 col-md-3">
          <div
            class="card"
            data-clickable="true"
            
            @if (Route::has('login'))
                
            @auth

             {{-- <!-- <li class="nav-item mx-0 mx-lg-1"> <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a></li> --> --}}
              
                  
                {{-- <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"> --}}
             @if(auth()->user()->hasrole('Admin'))
             data-href="{{ '/admindashboard' }}"
                  
                 @elseif(auth()->user()->hasrole('serviceprovider'))
                 data-href="{{ '/serviceprovider/dashboard' }}"

                 @elseif(auth()->user()->hasrole('minister'))
                 data-href="{{ '/minister/dashboard' }}"

                 @elseif(auth()->user()->hasrole('DD'))
                 data-href="{{ '/dddashboard' }}"
                
                 @elseif(auth()->user()->hasrole('Medical Board'))
                 data-href="{{ '/MBdashboard' }}"
                
                 
                 @elseif(auth()->user()->hasrole('AMIS'))
                 data-href="{{ '/amisdashboard' }}"
                 
                 
                 @elseif(auth()->user()->hasrole('Assessment Board'))
                 data-href="{{ '/abdashboard' }}"
                
                 
                 @elseif(auth()->user()->hasrole('MS DHQ'))
                 data-href="{{ '/abdashboard' }}"
                 
                 
                 @elseif(auth()->user()->hasrole('Vocational Trainer'))
                 data-href="{{ '/abdashboard' }}"
                 
                 
                 @elseif(auth()->user()->hasrole('tevta'))
                 data-href="{{ '/abdashboard' }}"
                 
                 
                 @elseif(auth()->user()->hasrole('DO Welfare'))
                 data-href="{{ '/abdashboard' }}"
                 
                 
                 @elseif(auth()->user()->hasrole('DO Welfare'))
                 data-href="{{ '/abdashboard' }}"
                 
                 
                 @elseif(auth()->user()->hasrole('vendor'))
                 data-href="{{ '/filesentrydashboard' }}"
                
                 
                 @elseif(auth()->user()->hasrole('Directorpcrdp'))
                 data-href="{{ '/directordashboard' }}"
                
                 
                 @else(auth()->user()->hasrole('user'))
                 data-href="{{ '/dashboard' }}"
               
                
                 @endif
            
                 @else
                 data-href="{{ '/login' }}"
        @endauth
    
    
@endif

          >
            <img
              src="images/2.png"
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
                PWD
              </p>
            </div>
          </div>
        </div>
        <div class="col-6 col-sm-6 col-md-3">
          <div
            class="card"
            data-clickable="true"
            data-href="http://mch.punjab.gov.pk/"
          >
            <img
              src="images/1.png"
              class="card-img-top cardimages mx-auto logo3"
              alt="..."
            />
            <div class="card-body">
              <p
                id="mch"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                MCH
              </p>
            </div>
          </div>
        </div>
        <div class="col-6 col-sm-6 col-md-3">
          <div
            class="card"
            data-clickable="true"
            data-href="http://dua.punjab.gov.pk/"
          >
            <img
              src="images/3.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="dua"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                DUA
              </p>
            </div>
          </div>
        </div>
        <div class="col-6 col-sm-6 col-md-3">
          <div
            class="card"
            data-clickable="true"
            data-href="https://img.freepik.com/free-vector/neon-style-coming-soon-glowing-background-design_1017-25516.jpg?size=626&ext=jpg"
          >
            <img
              src="images/4.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                NG0's
              </p>
            </div>
          </div>
        </div>
        <div class="col-6 col-sm-6 col-md-3">
          <div
            class="card"
            data-clickable="true"
            data-href="https://img.freepik.com/free-vector/neon-style-coming-soon-glowing-background-design_1017-25516.jpg?size=626&ext=jpg"
          >
            <img
              src="images/worker.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                Job Portal
              </p>
            </div>
          </div>
        </div>
        <div class="col-6 col-sm-6 col-md-3">
          <div
            class="card"
            data-clickable="true"
            data-href="https://img.freepik.com/free-vector/neon-style-coming-soon-glowing-background-design_1017-25516.jpg?size=626&ext=jpg"
          >
            <img
              src="images/services.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                Services
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="row" style="background-color: white">
        <div class="col-sm-0 col-md-4" style="text-align: center"></div>
        <div class="col-sm-12 col-md-4" style="text-align: center">
          <img style="width: 40px" src="images/PITBLOGO.png" />
          <small><b>A project of Government of the Punjab</b></small>
          <img style="width: 50px" src="images/swd.png" />
        </div>
        <div class="col-sm-0 col-md-4" style="text-align: center"></div>
      </div>
    
      <div class="row" style="text-align: center;background-color: white">
        <div class="col-sm-0 col-md-4" style="text-align: center"></div>
        <div class="col-sm-12 col-md-4" style="text-align: center">
        <a href="/privacy_policy">Privacy Policy</a></div>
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
    $("#pwd")
      .data("textToggle", "Person with Disabilities")
      .hover(
        function (e) {
          var that = $(this);

          // get the text from data attribute
          var textToSet = that.data("textToggle");

          // save the current text so it can be reverted
          that.data("textToggle", that.text());

          // set the new text
          that.text(textToSet);
        },
        function (e) {
          var that = $(this);

          // get the text from data attribute
          var textToSet = that.data("textToggle");

          // save the current text so it can be reverted
          that.data("textToggle", that.text());

          // set the new text
          that.text(textToSet);
        }
      );
    $("#mch")
      .data("textToggle", "Model Children Home")
      .hover(
        function (e) {
          var that = $(this);

          // get the text from data attribute
          var textToSet = that.data("textToggle");

          // save the current text so it can be reverted
          that.data("textToggle", that.text());

          // set the new text
          that.text(textToSet);
        },
        function (e) {
          var that = $(this);

          // get the text from data attribute
          var textToSet = that.data("textToggle");

          // save the current text so it can be reverted
          that.data("textToggle", that.text());

          // set the new text
          that.text(textToSet);
        }
      );
    $("#dua")
      .data("textToggle", "Dar-ul-Aman")
      .hover(
        function (e) {
          var that = $(this);

          // get the text from data attribute
          var textToSet = that.data("textToggle");

          // save the current text so it can be reverted
          that.data("textToggle", that.text());

          // set the new text
          that.text(textToSet);
        },
        function (e) {
          var that = $(this);

          // get the text from data attribute
          var textToSet = that.data("textToggle");

          // save the current text so it can be reverted
          that.data("textToggle", that.text());

          // set the new text
          that.text(textToSet);
        }
      );
    $("#ngo")
      .data("textToggle", "Non-Governmental Organizations")
      .hover(
        function (e) {
          var that = $(this);

          // get the text from data attribute
          var textToSet = that.data("textToggle");

          // save the current text so it can be reverted
          that.data("textToggle", that.text());

          // set the new text
          that.text(textToSet);
        },
        function (e) {
          var that = $(this);

          // get the text from data attribute
          var textToSet = that.data("textToggle");

          // save the current text so it can be reverted
          that.data("textToggle", that.text());

          // set the new text
          that.text(textToSet);
        }
      );
  </script>
</html>