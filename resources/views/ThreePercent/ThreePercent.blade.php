<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    {{-- dropdown dependent link --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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

    <title>3% JOB QUOTA FOR PWD'S </title>
    <style>
        body {
            margin: 0;
            background-color: rgb(91, 91, 255);
        }

        .input-inp {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-main {
            padding-top: 4rem;
        }

        .col-form-label {
            padding-right: 1px;
        }
    </style>
</head>

<body>


    <div class="container py-2">
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-center mb-3">3% JOB QUOTA FOR PWD'S</h1>
                <div class="row justify-content-center form-main">
                    <div class="col-md-12">
                        <span class="anchor" id="formUserEdit"></span>
                        <style>
                            label {
                                font-weight: 900;
                            }
                        </style>
                        <form action="/JobQouta/store" autocomplete="off" class="form" role="form" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $user_id }}">
                            <div class="card card-outline-secondary">
                                <div class="card-header bg-dark text-center">
                                    <h3 class="mb-0 text-light">
                                        <b>
                                            3% JOB QUOTA FOR PWD'S
                                        </b>
                                    </h3>
                                </div>
                                <div class="" id="test-body">
                                    <div class="card-body">
                                        <div class="form-col">
                                            <x-jet-label value="{{ __('Name of Administrative Department:') }}" />
                                            <select class="form-control" id="AdminDep" name="AdminDep[]" required>
                                                @foreach (App\Models\Department::all() as $key => $value)
                                                @if ($value->id == $employer->department_id)
                                                <option selected value="{{ $value->id }}">{{ $value->name }}
                                                </option>
                                                @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <x-jet-label
                                            value="{{ __('Name of Attached Department/ Functional Unit/Field Formation/ Autonomous body/ Commission/ Company/Board/ Foundation /Authority etc:') }}" />


                                        <select
                                            class="form-control sub-admin-dep {{ $useSearchableSubdepartment ? 'searchable-dropdown' : '' }}"
                                            name="subAdmindep[]"
                                            required>

                                            <option value="" selected disabled>
                                                {{ $useSearchableSubdepartment ? 'Search Attached Department' : 'Select Attached Department' }}
                                            </option>

                                            @foreach ($subdepartments as $value)
                                            <option value="{{ $value->id }}">
                                                {{ $value->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <br>

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label class="form-label">Name of Post / Cadre where 3% Quota is
                                                    Applicable:</label>
                                                <select class="form-control" id="postname" name="postname[]" required>
                                                    <option selected disabled>Select Post Name</option>
                                                    @foreach ($jobpostnames as $value)
                                                    <option value="{{ $value->id }}">
                                                        {{ $value->postname }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Basic Pay Scale:</label>
                                                <div class="input-group">
                                                    <select class="form-control" name="scale[]" required>
                                                        <option value="">Select Scale</option>
                                                        @foreach($scales as $scale)
                                                        <option value="{{ $scale->name }}">{{ $scale->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row input-inp">
                                                <label class="col-lg-2 col-form-label form-control-label">No. of Posts for
                                                    Initial
                                                    Recruitment:</label>
                                                <div class="col-lg-4">

                                                    <input class="form-control" type="number" name="postrecruitment[]" required>

                                                </div>

                                                <label class="col-lg-2 col-form-label form-control-label">No. of Posts
                                                    Vacant
                                                    Against 3% Disabled Quota:</label>
                                                <div class="col-lg-4">
                                                    <input class="form-control" type="number" name="postvacant[]" required>
                                                </div>
                                            </div>

                                            <div class="form-group row input-inp">

                                                <label class="col-lg-2 col-form-label form-control-label">No. of Posts
                                                    Filled
                                                    Against 3% Disabled Quota:</label>
                                                <div class="col-lg-4">
                                                    <input class="form-control" type="number" name="postfilled[]" required>
                                                </div>
                                                <div class="col-lg-6"></div>

                                                {{-- <label for="inlineFormCustomSelect"
                                                class="col-lg-2 col-form-label form-control-label">Category Wise No. of
                                                Posts:</label>
                                            <div class="col-lg-4">
                                                <select class="form-control" id="categorypost" name="categorypost[]">
                                                    <option selected>Select Type</option>
                                                    @foreach (App\Models\Type::all() as $key => $value)
                                                        @if ($value->id != 10 && $value->id != 11)
                                                            <option value="{{ $value->id }}">{{ $value->name }}
                                                </option>
                                                @endif
                                                @endforeach
                                                </select>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <input id='add-row' class="button button1" type='button'
                                        value='Add More Form' style="margin-left:auto;" />
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-12 text-center">
                                    <button class="btn btn-lg btn-success" type="submit">
                                        SUBMIT FORM
                                    </button>
                                </div>
                            </div>
                    </div>
                    </form>
                </div>
            </div>
        </div><!--/col-->
    </div><!--/row-->
    </div><!--/container-->



</body>
<script>
    var row = 1;
    $(document).ready(function() {
        initializeSearchableDropdowns();
    });

    function initializeSearchableDropdowns(container = document) {
        $(container).find('.searchable-dropdown').each(function() {

            // Avoid initializing the same element twice
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: 'Search Attached Department',
                    width: '100%',
                    allowClear: false
                });
            }
        });
    }
    $(document).on("click", "#add-row", function() {
        console.log('add');
        var new_row = '<hr style="border-bottom:5px;"><div class="card-body" id="row' + row +
            '"><div class="form-col"><label class="col-form-label form-control-label">Name of Administrative Department:</label>' +
            '<select class="form-control" id="AdminDep" name="AdminDep[]" required>' +
            '@foreach (App\Models\Department::all() as $key => $value)' +
            '@if ($value->id == $employer->department_id)' +
            '<option selected value="{{ $value->id }}">{{ $value->name }}</option>' +
            '@endif' +
            '@endforeach' +
            '</select>' +
            '<label class="col-form-label form-control-label">Name of Attached Department/ Functional Unit/Field Formation/ Autonomous body/ Commission/ Company/Board/ Foundation /Authority etc:</label>' +
            '<select class="form-control sub-admin-dep {{ $useSearchableSubdepartment ? "searchable-dropdown" : "" }}" name="subAdmindep[]" required>' +
            '<option value="" disabled selected>{{ $useSearchableSubdepartment ? "Search Attached Department" : "Select Attached Department" }}</option>' +
            '@foreach ($subdepartments as $value)' +
            '<option value="{{ $value->id }}">{{ addslashes($value->name) }}</option>' +
            '@endforeach' +
            '</select>' +
            '<br>' +
            '<div class="form-group row input-inp">' +
            '<label class="col-lg-2 col-form-label form-control-label">Name of Post / Cadre where 3% Quota is Applicable :</label>' +
            '<div class="col-lg-4">' +
            '<select class="form-control" id="postname" name="postname[]" required>' +
            '<option disabled selected>Select Post Name</option>' +
            '@foreach ($jobpostnames as $value)' +
            '<option value="{{ $value->id }}">{{ addslashes($value->postname) }}</option>' +
            '@endforeach' +
            '</select>' +
            '</div>' +

            '<label class="col-lg-2 col-form-label form-control-label">Basic Pay Scale:</label>' +
            '<div class="col-lg-4">' +
            '<select class="form-control" name="scale[]" required>' +
            '<option value="">Select Scale</option>' +
            '@foreach($scales as $scale)' +
            '<option value="{{ $scale->name }}">{{ $scale->name }}</option>' +
            '@endforeach' +
            '</select>' +
            '</div>' +
            '</div>' +
            '<div class="form-group row input-inp">' +
            '<label class="col-lg-2 col-form-label form-control-label">No. of Posts for Initial Recruitment:</label>' +
            '<div class="col-lg-4">' +
            '<input class="form-control" type="number" name="postrecruitment[]" required>' +
            '</div>' +
            '<label class="col-lg-2 col-form-label form-control-label">No. of Posts Vacant Against 3% Disabled Quota:</label>' +
            '<div class="col-lg-4">' +
            '<input class="form-control" type="number" name="postvacant[]" required>' +
            '</div>' +
            '</div>' +
            '<div class="form-group row input-inp">' +
            '<label class="col-lg-2 col-form-label form-control-label">No. of Posts Filled Against 3% Disabled Quota:</label>' +
            '<div class="col-lg-4">' +
            '<input class="form-control" type="number" name="postfilled[]" required>' +
            '</div>' +
            '<div class="col-lg-6"></div>' +

            '</div>' + '</div>';

        $('#test-body').append(new_row);
        initializeSearchableDropdowns('#row' + row);
        row++;
        return false;
    });

    $(document).on("click", ".delete-row", function() {
        console.log('Delete');
        if (row > 1) {
            $('.form-row:last').remove();
            row--;
        }
        return false;
    });
</script>

{{-- <script>
    $(document).ready(function() {
        $('#SubAdminDep').on('change', function() {
            var subdepartment_id = this.value;
            console.log(subdepartment_id);
            $("#postname").html('');

            $.ajax({
                url: "{{ url('get-postnames') }}",
type: "GET",
data: {
subdepartment_id: subdepartment_id,
_token: '{{ csrf_token() }}'
},

dataType: 'json',
success: function(result) {
console.log('result', result);
$('#postname').html('<option value="">Select Post Name</option>');
$.each(result.jobpostnames, function(key, value) {
$("#postname").append('<option value="' + value.id + '">' +
    value.postname + '</option>');
});
}
});
});
});
</script> --}}

</html>


{{-- '<div class="col-lg-6"><div class="row"><div class="col-lg-4"><label for="inlineFormCustomSelect" class="col-form-label form-control-label">Category Wise No. of Posts:</label></div>' +
'<div class="col-lg-8">' +
    '<select class="form-control" id="categorypost" name="categorypost[]">' +
    '<option disabled selected>Select Type</option>' +
    '@foreach (App\Models\Type::get() as $key => $value)' +
    '@if ($value->id != 10 && $value->id != 11)' +
    '<option value="{{ $value->id }}">{{ $value->name }}</option>' +
'@endif' +
'@endforeach' +
'</select>' +
'</div>
</div>
</div>' +
'</div>' --}}