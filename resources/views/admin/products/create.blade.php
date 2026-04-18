@extends('layouts.app')

@section('content_header')
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Tambah Produk</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Produk</a></li>
          <li class="breadcrumb-item active">Tambah</li>
        </ol>
      </div>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Form Produk Baru</h3>
          </div>
          <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="card-body">

              {{-- Nama Produk --}}
              <div class="form-group">
                <label for="name">Nama Produk <span class="text-danger">*</span></label>
                <input 
                  type="text" 
                  class="form-control @error('name') is-invalid @enderror" 
                  id="name" 
                  name="name" 
                  placeholder="Masukkan nama produk"
                  value="{{ old('name') }}"
                  required
                >
                @error('name')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>

              {{-- Deskripsi Singkat --}}
              <div class="form-group">
                <label for="short_description">Deskripsi Singkat</label>
                <textarea 
                  class="form-control @error('short_description') is-invalid @enderror" 
                  id="short_description" 
                  name="short_description" 
                  rows="2"
                  placeholder="Deskripsi singkat produk"
                >{{ old('short_description') }}</textarea>
                @error('short_description')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>

              {{-- Deskripsi Lengkap --}}
              <div class="form-group">
                <label for="description">Deskripsi Lengkap</label>
                <textarea 
                  class="form-control @error('description') is-invalid @enderror" 
                  id="description" 
                  name="description" 
                  rows="4"
                  placeholder="Deskripsi lengkap produk"
                >{{ old('description') }}</textarea>
                @error('description')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>

              <div class="row">
                {{-- Harga --}}
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="price">Harga Jual (Rp) <span class="text-danger">*</span></label>
                    <input 
                      type="number" 
                      class="form-control @error('price') is-invalid @enderror" 
                      id="price" 
                      name="price" 
                      placeholder="0"
                      value="{{ old('price') }}"
                      step="0.01"
                      min="0"
                      required
                    >
                    @error('price')
                      <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                  </div>
                </div>

                {{-- Harga Modal --}}
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="cost">Harga Modal (Rp)</label>
                    <input 
                      type="number" 
                      class="form-control @error('cost') is-invalid @enderror" 
                      id="cost" 
                      name="cost" 
                      placeholder="0"
                      value="{{ old('cost') }}"
                      step="0.01"
                      min="0"
                    >
                    @error('cost')
                      <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                {{-- Stock --}}
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="stock">Stock <span class="text-danger">*</span></label>
                    <input 
                      type="number" 
                      class="form-control @error('stock') is-invalid @enderror" 
                      id="stock" 
                      name="stock" 
                      placeholder="0"
                      value="{{ old('stock') }}"
                      min="0"
                      required
                    >
                    @error('stock')
                      <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                  </div>
                </div>

                {{-- SKU --}}
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="sku">SKU (Kode Produk)</label>
                    <input 
                      type="text" 
                      class="form-control @error('sku') is-invalid @enderror" 
                      id="sku" 
                      name="sku" 
                      placeholder="Contoh: PRD-001"
                      value="{{ old('sku') }}"
                    >
                    @error('sku')
                      <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>

              {{-- Kategori --}}
              <div class="form-group">
                <label for="category_id">Kategori</label>
                <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                  <option value="">-- Pilih Kategori --</option>
                  @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                  @endforeach
                </select>
                @error('category_id')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>

              {{-- Status --}}
              <div class="form-group">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
                  <label class="custom-control-label" for="is_active">
                    Produk Aktif (Tampil di halaman publik)
                  </label>
                </div>
              </div>

              {{-- Gambar --}}
              <div class="form-group">
                <label for="image">Gambar Produk</label>
                <div class="custom-file">
                  <input type="file" class="custom-file-input @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                  <label class="custom-file-label" for="image">Pilih file gambar...</label>
                </div>
                @error('image')
                  <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Format: JPEG, PNG, JPG, GIF. Maksimal 2 MB</small>
              </div>

            </div>
            <div class="card-footer">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Produk
              </button>
              <a href="{{ route('admin.products.index') }}" class="btn btn-default">
                <i class="fas fa-times"></i> Batal
              </a>
            </div>
          </form>
        </div>
      </div>

      {{-- Info Box --}}
      <div class="col-md-4">
        <div class="info-box">
          <span class="info-box-icon bg-info"><i class="fas fa-lightbulb"></i></span>
          <div class="info-box-content">
            <span class="info-box-title">Tips</span>
            <span class="info-box-text">
              Isi semua field yang ditandai dengan <span class="text-danger">*</span> (wajib). Gunakan deskripsi singkat untuk preview di halaman produk.
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Preview image
document.getElementById('image').addEventListener('change', function(e) {
  const fileName = e.target.files[0]?.name || 'Pilih file gambar...';
  document.querySelector('.custom-file-label').textContent = fileName;
});
</script>
@endsection
