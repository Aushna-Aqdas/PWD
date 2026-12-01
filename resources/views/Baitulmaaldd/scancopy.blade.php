<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
<div class="row mt-3">
    <div class="col-lg-12 margin-tb">

        <div class="pull-right">
            <!-- <a class="btn btn-primary" href=""> Back</a> -->
        </div>
    </div>
</div>


@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@foreach($regform as $reg)



<form method="post" action="/saveuploadformsdd/{{$reg->id}}" enctype="multipart/form-data">
    @csrf

    <div class="container" style="background-color:#c5f0ee; width:900px; height:350px;">

        <h2 style="color:blue; text-align:center; padding:20px;"><u>UPLOAD SCAN COPY AFTER VERIFICATION</u></h2>

        <div class="row"></div>

        <!-- Upload Scan Copy -->
        <div class="row mt-2">
            <div class="col-md-3">
                <label for="scancopy"><b>Upload Scan Copy</b></label>
            </div>
            <div class="col-md-3">
                <input type="file" id="scancopy" name="scancopy" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'scancopy')">
            </div>
        </div>
        <div class="row mt-3">
            <!-- Label in 3 columns -->
            <div class="col-md-3 d-flex align-items-center">
                <label for="committee_type" class="form-label mb-0"><strong>Forward to:</strong></label>
            </div>
        
            <!-- Select box in 3 columns -->
            <div class="col-md-3">
                <select class="form-control" name="forwardoptions" id="forwardoptions" required>
                    <option value="">Select Committee</option>
                    <option value="AmeenCommittee">Ameen Comitte</option>
                    <option value="AdminCommittee">Admin Comitte</option>
                    <option value="DistrictCommittee">Own DBMC</option>
                </select>
            </div>
        </div>
        
        
        
        <!-- Field Enquiry Done -->
        <div class="row" style="margin-top:30px;">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="deoverify"><b>Field Enquiry Done:</b></label>
                    <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;">
                        <input onclick="onlyOne(this);" onchange="yesnoCheck(this);" class="form-check-input deoverify" name="deoverify" type="radio" id="deoverifyYes" value="Yes">
                        <label class="form-check-label" for="deoverifyYes">{{ __('Yes') }}</label>
                    </div>
                    <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;">
                        <input onclick="onlyOne(this);" onchange="yesnoCheck(this);" class="form-check-input deoverify" name="deoverify" type="radio" id="deoverifyNo" value="No">
                        <label class="form-check-label" for="deoverifyNo">{{ __('No') }}</label>
                    </div>
                </div>
            </div>

            <!-- Remarks -->
            <div class="col-md-6">
                <div class="form-group">
                    <strong><label for="deoremarks" id="remarks" name="remarks" style="display:none">Remarks</label></strong>
                    <input type="text" class="form-control" id="deoremarks" name="deoremarks" style="display:none" placeholder="">
                </div>
            </div>
        </div>

        <!-- Forwarded Date Field -->
        <div class="row">
            <div class="col-md-4 d-flex align-items-center">
                <label for="forwarddate" class="form-label" style="white-space: nowrap; margin-right: 10px;"><strong>Forwarded Date:</strong></label>
                <input type="date" name="deoforwarddate" id="deoforwarddate" class="form-control">
            </div>
        </div>
        

        <!-- Submit Button -->
        <input type="submit" class="btn btn-primary mt-3" style="margin-left:300px; margin-bottom:20px;" onclick="return validateForm();">

        <!-- Validation Scripts -->
        <script>
            function validateForm() {
                var scancopy = document.getElementById("scancopy").value;
                var deoverifyYes = document.getElementById("deoverifyYes").checked;
                var deoverifyNo = document.getElementById("deoverifyNo").checked;
                var forwarddate = document.getElementById("forwarddate").value;

                if (scancopy == "") {
                    alert("Please upload a scan copy.");
                    return false;
                }

                if (!deoverifyYes && !deoverifyNo) {
                    alert("Please select whether field enquiry is Yes or No.");
                    return false;
                }

                if (forwarddate == "") {
                    alert("Please select a forwarded date.");
                    return false;
                }

                return true;
            }
        </script>

        <!-- File Validation Script -->
        <script>
            function validateFile(event, fileId) {
                const fileInput = document.getElementById(fileId);
                const file = fileInput.files[0];

                if (file) {
                    const fileType = file.type;
                    const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'];
                    if (!validTypes.includes(fileType)) {
                        alert('Invalid file type. Only PDF, JPEG, JPG, and PNG are allowed.');
                        event.preventDefault();
                        fileInput.value = '';
                        return false;
                    }
                }

                return true;
            }
        </script>

    </div>
</form>
@endforeach

<script>
    function yesnoCheck(that) {

        if (that.value == "No") {

            document.getElementById("remarks").style.display = "inline-block";
            document.getElementById("deoremarks").style.display = "inline-block";

            ;

        } else {

            document.getElementById("remarks").style.display = "none";
            document.getElementById("deoremarks").style.display = "none";


        }
    }
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
</script>