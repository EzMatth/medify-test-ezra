@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            <div class="card">
                <div class="card-header">Master Item</div>

                <h4>{{ $data->nama }} ({{ $data->kode }})</h4>
                <table class="table">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Harga</th></tr></thead>
                    <tbody>
                        @foreach($data->masterItems as $item)
                        <tr>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->harga_beli }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                    <a class="btn btn-info" href="{{url('master-items/form/edit')}}/{{$data->id}}">Edit</a>
                    <a class="btn btn-danger" href="{{url('master-items/delete')}}/{{$data->id}}" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                    <a href="{{ url('/kategori/'.$data->id.'/print') }}" class="btn btn-danger">Download PDF</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection