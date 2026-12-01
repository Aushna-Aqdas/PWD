<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

<style>

    .margin-top{

            margin-top:2.75% !important;
    }
    ul.dropdown-menu.user-dropdown {
        border-top-right-radius: 0;
        border-top-left-radius: 0;
        padding: 1px 0 0 0;
        border-top-width: 0;
        width: 250px;
        position: absolute;
        right: 0;
        left: auto;
    }
    ul.dropdown-menu.user-dropdown li.user-header {
        background: #009a71;
        color: white;
        text-align: center;
        padding: 20px;
    }
    ul.dropdown-menu.user-dropdown li.user-header img {
        border-radius: 50%;
        max-width: 100px;
        max-height: 100px;
        min-height: 100px;
    }
    ul.dropdown-menu.user-dropdown li.user-body {
        padding: 10px 0px;
    }
    ul.dropdown-menu.user-dropdown li.user-body a {
        padding: 10px 5px;
    }
    ul.dropdown-menu.user-dropdown li.user-body a:hover {
        background: #009a71;
        color: white;
        text-decoration: none;
    }
    .user-account-btn{
        margin-left: 10px;
        border: 1px solid #009a71;
        border-radius: 25px;
        padding: 10px 30px;
        color: #009a71 !important;
        transition: 0.3s;
    }
    .user-account-btn:hover{
        color: white !important;
        background-color: #009a71 !important;
    }
    img#nav-image {
        width: 20px;
        margin-right: 10px;
        border-radius: 20px;
        min-height: 20px;
        min-width: 20px;
    }
    ul.dropdown-menu.currency-switch-dropdown {
        max-height: 240px;
        overflow: auto;
    }
    .currency-switch-dropdown {
        max-height: 350px;
        overflow-y: auto;
        left: -137px !important;
        width: 232px !important;
        padding: 0 !important;
        background: #f0f8ff;
    }
    .navbar-static-height{
        height:83px !important;
    }
    #navbar-logo{
        width:100% !important;
        height:80px!important;
        display:flex !important;
        justify-content:center !important;
        border-radius:20px;
    }
   
    .navbar-margin-top{

           margin-top:25px;
    }
    .btn-radius{
        border-radius:0 !important;
        width:120px;
    }
    .navbar-toggle{
        margin-top:37px !important;
    }
    .navbar-toggler {
        background-color: black !important;
    }
    .icon-bar{
        color:white !important;
    }
    .border-radius{
        border-radius:10px;
    }

    select { 
        text-align-last:center; 
    }
    .btn-custom{
        background-color:#2d929f !important;
        border-radius:0;
        color:white;
        border:#2d929f !important
    }
    @media screen and (max-width: 767px) {
        .sidbarContainer a {
            text-align: center;
            float: none;
        }
        .margin-top{

            margin-top:2% !important;
        }
        .margin-bottom{
            margin-bottom:2% !important;
        }

    }
</style>


<!-- <div class="container-fluid mt-4 mb-4" id="sub_header">
    <form action="{{route('director.maindashboard')}}" enctype="multipart/form-data">
        <div class="d-md-flex justify-content-center">
        
            <div class="col-md-3 col-sm-3 col-lg-2">
                <label for="aprovince" class="required">Enter Province</label>
                <select class="form-control" id="aprovince" name="aprovince">
                    <option value="">Select Province First</option>
                    @foreach (App\Models\Province::all() as $key => $value)
                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3 col-sm-3 col-lg-2">
                <label for="adistrict" class="required">Select District:</label>
                <select class="form-control" id="adistrict" name="adistrict">
                </select>
            </div>
            <div class="col-md-3 col-sm-3 col-lg-2">
                <label for="aboard" class="required">Select Medical Board:</label>
                <select class="form-control" id="aboard" name="aboard">
                </select>
            </div>
            <div class="col-md-3 col-sm-3 col-lg-2">
                <label for="datepicker" class="required">Date:</label>
                <input  class="form-control" name="datepicker" id="datepicker"  />
            </div>
            <div class="col-md-3 col-sm-3 col-lg-2">
                <label for="boarddate" class="required">Select Board:</label>
                <select class="form-control" id="boarddate" name="boarddate">
                </select>
            </div> 
            <div class="col-md-3 col-sm-3 col-lg-2 top margin-top margin-bottom">
                <button type="submit" role="button" aria-pressed="true" class="btn btn-primary btn-custom">Apply Filter</button>
            </div>
            <!-- 2d929f -->
        <!-- </div>
    </form>
</div>  -->