@extends('user.home.app')
@section('content') 

<div class="container my-5">
  <h2 class="text-center mb-4">Pros Picks</h2>
  <div class="table-responsive">
    <table class="table-custom mx-auto">
      <thead>
        <tr>
          <th scope="col">Winning %</th>
          <th scope="col">50%</th>
          <th scope="col">68%</th>
          <th scope="col">32%</th>
          <th scope="col">98%</th>
          <th scope="col">58%</th>
          <th scope="col">50%</th>
          <th scope="col">92%</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <th scope="row">Fighter A</th>
          <td><input class="form-check-input" type="checkbox" checked></td>
          <td><input class="form-check-input" type="checkbox"></td>
          <td><input class="form-check-input" type="checkbox" checked></td>
          <!-- More cells with checkboxes -->
          <td><input class="form-check-input" type="checkbox"></td>
          <td><input class="form-check-input" type="checkbox"></td>
          <td><input class="form-check-input" type="checkbox"></td>
          <td><input class="form-check-input" type="checkbox" checked></td>
        </tr>
        <tr>
          <th scope="row">Fighter B</th>
          <td><input class="form-check-input" type="checkbox"></td>
          <td><input class="form-check-input" type="checkbox" checked></td>
          <!-- More cells with checkboxes -->
          <td><input class="form-check-input" type="checkbox"></td>
          <td><input class="form-check-input" type="checkbox" checked></td>
          <td><input class="form-check-input" type="checkbox"></td>
          <td><input class="form-check-input" type="checkbox"></td>
        </tr>
        <!-- More rows -->
      </tbody>
    </table>
  </div>
</div>


@endsection