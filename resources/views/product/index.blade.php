@extends('layouts.app')
@section('content_title', 'Data Produk')
@section('content')
<div class="card">
    <div class="p-2 d-flex justify-content-between border">
        <h4 class="h5">Data Produk</h4>
        <div>
            <x-product.form-product />
        </div>
    </div>
    <div class="card-body">
        <x-alert :errors="$errors" />
        <table class="table table-sm w-100" id="example2">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Harga Jual</th>
                    <th>Harga Beli</th>
                    <th>Stok</th>
                    <th>Aktif</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($product->photo_path)
                            <img src="{{ asset('storage/'.$product->photo_path) }}" alt="Foto" style="width:48px;height:48px;object-fit:cover;border-radius:4px;">
                        @else
                            <i class="fas fa-image text-muted"></i>
                        @endif
                    </td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->nama_product }}</td>
                    <td>Rp. {{ number_format($product->harga_jual) }}</td>
                    <td>Rp. {{ number_format($product->harga_beli_pokok) }}</td>
                    <td>{{ number_format($product->stok) }}</td>
                    <td>
                        <p class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </p>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <x-product.form-product :id="$product->id" />
                            <a href="{{ route('master-data.product.destroy', $product->id) }}" data-confirm-delete="true" class="btn btn-danger btn-sm ml-2">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
