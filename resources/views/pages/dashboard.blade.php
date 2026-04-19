@extends('layouts.master')

@section('content')
    
    <div class="container mt-4">
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">Nilai Kriteria</div>
        <div class="card-body">
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Data -->
  <div class="card mt-4">
    <div class="card-header">Data Anak</div>
    <div class="card-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Nilai</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Budi</td>
            <td>6</td>
            <td>85</td>
            <td><span class="badge bg-success">Siap</span></td>
          </tr>
          <tr>
            <td>Siti</td>
            <td>6</td>
            <td>70</td>
            <td><span class="badge bg-warning">Bimbingan</span></td>
          </tr>
          <tr>
            <td>Andi</td>
            <td>5</td>
            <td>60</td>
            <td><span class="badge bg-danger">Belum</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</div>

@endsection
