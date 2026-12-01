<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>SW&BM</title>
  <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />
  <link rel='stylesheet' href='//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css'><link rel="stylesheet" href="./style.css">
<style>
   .card {
        margin-top: 20px;
        margin-bottom: 20px;
        border-radius: 10px;
        box-shadow: 3px 3px 6px;
        background-color: #FFFFFF;
      }
      .cardimages {
        margin-top: 20px;
        height: 80px;
        width: 80px;
      }
	.modal.left .modal-dialog,
	.modal.right .modal-dialog {
		position: fixed;
		margin: auto;
		width: 320px;
		height: 100%;
		-webkit-transform: translate3d(0%, 0, 0);
		    -ms-transform: translate3d(0%, 0, 0);
		     -o-transform: translate3d(0%, 0, 0);
		        transform: translate3d(0%, 0, 0);
	}

	.modal.left .modal-content,
	.modal.right .modal-content {
		height: 100%;
		overflow-y: auto;
	}

	.modal.left .modal-body,
	.modal.right .modal-body {
		padding: 0px 0px 80px;
	}

/*Left*/
	.modal.left.fade .modal-dialog{
		left: -320px;
		-webkit-transition: opacity 0.3s linear, left 0.3s ease-out;
		   -moz-transition: opacity 0.3s linear, left 0.3s ease-out;
		     -o-transition: opacity 0.3s linear, left 0.3s ease-out;
		        transition: opacity 0.3s linear, left 0.3s ease-out;
	}

	.modal.left.fade.in .modal-dialog{
		left: 0;
	}

/*Right*/
	.modal.right.fade .modal-dialog {
		right: -320px;
		-webkit-transition: opacity 0.3s linear, right 0.3s ease-out;
		   -moz-transition: opacity 0.3s linear, right 0.3s ease-out;
		     -o-transition: opacity 0.3s linear, right 0.3s ease-out;
		        transition: opacity 0.3s linear, right 0.3s ease-out;
	}

	.modal.right.fade.in .modal-dialog {
		right: 0;
	}

/* ----- MODAL STYLE ----- */
	.modal-content {
		border-radius: 0;
		border: none;
        font-size: 10px;
	}

	.modal-header {
		border-bottom-color: #EEEEEE;
		background-color: #FAFAFA;
        padding: 0px;
	}

/* ----- v CAN BE DELETED v ----- */
body {
	background-color:  #6286c2;
}

.demo {
	/* padding-top: 60px; */
	padding-bottom: 80px;
}

.btn-demo {
	margin: 15px;
	padding: 1px 100px;
	border-radius: 10px;
	font-size: 16px;
	background-color: #FFFFFF;
}

.btn-demo:focus {
	outline: 0;
}

.demo-footer {
	/* position: fixed; */
	bottom: 0;
	width: 100%;
	padding: 15px;
	 background-color: #fff;
	text-align: center;
}

.demo-footer > a {
	text-decoration: none;
	font-weight: bold;
	font-size: 16px;
	color: #fff;

}
</style>
</head>
<body>
<nav class="navbar" style="background-color: #0e3e65">
      <span
        style="color: white; font-size: 3vw; text-align: center;margin-left: 15%;"
        class="navbar-brand h4 mx-auto text-center"
        >Social Welfare & Bait-ul-Mal (SW&BM) Dashboard</span
      >
      <img src="images/okk.jpg" class="rounded" alt="image" style="width:100%" >
    </nav>

<div class="container demo">


	<div class="text-center">


          <div

            data-clickable="true"

            class="btn btn-demo" data-toggle="modal" data-target="#myModal"
          >
            <img
              src="images/2.png"
              class="card-img-top cardimages mx-auto logo3"
              alt="..."
            />
            <div class="card-body">
              <p
                id="mch"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: 10px;
                  font-family: 'Segoe UI';
                "
              >
                PWD Services
              </p>
            </div>
          </div>
          <div

            data-clickable="true"

            class="btn btn-demo" data-toggle="modal" data-target="#myModal3"
          >
            <img
              src="images/loc.png"
              class="card-img-top cardimages mx-auto logo3"
              alt="..."
            />
            <div class="card-body">
              <p
                id="mch"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: 10px;
                  font-family: 'Segoe UI';
                "
              >
                Institutes
              </p>
            </div>
          </div>



        <div

            data-clickable="true"

            class="btn btn-demo">


        <a href="https://ngo-reg.punjab.gov.pk/Dashboard_SWD_PCC.aspx">
            <img
              src="images/4.png"
              class="card-img-top cardimages mx-auto logo3"
              alt="..."
            />
            <div class="card-body">
              <p
                id="mch"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: 10px;
                  font-family: 'Segoe UI';
                "
              >
                NGO's
              </p>
</a>
            </div>
          </div>

	</div>

	<!-- Modal -->
	<div class="modal left fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">

				<div class="modal-header" style= "background-color:#F6A901">
					<button type="button" style="margin-right: 10px;margin-top: 5px" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 style="color:white; font-weight: bold; font-size: 2vw; text-align: center;" class="modal-title" id="myModalLabel">PWD Services</h4>
				</div>

				<div class="modal-body">



      <div class="list-group">
        <a href="/register" class="list-group-item list-group-item-action active">
        Online Registration
        </a>
        <a href="/verification" class="list-group-item list-group-item-action active">Certificate Verification</a>
        <a href="/director/maindashboard" class="list-group-item list-group-item-action active">PWD Dashboard</a>
        <a style="pointer-events: none; cursor: default;background-color:#F6A901; color:white;" href="#" class="list-group-item list-group-item-action">Concession</a>
        <ul>
<a href="#" class="list-group-item list-group-item-action active"><li>District Rehabilitation and Training Committees (DRTCs)</li></a>
<a href="https://dpmis.punjab.gov.pk/enabled/" class="list-group-item list-group-item-action active"><li>#Enabled</li></a>
</ul>
      </div>

				</div>

			</div><!-- modal-content -->
		</div><!-- modal-dialog -->
	</div><!-- modal -->

	<!-- Modal -->
    <div class="modal right fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel3">
		<div class="modal-dialog" role="document">
			<div class="modal-content">

				<div class="modal-header" style= "background-color:#F6A901">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 style="color:white; font-weight: bold; font-size: 2vw; text-align: center;" class="modal-title" id="myModalLabel2">Institutes</h4>
				</div>

				<div class="modal-body" style="padding: 0px-0px-0px-0px;">
                <div class="list-group">
                <a href="https://sh.punjab.gov.pk/" class="list-group-item list-group-item-action active">
         <i>Shelter Home</i> (36)
        </a>
        <a href="https://ch.punjab.gov.pk/" class="list-group-item list-group-item-action active"> Children Home (12)</a>
        <a href="https://dpmis.punjab.gov.pk/sanatzar" class="list-group-item list-group-item-action active">Sanatzar (39)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Socio-economic Rehabilation Center <i>SERC</i> (21)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Saheed Benazir Centers (12)</a>

        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Old Age Home (7)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Dar-Ul-Fallha (6)</a>

        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Qasar-e-Behbood (5)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Nasheman (3)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Kashana (3)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Chaman (1)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Salai Markaz (1)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Training Institute (1)</a>


        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Gehwara (1)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Half Way Home (1)</a>
        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Drug Rehabilation Center<i>DRC</i> (1)</a>



        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Beggers Home (1)</a>

        <a style="pointer-events: none; cursor: default;" href="#" class="list-group-item list-group-item-action">Voilence Against women center <i>VAWC</i> (1)</a>

      </div>
				</div>

			</div><!-- modal-content -->
		</div><!-- modal-dialog -->
	</div><!-- modal -->

	<div class="modal right fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
		<div class="modal-dialog" role="document">
			<div class="modal-content">

				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="myModalLabel2">NGO's</h4>
				</div>

				<div class="modal-body">

				</div>

			</div><!-- modal-content -->
		</div><!-- modal-dialog -->
	</div><!-- modal -->


</div><!-- container -->

<footer class="demo-footer">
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
</footer>
<!-- partial -->
  <script src='//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
<script src='//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js'></script>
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
