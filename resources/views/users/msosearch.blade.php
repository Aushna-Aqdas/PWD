@extends('layouts.app3')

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
            <h2>Users Management</h2>
        </div>
        <!-- <div class="pull-right">
            <a class="btn btn-success" href="{{ route('users.create') }}"> Create New User</a>
        </div>
         <div class="pull-right">
            <a class="btn btn-success" href="{{ route('users.index') }}"> All User</a>
        </div> -->
    </div>
</div>


@if ($message = Session::get('success'))
<div class="alert alert-success">
  <p>{{ $message }}</p>
</div>
@endif
<form action="/msosearch" method="get" role="search">
    {{ csrf_field() }}
    <div class="input-group">
        <input type="text" class="form-control" name="q"
            placeholder="Search users"> <span class="input-group-btn">
            <button type="submit" class="btn btn-default">
                <span class="glyphicon glyphicon-search"></span>
            </button>
        </span>
    </div>
</form>

<table class="table table-bordered">
 <tr>
   <th>No</th>
   <th>Name</th>
   <th>CNIC/CRMS</th>
   <th>Email</th>
   <th>PCRDP</th>

   <th>Roles</th>
   <th width="280px">Action</th>
 </tr>
 @if($data->isNotEmpty())
 @foreach ($data as $key => $user)
@if(!empty($user->getRoleNames()))
        @foreach($user->getRoleNames() as $v)

  @if($v == 'user')
  <tr>
    <td>{{ ++$i }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->cnic }} {{$user->crms}}</td>
    <td>{{ $user->email }}</td>
    <td>
        @if(!empty($user->regnum))
            {{ $user->regnum }}
        @else
            Not issued
        @endif
    </td>
    <td>
      
           <label class="badge badge-success">{{ $v }}</label>
       
    </td>
    <td>
        <a class="btn btn-info" href="{{ route('passwrdpwdshow',$user->id) }}">Show</a>
       <a class="btn btn-primary" href="{{ route('pwdresetedit',$user->id) }}">Edit</a>
     <!--    {!! Form::open(['method' => 'DELETE','route' => ['users.destroy', $user->id],'style'=>'display:inline']) !!}
            {!! Form::submit('Delete', ['class' => 'btn btn-danger']) !!}
        {!! Form::close() !!} -->
    </td>
  </tr>
  @endif
   @endforeach
      @endif
 @endforeach
</table>

@else 
    <div>
        <h2>No Data found</h2>
    </div>
@endif




@endsection