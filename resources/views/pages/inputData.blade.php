@extends('layouts.master')
@section('content')
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow">
        <div class="card-header bg-success text-white">
          <h4>Input Data Anak</h4>
        </div>
        <div class="card-body">
          <form>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label>Nama Anak</label>
                <input type="text" class="form-control" placeholder="Masukkan nama">
              </div>
              <div class="col-md-6 mb-3">
                <label>Umur</label>
                <input type="number" class="form-control" placeholder="Masukkan umur">
              </div>
            </div>

            <div class="mb-3">
              <label>Asal TK</label>
              <input type="text" class="form-control" placeholder="Nama TK">
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label>Kognitif</label>
                <input type="number" class="form-control" placeholder="Nilai">
              </div>
              <div class="col-md-6 mb-3">
                <label>Motorik</label>
                <input type="number" class="form-control" placeholder="Nilai">
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label>Sosial</label>
                <input type="number" class="form-control" placeholder="Nilai">
              </div>
              <div class="col-md-6 mb-3">
                <label>Membaca</label>
                <input type="number" class="form-control" placeholder="Nilai">
              </div>
            </div>

            <button type="submit" class="btn btn-success w-100">Simpan Data</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection