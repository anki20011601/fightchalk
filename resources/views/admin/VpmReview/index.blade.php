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
<a href="{{ route('admin.vpmreview.create') }}" class="btn btn-primary">Add</a>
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
        @foreach( $vpm as $vpms )
        <tr>
            <td>{{ $vpms->id }}</td>
            <td><img src="{{ asset('flag/' . $vpms->logo) }}" alt="Player One Flag"  style="width: 100px; height: 100px;"></td>
            <td>{{ $vpms->title }}</td>
            <td>{{ strip_tags($vpms->description) }}</td>
            <td>{{ $vpms->offer }}</td>
            <td><a href="{{ route('admin.vpmreview.edit', $vpms->id ) }}" class="btn btn-primary">Edit</a></td>
            <td>
                <form action="{{ route('admin.vpmreview.destroy', $vpms->id ) }}" method="post">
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