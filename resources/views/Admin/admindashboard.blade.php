



<x-app-layout>

    <x-slot name="header">
   
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
          
        </h2>
        
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                <x-jet-welcome />
                
            </div>
          
        </div>
    </div>
    @section('content')
    
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Admin</title>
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
          @media (max-width: 576px) {
            .card {
              width: 195px;
              font-size: 14px;
            }
            .var {
              font-size: 12px;
            }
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
           @if (Route::has('login'))

                            @auth

                                  @if (auth()->user()->hasrole('Admin'))

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="{{ route('home1') }}"

                                        target="_blank"

                                      >

                                        <img

                                          src="images/rnp.png"

                                          class="card-img-top cardimages mx-auto"

                                          alt="..."

                                        />

                                        <div class="card-body">

                                          <p

                                            id="pwd"

                                            class="card-text var"

                                            style="

                                              text-align: center;

                                              margin-top: -10px;

                                              font-family: 'Segoe UI';

                                            "

                                          >

                                            Manage Roles & Permissions

                                          </p>

                                        </div>

                                      </div>

                                    </div> 

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="/pacusers"

                                      >

                                        <img

                                          src="images/pacdr.png"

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

                                            Manage PAC Users

                                          </p>

                                        </div>

                                      </div>

                                    </div>
                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="/serviceproviderusers"

                                      >

                                        <img

                                          src="images/serviceprovider.png"

                                          class="card-img-top  mx-auto"
                                          style="margin-top: 20px;
                                          height: 80px;
                                          width: 200px;"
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

                                            Manage Service Providers

                                          </p>

                                        </div>

                                      </div>

                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                      <div
                                          class="card mx-auto"
                                          data-clickable="true"
                                          data-href="/exception-log"
                                      >
                                          <div class="text-center" style="margin-top:20px;">
                                              <i class="fa fa-exclamation-triangle"
                                                style="font-size:70px; color:#dc3545;"></i>
                                          </div>

                                          <div class="card-body">
                                              <p
                                                  class="card-text"
                                                  style="
                                                      text-align: center;
                                                      margin-top: 10px;
                                                      font-family: 'Segoe UI';
                                                  "
                                              >
                                                  Exceptions Logs Data
                                              </p>
                                          </div>
                                      </div>
                                  </div>
                                     @if(auth()->user()->email === 'ahmaddpmis@gmail.com')
                                    <div class="col-sm-12 col-md-3">
                                      <div
                                        class="card mx-auto"
                                        data-clickable="true"
                                        data-href="{{ route('admin.delete-users.page') }}"
                                        style="border: 2px solid #dc3545;"
                                      >
                                        <img
                                          src="images/delete.png"
                                          class="card-img-top cardimages mx-auto"
                                          alt="..."
                                          onerror="this.src='https://cdn-icons-png.flaticon.com/512/6861/6861362.png'"
                                        />
                                        <div class="card-body">
                                          <p
                                            class="card-text"
                                            style="
                                              text-align: center;
                                              margin-top: -10px;
                                              font-family: 'Segoe UI';
                                              color: #dc3545;
                                              font-weight: bold;
                                            "
                                          >
                                            Delete Users
                                          </p>
                                        </div>
                                      </div>
                                    </div>
                                    @endif
                                  @if(auth()->user()->email === 'ahmaddpmis@gmail.com')
                                    <div class="col-sm-12 col-md-3">
                                      <div
                                        class="card mx-auto"
                                        data-clickable="true"
                                        data-href="{{ route('db-query-viewer.index') }}"
                                        style="border: 2px solid #f7f4f4;"
                                      >
                                        <img
                                          src="images/database.png"
                                          class="card-img-top cardimages mx-auto"
                                          alt="DB Query Viewer"
                                          onerror="this.src='https://cdn-icons-png.flaticon.com/512/2933/2933245.png'"
                                        />
                                        <div class="card-body">
                                          <p
                                            class="card-text"
                                            style="
                                              text-align: center;
                                              margin-top: -10px;
                                              font-family: 'Segoe UI';
                                              color: #493134;
                                              font-weight: bold;
                                            "
                                          >
                                            DB Query Viewer
                                          </p>
                                        </div>
                                      </div>
                                    </div>
                                @endif
                                  @else

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="{{ route('home1') }}"

                                        target="_blank"

                                      >

                                        <img

                                          src="images/rnp.png"

                                          class="card-img-top cardimages mx-auto"

                                          alt="..."

                                        />

                                        <div class="card-body">

                                          <p

                                            id="pwd"

                                            class="card-text var"

                                            style="

                                              text-align: center;

                                              margin-top: -10px;

                                              font-family: 'Segoe UI';

                                            "

                                          >

                                            Manage Roles & Permissions

                                          </p>

                                        </div>

                                      </div>

                                    </div> 

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="/pacusers"

                                      >

                                        <img

                                          src="images/pacdr.png"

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

                                            Manage PAC Users

                                          </p>

                                        </div>

                                      </div>

                                    </div>

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="{{ route('user-registration.pindex') }}" 

                                      >

                                        <img

                                          src="images/worker.png"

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

                                            View all Disable Users

                                          </p>

                                        </div>

                                      </div>

                                    </div>

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="{{ route('appointment.aindex') }}" 

                                      >

                                        <img

                                          src="images/ab.png"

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

                                            View all Appointments

                                          </p>

                                        </div>

                                      </div>

                                    </div>

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                      data-href="{{ route('assessmentreport.arindex') }}" 

                                      >

                                        <img

                                          src="images/ar.png"

                                          class="card-img-top cardimages mx-auto"

                                          alt="..."

                                        />

                                        <div class="card-body">

                                          <p

                                            id="ngo"

                                            class="card-text var"

                                            style="

                                              text-align: center;

                                              margin-top: -10px;

                                              font-family: 'Segoe UI';

                                            "

                                          >

                                            View all Assessment Reports

                                          </p>

                                        </div>

                                      </div>

                                    </div>

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="{{ route('assessmentreport.arindex') }}" 

                                      >

                                        <img

                                          src="images/vc.png"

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

                                            View all Certificates

                                          </p>

                                        </div>

                                      </div>

                                    </div>

                                    <div class="col-sm-12 col-md-3">

                                      <div

                                        class="card mx-auto"

                                        data-clickable="true"

                                        data-href="https://img.freepik.com/free-vector/neon-style-coming-soon-glowing-background-design_1017-25516.jpg?size=626&ext=jpg"

                                      >

                                        <img

                                          src="images/edit.png"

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

                                            Edit Form

                                          </p>

                                        </div>

                                      </div>

                                    </div>
                                  @endif

                              @else

                              <div class="col-sm-12 col-md-3">

                                <div

                                  class="card mx-auto"

                                  data-clickable="true"

                                  data-href="{{ route('home1') }}"

                                  target="_blank"

                                >

                                  <img

                                    src="images/rnp.png"

                                    class="card-img-top cardimages mx-auto"

                                    alt="..."

                                  />

                                  <div class="card-body">

                                    <p

                                      id="pwd"

                                      class="card-text var"

                                      style="

                                        text-align: center;

                                        margin-top: -10px;

                                        font-family: 'Segoe UI';

                                      "

                                    >

                                      Manage Roles & Permissions

                                    </p>

                                  </div>

                                </div>

                              </div> 

                              <div class="col-sm-12 col-md-3">

                                <div

                                  class="card mx-auto"

                                  data-clickable="true"

                                  data-href="/pacusers"

                                >

                                  <img

                                    src="images/pacdr.png"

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

                                      Manage PAC Users

                                    </p>

                                  </div>

                                </div>

                              </div>

                              <div class="col-sm-12 col-md-3">

                                <div

                                  class="card mx-auto"

                                  data-clickable="true"

                                  data-href="{{ route('user-registration.pindex') }}" 

                                >

                                  <img

                                    src="images/worker.png"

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

                                      View all Disable Users

                                    </p>

                                  </div>

                                </div>

                              </div>

                              <div class="col-sm-12 col-md-3">

                                <div

                                  class="card mx-auto"

                                  data-clickable="true"

                                  data-href="{{ route('appointment.aindex') }}" 

                                >

                                  <img

                                    src="images/ab.png"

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

                                      View all Appointments

                                    </p>

                                  </div>

                                </div>

                              </div>

                              <div class="col-sm-12 col-md-3">

                                <div

                                  class="card mx-auto"

                                  data-clickable="true"

                                data-href="{{ route('assessmentreport.arindex') }}" 

                                >

                                  <img

                                    src="images/ar.png"

                                    class="card-img-top cardimages mx-auto"

                                    alt="..."

                                  />

                                  <div class="card-body">

                                    <p

                                      id="ngo"

                                      class="card-text var"

                                      style="

                                        text-align: center;

                                        margin-top: -10px;

                                        font-family: 'Segoe UI';

                                      "

                                    >

                                      View all Assessment Reports

                                    </p>

                                  </div>

                                </div>

                              </div>

                              <div class="col-sm-12 col-md-3">

                                <div

                                  class="card mx-auto"

                                  data-clickable="true"

                                  data-href="{{ route('assessmentreport.arindex') }}" 

                                >

                                  <img

                                    src="images/vc.png"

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

                                      View all Certificates

                                    </p>

                                  </div>

                                </div>

                              </div>

                              <div class="col-sm-12 col-md-3">

                                <div

                                  class="card mx-auto"

                                  data-clickable="true"

                                  data-href="https://img.freepik.com/free-vector/neon-style-coming-soon-glowing-background-design_1017-25516.jpg?size=626&ext=jpg"

                                >

                                  <img

                                    src="images/edit.png"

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

                                      Edit Form

                                    </p>

                                  </div>

                                </div>

                              </div>

                            @endauth

            @endif
          </div>
          <div class="box" style="background-color: white">
            <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
            <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
            <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
          </div>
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
      </script>




@endsection
</x-app-layout>

