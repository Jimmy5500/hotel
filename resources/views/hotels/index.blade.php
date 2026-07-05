@extends('layouts.app')

@section('content')

<div class="card">
  <div class="card-header d-flex">
    <h3 class="">Hotel List</h3>
    <a href="{{route('hotels.create')}}" class="btn btn-primary ms-auto">+ Add Hotel</a>
  </div>
  <div class="card-body">

    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('hotels.index') }}" method="GET" class="d-flex gap-2">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search by name or email..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-dark px-4">Search</button>

                @if(request('search'))
                    <a href="{{ route('hotels.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </form>
        </div>
    </div>
@if (session('success'))
    <div class="alert alert-success">{{session('success')}}</div>

@endif

<div class="">
    <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Address</th>
      <th scope="col">Option</th>
      <th scope="col">Status</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>

        @forelse ($hotelData as $data )
          <tr>
        <td>{{$data->name}}</td>
        <td>{{$data->email}}</td>
        <td>{{$data->address}}</td>
        <td>{{$data->option}}</td>
        <td>
            <span class="badge bg-{{
        $data->hotel_status == 'pending' ? 'warning':
        ($data->hotel_status == 'confirm' ? 'success':'')
        }}">{{$data->hotel_status}}</span>
        </td>


        <td class="">

            @if ($data->hotel_status =='pending')
            <form action='{{route('hotels.complete',$data->hotel_id)}}' method="POST" class='d-inline'>
                @method('PUT')
                @csrf
                <button class="btn btn-success">Confirm</button>

            </form>

            @endif

             <a href="{{route('hotels.show',$data->hotel_id)}}" class="btn btn-info">View</a>

            <a href="{{route('hotels.edit',$data->hotel_id)}}" class="btn btn-warning">Edit</a>

            <form action="{{route('hotels.destroy',$data->hotel_id)}}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this reservation?');">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger">Delete</button>

            </form>
        </td>
  </tr>
        @empty

        @endforelse


  </tbody>
</table>
</div>

  </div>
</div>



@endsection
