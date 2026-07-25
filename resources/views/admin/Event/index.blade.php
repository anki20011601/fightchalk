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
<a href="{{ route('admin.event.create') }}" class="btn btn-primary">Add</a>
</div>
<div class="uper">
@include('alerts.alerts')
  <table class="table table-striped">
    <thead>
        <tr>
          <td>ID</td>
          <td>Title</td>
          <td>Promotion</td>
          <!-- <td>Detail</td> -->
          <td colspan="2">Action</td>
        </tr>
    </thead>
    <tbody>
        @foreach( $event as $events )
        <tr>
            <td>{{ $events->id }}</td>
            <td>{{ $events->title }}</td>
            @php $pramotion = DB::table('promotions')->where('id',$events->pramotion)->first(); @endphp
            <td>{{ $pramotion->title }}</td>
            <!-- <td>{{ $events->details }}</td> -->
            <td><a href="{{ route('admin.event.edit', $events->id ) }}" class="btn btn-primary">Edit</a></td>
            <td>
                <form action="{{ route('admin.event.destroy', $events->id ) }}" method="post">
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