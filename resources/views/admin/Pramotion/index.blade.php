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
<a href="{{ route('admin.pramotion.create') }}" class="btn btn-primary">Add</a>
</div>
<div class="uper">
@include('alerts.alerts')
  <table class="table table-striped">
    <thead>
        <tr>
          <td>ID</td>
          <td>Title</td>
          <!-- <td>Detail</td> -->
          <td colspan="2">Action</td>
        </tr>
    </thead>
    <tbody>
        
    @if(!empty($pramotion))
            @foreach($pramotion as $pramotions)
                <tr>
                    <td>{{ $pramotions->id }}</td>
                    <td>{{ $pramotions->title }}</td>
                    <!-- <td>{{ $pramotions->details }}</td> -->
                    <td><a href="{{ route('admin.pramotion.edit', $pramotions->id) }}" class="btn btn-primary">Edit</a></td>
                    <td>
                        <form action="{{ route('admin.pramotion.destroy', $pramotions->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
    @else
    <tr>
        <td colspan="5">No promotions available.</td>
    </tr>
@endif
    </tbody>
  </table>
<div>

@endsection