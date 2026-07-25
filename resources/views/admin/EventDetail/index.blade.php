@extends('layouts.admin-app')
@section('content')
<style>
  .uper {
    margin-top: 40px;
    padding-left: 256px;

  }
</style>
<div class="uper">
<a href="{{ url()->previous() }}" class="btn btn-primary">Back</a>
<a href="{{ route('admin.event_detail.create') }}" class="btn btn-primary">Add</a>
</div>
<div class="uper">
@include('alerts.alerts')
  <table class="table table-striped">
    <thead>
        <tr>
          <td>ID</td>
          <td>Event Type</td>
          <td>weight</td>
          <td>PlayerOne</td>
          <td>PlayerTwo</td>
          <td colspan="2">Action</td>
        </tr>
    </thead>
    <tbody>
        @foreach( $event_detail as $events )
        <tr>
            <td>{{ $events->id }}</td>
            <td>{{ $events->event_type }}</td>
            <td>{{ $events->event_weight }}</td>
            <td>{{ $events->playerone_name }}</td>
            <td>{{ $events->playertwo_name }}</td>
            <td><a href="{{ route('admin.event_detail.edit', $events->id ) }}" class="btn btn-primary">Edit</a></td>
            <td>
                <form action="{{ route('admin.event_detail.destroy', $events->id ) }}" method="post">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
  </table>
<div>

@endsection