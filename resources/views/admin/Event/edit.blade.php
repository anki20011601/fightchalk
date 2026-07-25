@extends('layouts.admin-app')
@section('content')
<style>
  .uper {
    margin-top: 40px;
    padding-left: 256px;

  }
</style>
<div class="card uper">
  <div class="card-header">
    Edit Promotions Event
  </div>
  <div class="card-body">
  @include('alerts.alerts')
      <form method="post" action="{{ route('admin.event.update', $event->id ) }}">
          <div class="form-group">
              @csrf
              @method('PATCH')
              <label for="country_name">Title:</label>
              <input type="text" class="form-control" name="title" value="{{ $event->title }}"/>
          </div>
          <div class="form-group">        
              <label for="country_name">Pramotion:</label>
              <select class="form-control" name="pramotion">
            @php $pramotions = DB::table('promotions')->get(); @endphp
            @foreach($pramotions as $pramotion)
                <option value="{{ $pramotion->id }}" {{ $event->pramotion == $pramotion->id ? 'selected' : '' }}>
                    {{ $pramotion->title }}
                </option>
            @endforeach
        </select>
          </div>
          <!-- <div class="form-group">
              <label for="cases">Details :</label>
              <input type="text" class="form-control" name="details" value="{{ $event->details }}"/>
          </div> -->
          <button type="submit" class="btn btn-primary">Update</button>
      </form>
  </div>
</div>
@endsection