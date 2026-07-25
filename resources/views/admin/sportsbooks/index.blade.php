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
<a href="{{ route('admin.sportsbooks.create') }}" class="btn btn-primary">Add</a>
</div>
<div class="uper">
@include('alerts.alerts')
  <table class="table table-striped">
    <thead>
        <tr>
          <td>ID</td>
          <td>Logo</td>
          <td>title</td>
          <td>description</td>
          <td>offer</td>
          <td colspan="2">Action</td>
        </tr>
    </thead>
    <tbody>
        @foreach( $sport as $sports )
        <tr>
            <td>{{ $sports->id }}</td>
            <td><img src="{{ asset('flag/' . $sports->logo) }}" alt="Player One Flag"  style="width: 100px; height: 100px;"></td>
            <td>{{ $sports->title }}</td>
            <td>{{ strip_tags($sports->description) }}</td>
            <td>{{ $sports->offer }}</td>
            <td><a href="{{ route('admin.sportsbooks.edit', $sports->id ) }}" class="btn btn-primary">Edit</a></td>
            <td>
                <form action="{{ route('admin.sportsbooks.destroy', $sports->id ) }}" method="post">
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