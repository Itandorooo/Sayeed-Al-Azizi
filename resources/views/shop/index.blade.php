<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title class="text-bold">{{ env('APP_NAME') }}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
</head>

<body class="layout-top-nav">
  <div class="wrapper">
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
      <div class="container">
        <a href="/" class="navbar-brand">
          <span class="brand-text font-weight-light">{{ env('APP_NAME') }}</span>
        </a>
        <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse order-3 w-100" id="navbarCollapse">
          <ul class="navbar-nav ml-auto align-items-center">
          </ul>
        </div>
      </div>
    </nav>
    <div class="content-wrapper">
      <div class="content">
        <div class="container">
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
              {{ session('success') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
              {{ session('error') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          <div class="py-4 text-center">
            <h1 class="h3">Toko Mochi Khas Ngawi</h1>
            <p class="text-muted">Cuma Disini Mochi Yang Lembut Dan Enak</p>
          </div>
          <div class="row" id="product-grid">
            @foreach($products as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
              <div class="card h-100">
                @if($product->photo_path)
                <img src="{{ asset('storage/'.$product->photo_path) }}" alt="{{ $product->nama_product }}" style="height:200px;object-fit:cover;" class="card-img-top">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                  <i class="fas fa-image text-muted" style="font-size:48px;"></i>
                </div>
                @endif
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title mb-1">{{ $product->nama_product }}</h5>
                  <p class="card-text text-success mb-2">Rp. {{ number_format($product->harga_jual) }}</p>
                  <div class="mb-3">
                    <span class="badge badge-info">Stok: {{ number_format($product->stok) }}</span>
                  </div>
                  <button
                    class="btn btn-dark mt-auto btn-beli"
                    data-id="{{ $product->id }}"
                    data-nama="{{ $product->nama_product }}"
                    data-harga="{{ $product->harga_jual }}"
                    @if($product->stok <= 0) disabled @endif
                  >Beli</button>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
    <footer class="main-footer text-center">
      <strong>&copy; {{ date('Y') }} {{ env('APP_NAME') }}</strong>
    </footer>
  </div>
  <script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
  <script src="{{ asset('adminlte') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('adminlte') }}/dist/js/adminlte.min.js"></script>
  <script>
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    });

    function formatRupiah(n) {
      return 'Rp. ' + (n || 0).toLocaleString('id-ID');
    }

    let selectedProduct = null;

    function updateHitung() {
      const qty = parseInt(document.getElementById('modal-qty').value) || 0;
      const harga = selectedProduct ? parseInt(selectedProduct.harga) || 0 : 0;
      const total = qty * harga;
      document.getElementById('modal-total').value = total;
      const bayar = parseInt(document.getElementById('modal-bayar').value) || 0;
      document.getElementById('modal-kembalian').value = bayar - total;
    }

    document.addEventListener('click', function(e) {
      const btn = e.target.closest('.btn-beli');
      if (!btn) return;
      selectedProduct = {
        id: btn.getAttribute('data-id'),
        nama: btn.getAttribute('data-nama'),
        harga: btn.getAttribute('data-harga'),
      };
      document.getElementById('modal-nama-produk').textContent = selectedProduct.nama;
      document.getElementById('modal-harga').textContent = formatRupiah(parseInt(selectedProduct.harga));
      document.getElementById('modal-qty').value = 1;
      document.getElementById('modal-bayar').value = '';
      document.getElementById('modal-total').value = parseInt(selectedProduct.harga);
      document.getElementById('modal-kembalian').value = 0;
      $('#modalBeli').modal('show');
    });

    document.addEventListener('input', function(e) {
      if (['modal-qty', 'modal-bayar'].includes(e.target.id)) {
        updateHitung();
      }
    });

    document.addEventListener('DOMContentLoaded', function() {
      const formBeli = document.getElementById('form-beli');
      if (!formBeli) return;
      formBeli.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!selectedProduct) return;
        const qty = parseInt(document.getElementById('modal-qty').value) || 0;
        const bayar = parseInt(document.getElementById('modal-bayar').value) || 0;
        const total = qty * (parseInt(selectedProduct.harga) || 0);
        if (qty < 1) { alert('Qty minimal 1'); return; }
        if (bayar < total) { alert('Pembayaran kurang'); return; }

        const form = e.target;
        const hidden = document.getElementById('modal-hidden');
        hidden.innerHTML = '';
        hidden.insertAdjacentHTML('beforeend', `<input type="hidden" name="produk[0][id]" value="${selectedProduct.id}">`);
        hidden.insertAdjacentHTML('beforeend', `<input type="hidden" name="produk[0][nama_produk]" value="${selectedProduct.nama}">`);
        hidden.insertAdjacentHTML('beforeend', `<input type="hidden" name="produk[0][qty]" value="${qty}">`);
        hidden.insertAdjacentHTML('beforeend', `<input type="hidden" name="produk[0][harga_jual]" value="${selectedProduct.harga}">`);
        hidden.insertAdjacentHTML('beforeend', `<input type="hidden" name="produk[0][sub_total]" value="${total}">`);
        form.submit();
      });
    });

  </script>
  <div class="modal fade" id="modalBeli" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="form-beli" action="{{ route('shop.buy') }}" method="post">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Beli Produk</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div id="modal-hidden"></div>
            <div class="mb-2">
              <label>Produk</label>
              <div id="modal-nama-produk" class="font-weight-bold"></div>
              <small id="modal-harga" class="text-success"></small>
            </div>
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama_pelanggan" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat</label>
              <textarea name="alamat" class="form-control" rows="2"></textarea>
            </div>
            <div class="form-group">
              <label>Nomor HP</label>
              <input type="text" name="nomor_hp" class="form-control">
            </div>
            <div class="form-group">
              <label>Qty</label>
              <input type="number" id="modal-qty" class="form-control" min="1" value="1">
            </div>
            <div class="form-group">
              <label>Total</label>
              <input type="number" id="modal-total" class="form-control" readonly>
            </div>
            <div class="form-group">
              <label>Bayar</label>
              <input type="number" id="modal-bayar" name="bayar" class="form-control" min="0">
            </div>
            <div class="form-group">
              <label>Kembalian</label>
              <input type="number" id="modal-kembalian" class="form-control" readonly>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Beli Sekarang</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>
