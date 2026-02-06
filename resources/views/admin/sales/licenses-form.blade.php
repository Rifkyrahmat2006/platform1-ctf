@extends('template.admin.master')

@section('sidebar')
    @include('template.sidebar.admin.sales')
@endsection

@section('title')
    {{ $license && $license->id ? 'Edit Lisensi Produk' : 'Tambah Lisensi Produk' }}
@endsection

@section('headmeta')
    <!-- Select2 -->
    <link href="{{ asset('vendor/select2/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/select2/dist/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .form-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 0.35rem;
            border-left: 4px solid #004085;
        }

        .form-section-title {
            font-weight: 600;
            color: #004085;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .required::after {
            content: ' *';
            color: #dc3545;
        }
    </style>
@endsection

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-2">
        <h1 class="h3 mb-0 text-gray-800">{{ $license && $license->id ? 'Edit Lisensi Produk' : 'Tambah Lisensi Produk' }}
        </h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sales.licenses.index') }}">Daftar Lisensi</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $license && $license->id ? 'Edit' : 'Tambah' }}</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        {{ $license && $license->id ? 'Edit Data Lisensi Produk' : 'Form Tambah Lisensi Produk' }}
                    </h6>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h4 class="alert-heading">Validation Error!</h4>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- Unified Create/Edit Form -->
                    <form id="licenseForm" method="POST"
                        action="{{ $license && $license->id ? route('sales.licenses.update', $license->id) : route('sales.licenses.store') }}">
                        @csrf
                        @if ($license && $license->id)
                            @method('PUT')
                        @endif

                        <div class="form-body">
                            <!-- Product & License Type -->
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="product_id" class="required">Produk</label>
                                    <select class="form-control @error('product_id') is-invalid @enderror" id="product_id"
                                        name="product_id" required>
                                        <option value="">Pilih Produk...</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}"
                                                {{ old('product_id', $license->product_id) == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('product_id')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                    @if ($license && $license->product)
                                        <small class="form-text text-muted">{{ $license->product->product_code }}</small>
                                    @endif
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="license_type_id" class="required">Tipe Lisensi</label>
                                    <select class="form-control @error('license_type_id') is-invalid @enderror"
                                        id="license_type_id" name="license_type_id" required>
                                        <option value="">Pilih Tipe Lisensi...</option>
                                        @foreach ($licenseTypes as $type)
                                            <option value="{{ $type->id }}"
                                                {{ old('license_type_id', $license->license_type_id) == $type->id ? 'selected' : '' }}>
                                                {{ ucfirst($type->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('license_type_id')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <hr>
                            <h6 class="font-weight-bold mb-3">Konfigurasi Harga Lisensi</h6>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="harga" class="required">Harga (Rp)</label>
                                    <input type="text" class="form-control @error('price') is-invalid @enderror"
                                        id="harga" name="harga"
                                        value="{{ old('harga', $license && $license->price ? number_format($license->price, 0, ',', '.') : '') }}"
                                        placeholder="Akan dianggap gratis jika kosong">
                                    <input type="hidden" id="price" name="price"
                                        value="{{ old('price', $license->price) }}" />
                                    @error('price')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Harga dasar lisensi</small>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="discount">Diskon (%)</label>
                                    <input type="number" class="form-control @error('discount') is-invalid @enderror"
                                        id="discount" name="discount" placeholder="0" min="0" max="100"
                                        step="1" value="{{ old('discount', number_format($license->discount)) }}">
                                    @error('discount')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="trial_duration">Trial (hari)</label>
                                <input type="number" class="form-control @error('trial_duration') is-invalid @enderror"
                                    id="trial_duration" name="trial_duration" placeholder="0" min="0" step="1"
                                    value="{{ old('trial_duration', $license->trial_duration) }}">
                                @error('trial_duration')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <hr>
                            <h6 class="font-weight-bold mb-3">Batasan & Ketentuan</h6>

                            <!-- Terms & Conditions moved below; seat_limit handled above -->

                            <!-- Terms & Conditions -->
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="seat_limit">Batas Pengguna (Seats)</label>
                                    <input type="number" class="form-control @error('seat_limit') is-invalid @enderror"
                                        id="seat_limit" name="seat_limit" placeholder="Kosongkan jika tidak terbatas"
                                        min="0" step="1"
                                        value="{{ old('seat_limit', $license->seat_limit) }}">
                                    @error('seat_limit')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="usage_limit">Batas Penggunaan</label>
                                    <input type="number" class="form-control @error('usage_limit') is-invalid @enderror"
                                        id="usage_limit" name="usage_limit" placeholder="0" min="0"
                                        step="1" value="{{ old('usage_limit', $license->usage_limit) }}">
                                    @error('usage_limit')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-group">
                                <label for="terms_and_conditions">Syarat & Ketentuan</label>
                                <textarea class="form-control @error('terms_and_conditions') is-invalid @enderror" id="terms_and_conditions"
                                    name="terms_and_conditions" rows="3" placeholder="Masukkan syarat dan ketentuan lisensi...">{{ old('terms_and_conditions', $license->terms_and_conditions) }}</textarea>
                                @error('terms_and_conditions')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-section-title">Status</label>
                                @php
                                    $isActiveValue = old(
                                        'is_active',
                                        isset($license) ? ($license->is_active ? '1' : '0') : '1',
                                    );
                                @endphp
                                <input type="hidden" name="is_active" value="0">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" name="is_active"
                                        id="isActive" value="1" {{ $isActiveValue === '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="isActive">
                                        Aktifkan
                                    </label>
                                </div>
                            </div>

                            <!-- Status -->
                            <hr>
                            <!-- Status handled above as select -->
                        </div>

                        <hr>
                        <div class="form-footer">
                            <button type="submit"
                                class="btn btn-primary">{{ $license && $license->id ? 'Simpan Perubahan' : 'Simpan' }}</button>
                            <a href="{{ route($route . '.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        @if ($license && $license->id)
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-info">
                        <h6 class="m-0 font-weight-bold text-white">
                            <i class="fas fa-info-circle mr-2"></i>Informasi Lisensi
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted">ID Lisensi</small>
                            <p class="mb-2"><code>{{ $license->id }}</code></p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Produk</small>
                            <p class="mb-2"><strong>{{ $license->product->name }}</strong></p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Tipe Lisensi</small>
                            <p class="mb-2"><span
                                    class="badge badge-primary">{{ ucfirst($license->licenseType->name) }}</span></p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Status</small>
                            <p class="mb-2">
                                @if ($license->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </p>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <small class="text-muted">Dibuat</small>
                            <p class="mb-0">{{ $license->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="mb-0">
                            <small class="text-muted">Diperbarui</small>
                            <p class="mb-0">{{ $license->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-info">
                        <h6 class="m-0 font-weight-bold text-white">
                            <i class="fas fa-lightbulb mr-2"></i>Panduan
                        </h6>
                    </div>
                    <div class="card-body">
                        <h6 class="font-weight-bold mb-3">Tips Mengisi Form:</h6>
                        <ul class="small">
                            <li><strong>Nama Produk:</strong> Gunakan nama yang deskriptif dan mudah diingat</li>
                            <li><strong>Kategori:</strong> Pilih kategori yang sesuai dengan jenis produk</li>
                            <li><strong>Harga Dasar:</strong> Masukkan harga dalam format angka</li>
                            <li><strong>Technology Stack:</strong> Berikan informasi teknis untuk developer</li>
                            <li><strong>Status:</strong> Centang untuk membuat produk aktif</li>
                        </ul>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-header py-3 bg-success">
                        <h6 class="m-0 font-weight-bold text-white">
                            <i class="fas fa-check-circle mr-2"></i>Informasi Produk
                        </h6>
                    </div>
                    <div class="card-body" id="productInfoBox">
                        <div class="mb-3">
                            <small class="text-muted">Kode Produk</small>
                            <p class="mb-2"><code id="infoProductCode">-</code></p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Status</small>
                            <p class="mb-2" id="infoProductStatus">-</p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Dibuat</small>
                            <p class="mb-0" id="infoProductCreated">-</p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Diperbarui</small>
                            <p class="mb-0" id="infoProductUpdated">-</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('footjs')
    <!-- jQuery -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const successMessage = '{{ Session::get('success') }}';
        const errorMessage = '{{ Session::get('error') }}';

        $(document).ready(function() {
            // Show success/error alerts
            if (successMessage) {
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses!',
                    text: successMessage,
                    showConfirmButton: true,
                    confirmButtonColor: '#28a745'
                });
            }

            if (errorMessage) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMessage,
                    showConfirmButton: true,
                    confirmButtonColor: '#dc3545'
                });
            }

            // Initialize price formatting and bind events
            initializePriceField();

            // Toggle price requirement and field visibility based on license type
            toggleFieldsBasedOnLicenseType();
            $('#license_type_id').on('change', toggleFieldsBasedOnLicenseType);

            // Handle form submission
            $('#licenseForm').on('submit', function(e) {
                e.preventDefault();
                submitLicenseForm();
            });
        });

        /**
         * Initialize price field with proper formatting and event binding
         */
        function initializePriceField() {
            const hargaEl = document.getElementById('harga');
            const priceHidden = document.getElementById('price');

            if (!hargaEl || !priceHidden) return;

            // Format initial value if exists
            formatPriceField(hargaEl);

            // Bind all relevant events
            hargaEl.addEventListener('input', function() {
                formatPriceField(this);
            });
            hargaEl.addEventListener('change', function() {
                formatPriceField(this);
            });
            hargaEl.addEventListener('blur', function() {
                formatPriceField(this);
            });
            hargaEl.addEventListener('paste', function() {
                setTimeout(() => formatPriceField(this), 10);
            });
        }

        /**
         * Format price field and sync hidden value
         */
        function formatPriceField(input) {
            try {
                const priceHidden = document.getElementById('price');
                if (!input || !priceHidden) return;

                let raw = input.value.replace(/\D/g, '');

                // Update display with formatting
                input.value = raw ? new Intl.NumberFormat('id-ID').format(Number(raw)) : '';

                // Update hidden field with raw number
                priceHidden.value = raw;
            } catch (e) {
                console.error('Price formatting error:', e);
            }
        }

        /**
         * Submit license form
         */
        function submitLicenseForm() {
            const form = document.getElementById('licenseForm');
            const harga = document.getElementById('harga');
            const priceHidden = document.getElementById('price');

            // Final sync of price field
            if (harga && priceHidden) {
                formatPriceField(harga);

                // Handle trial type nullable price
                const isTrial = isTrialType();
                if (isTrial && (!harga.value || harga.value.trim() === '')) {
                    priceHidden.value = '';
                }
            }

            if (!form.checkValidity()) {
                form.reportValidity();
                return false;
            }

            form.submit();
        }

        // Determine if selected license type is trial
        function isTrialType() {
            const selectedText = ($('#license_type_id option:selected').text() || '').toLowerCase();
            return selectedText.includes('trial');
        }

        // Toggle field visibility and requirements based on license type
        function toggleFieldsBasedOnLicenseType() {
            const harga = document.getElementById('harga');
            const diskon = document.getElementById('discount');
            const priceGroup = harga ? harga.closest('.form-group') : null;
            const discountGroup = diskon ? diskon.closest('.form-group') : null;
            const trialDuration = document.getElementById('trial_duration');
            const trialGroup = trialDuration ? trialDuration.closest('.form-group') : null;

            const isTrial = isTrialType();

            if (priceGroup) {
                if (isTrial) {
                    // Hide price field for trial licenses
                    priceGroup.style.display = 'none';
                    discountGroup.style.display = 'none';
                    harga.removeAttribute('required');
                    // Clear price value when hidden
                    harga.value = '';
                    diskon.value = '';
                    const priceHidden = document.getElementById('price');
                    if (priceHidden) priceHidden.value = '';
                } else {
                    // Show price field for non-trial licenses
                    priceGroup.style.display = 'block';
                    discountGroup.style.display = 'block';
                    harga.setAttribute('required', 'required');
                }
            }

            if (trialGroup) {
                if (isTrial) {
                    // Show trial duration field for trial licenses
                    trialGroup.style.display = 'block';
                } else {
                    // Hide trial duration field for non-trial licenses
                    trialGroup.style.display = 'none';
                    trialDuration.value = '';
                }
            }
        }
    </script>
@endsection
