@extends('templates.app')

@section('content')
    <div class='container mt-5'>
        @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }} </div>
        @endif

        <div class="d-flex justify-content-end">
             <a href="{{route('admin.cinemas.trash')}}" class="btn btn-secondary me-2"> Data Sampah</a>
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary me-2">Export (.xlsx) </a>
            <a href="{{ route('admin.cinemas.create')}}" class="btn btn-success">Tambah Data</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <table class="table table-bordered mt-3" id="cinemaTable">
            <thead>
                <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            </thead>
    </table>
</div>
@endsection

{{-- mengisi stack--}}
@push('script')
<script>
    $(function() {
        //$ memanggil jquary justify-content-end
        $('#cinemaTable').DataTable({
        // memberi tanda load pas lagi memproses controller
        processing: true,
        //data yang disajikan di proses di controller (server side)
        serverSide: true,
        //route untuk menuju controller yg memproses DataTable
        ajax: "{{ route('admin.cinemas.datatables') }}",
        //menentukan urutan td
        columns: [
            // {data : namaDataAtauNamaColumn, name: namaDataAtauNamaColumn, orderable: TRUE/FALSE, searchable: TRUE/FALSE}
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable: false},
            { data: 'name', name: 'name', orderable:true, searchable: true},
            { data: 'location', name: 'location', orderable:true, searchable: true},
            { data: 'buttons', name: 'buttons', orderable:false, searchable: false}
        ]
        });
    });
</script>
@endpush
