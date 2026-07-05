@extends('layouts.app')

@section('content')

<div class="">
    <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Address</th>
      <th scope="col">Option</th>
      <th scope="col">Status</th>
    </tr>
  </thead>
  <tbody>

    <tr>
        <td>{{ $hotel->name }}</td>
        <td>{{ $hotel->email }}</td>
        <td>{{ $hotel->address }}</td>
        <td>{{ $hotel->option }}</td>
        <td>
            <span class="badge bg-{{ $hotel->hotel_status == 'pending' ? 'warning' : ($hotel->hotel_status == 'confirm' ? 'success' : '') }}">
                {{ $hotel->hotel_status }}
            </span>
        </td>
    </tr>


  </tbody>
    </table>
</div>
<a href="{{route('hotels.index')}}" class="btn btn-primary">Back To List</a>

@endsection
