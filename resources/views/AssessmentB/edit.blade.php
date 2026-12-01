@extends('layouts.app3')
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


@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Edit New User</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('passwrdpwdindex') }}"> Back</a>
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


    {!! Form::model($user, ['method' => 'PATCH', 'route' => ['pwdresetupdate', $user->id]]) !!}
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Name:</strong>
                {!! Form::text('name', null, ['placeholder' => 'Name', 'class' => 'form-control', 'readonly' => 'true']) !!}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>CNIC/CRMS:</strong>
                @if (!empty($user->cnic))
                    {!! Form::text('cnic', $user->cnic, ['placeholder' => 'CNIC', 'class' => 'form-control', 'readonly' => 'true']) !!}
                @else
                    {!! Form::text('crms', $user->crms, ['placeholder' => 'CRMS', 'class' => 'form-control', 'readonly' => 'true']) !!}
                @endif
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <select class="col-xs-12 col-sm-12 col-md-12" id="district" name="district" disabled>
                    <option class="col-xs-12 col-sm-12 col-md-12" value="">Select District</option>
                    @foreach (App\Models\Districtofd::all() as $key => $value)
                        @if ($user->district == $value->id)
                            <option selected value="{{ $value->id }}">
                                {{ $value->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <select class="col-xs-12 col-sm-12 col-md-12" id="board" name="board" disabled>
                    <option class="col-xs-12 col-sm-12 col-md-12" value="">Select Board</option>
                    @foreach (App\Models\Mboard::all() as $key => $value)
                        @if ($user->board == $value->id)
                            <option selected value="{{ $value->id }}">
                                {{ $value->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Email:</strong>
                {!! Form::text('email', null, ['placeholder' => 'Email', 'class' => 'form-control']) !!}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Password:</strong>
                {!! Form::password('password', ['placeholder' => 'Password', 'class' => 'form-control']) !!}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Confirm Password:</strong>
                {!! Form::password('confirm-password', ['placeholder' => 'Confirm Password', 'class' => 'form-control']) !!}
            </div>
        </div>

        {!! Form::select('roles[]', $roles, $userRole, [
            'class' => 'form-control',
            'multiple',
            'style' => 'display:None',
        ]) !!}
        {{-- <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Role:</strong>
            {!! Form::select('roles[]', $roles, $userRole, ['class' => 'form-control','multiple']) !!}
        </div>
    </div> --}}
        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
    {!! Form::close() !!}
@endsection
