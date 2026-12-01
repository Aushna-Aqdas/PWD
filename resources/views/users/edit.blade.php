@extends('layouts.app1')

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>
@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Edit New User</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary" href="{{ route('users.index') }}"> Back</a>
        </div>
    </div>
</div>


@if (count($errors) > 0)
  <div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
       @foreach ($errors->all() as $error)
         <li>{{ $error }}</li>
       @endforeach
    </ul>
  </div>
@endif


{!! Form::model($user, ['method' => 'PATCH','route' => ['users.update', $user->id]]) !!}
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Name:</strong>
            {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>CNIC:</strong>
            {!! Form::text('cnic', null, array('placeholder' => 'Cnic','class' => 'form-control')) !!}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <select class="col-xs-12 col-sm-12 col-md-12" id="district" name="district" required>
                <option  class="col-xs-12 col-sm-12 col-md-12" value="">Select District</option>
                @foreach (App\Models\Districtofd::all() as $key => $value)
                {{-- <option  class="col-xs-12 col-sm-12 col-md-12" value="{{ $value->id }}">{{ $value->name }}</option> --}}
                <option  {{ ($user->district) == $value->id ? 'selected' : '' }} value="{{ $value->id }}">
                    {{ $value->name }}
                  </option>      
                                            
                @endforeach
                </select>
            {{-- <strong>District:</strong>
            {!! Form::text('district', null, array('placeholder' => 'District','class' => 'form-control')) !!} --}}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12" id="board_div">
        <div class="form-group">
            <select class="col-xs-12 col-sm-12 col-md-12" id="board" name="board" >
                <option  class="col-xs-12 col-sm-12 col-md-12" value="">Select Board</option>
                @foreach (App\Models\Mboard::all() as $key => $value)
                <option  class="col-xs-12 col-sm-12 col-md-12"  {{ ($user->board) == $value->id ? 'selected' : '' }} value="{{ $value->id }}">{{ $value->name }}</option>
              @endforeach
                </select>
            {{-- <strong>District:</strong>
            {!! Form::text('district', null, array('placeholder' => 'District','class' => 'form-control')) !!} --}}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12" id="school_div" style="display:none;">
        <div class="form-group">
            <strong>School:</strong>
            <select name="school_id" class="form-control" id="school_id">
                <option value="">Select School</option>
                @foreach($schools as $school)
                    <option value="{{ $school->id }}"
                        {{ ($user->school_id ?? null) == $school->id ? 'selected' : '' }}>
                        {{ $school->school_name }}
                    </option>
                    
                @endforeach
            </select>
        </div>
   </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Email:</strong>
            {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control')) !!}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Password:</strong>
            {!! Form::password('password', array('placeholder' => 'Password','class' => 'form-control')) !!}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Confirm Password:</strong>
            {!! Form::password('confirm-password', array('placeholder' => 'Confirm Password','class' => 'form-control')) !!}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Role:</strong>
            {!! Form::select('roles[]', $roles,$userRole, array('class' => 'form-control','multiple','id'=>'roles', 'style'=>'min-height: 140px;')) !!}
            <small class="form-text text-muted"><i class="fas fa-info-circle"></i> Multiple roles select karne ke liye <strong>Ctrl</strong> (Mac par <strong>Cmd</strong>) daba kar click karein.</small>
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</div>
{!! Form::close() !!}
<script>
$(document).ready(function () {

   function toggleFields() {
    let roles = $('#roles').val() || [];

    if (roles.includes('SEDverifier')) {
        $('#board_div').hide();
        $('#school_div').show();

        $('#board').val('');
    } else {
        $('#board_div').show();
        $('#school_div').hide();

        $('#school_id').val('');
    }
}
    $('#roles').on('change', toggleFields);

    // ✔ safe init after DOM fully ready
    setTimeout(function () {
        toggleFields();
    }, 100);

});
</script>


@endsection