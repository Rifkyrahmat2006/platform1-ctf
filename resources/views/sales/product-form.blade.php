@extends('template.home.master')

@section('title')
	Beli {{ $product->name }}
@endsection

@section('headmeta')
	<style>
		.buy-hero {
			background: linear-gradient(135deg, rgba(var(--color-primary-rgb), 0.92), rgba(var(--color-primary-dark-rgb), 0.92));
			color: var(--color-white);
			margin-top: 40px;
			padding-top: 100px;
			padding-bottom: 80px;
			position: relative;
			overflow: hidden;
		}
		.buy-hero::before {
			content: '';
			position: absolute;
			top: -20%;
			left: -10%;
			width: 500px;
			height: 500px;
			background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
			border-radius: 50%;
		}
		.buy-hero .lead {
			max-width: 560px;
		}
		.back-link {
			display: inline-flex;
			align-items: center;
			gap: 0.35rem;
			font-weight: 500;
			color: var(--color-secondary);
			text-decoration: none;
			transition: color 0.2s ease;
		}
		.back-link:hover {
			color: var(--color-primary-dark);
		}
		.card-surface {
			background: var(--color-white);
			border-radius: 20px;
			padding: 1.75rem;
			box-shadow: 0 18px 45px rgba(16, 86, 82, 0.06);
			margin-bottom: 1.5rem;
		}
		.section-heading {
			font-weight: 600;
			font-size: 1.1rem;
			color: var(--color-secondary-dark);
			margin-bottom: 1.25rem;
		}
		.license-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
			gap: 1rem;
		}
		.license-card {
			border: 1.6px solid rgba(var(--color-secondary-light-rgb), 0.4);
			border-radius: 18px;
			padding: 1.25rem;
			display: block;
			height: 100%;
			cursor: pointer;
			transition: border 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
			background: var(--color-white);
		}
		.license-card:hover {
			border-color: rgba(var(--color-primary-rgb), 0.5);
			box-shadow: 0 18px 40px rgba(22, 182, 156, 0.15);
			transform: translateY(-4px);
		}
		.license-card.active {
			border-color: rgba(var(--color-primary-rgb), 0.9);
			box-shadow: 0 22px 55px rgba(22, 182, 156, 0.18);
			background: rgba(var(--color-primary-rgb), 0.02);
		}
		.license-card input[type="radio"] {
			display: none;
		}
		.license-name {
			font-weight: 600;
			color: var(--color-secondary-dark);
			margin-bottom: 0.35rem;
		}
		.license-meta {
			/* background-color: purple; */
			/* display: flex; */
			justify-content: space-between;
			align-items: center;
			margin-bottom: 0.75rem;
		}
		.badge-cycle {
			background: rgba(var(--color-primary-rgb), 0.14);
			/* background-color: #df1529; */
			color: var(--color-primary-dark);
			font-weight: 600;
			border-radius: 999px;
			padding: 0.35rem 0.75rem;
			font-size: 0.65rem;
		}
		.price-current {
			font-size: 1.5rem;
			font-weight: 700;
			color: var(--color-secondary-dark);
		}
		.price-old {
			font-size: 0.85rem;
			color: rgba(var(--color-secondary-rgb), 0.6);
			text-decoration: line-through;
		}
		.discount-chip {
			display: inline-flex;
			align-items: center;
			gap: 0.35rem;
			background: rgba(223, 21, 41, 0.08);
			color: #df1529;
			border-radius: 999px;
			padding: 0.25rem 0.6rem;
			font-size: 0.75rem;
			font-weight: 600;
		}
		.license-details {
			font-size: 0.8rem;
			color: rgba(var(--color-secondary-rgb), 0.8);
			display: grid;
			gap: 0.25rem;
		}
		.form-label {
			font-weight: 500;
			color: var(--color-secondary-dark);
		}
		.form-control,
		textarea.form-control {
			border-radius: 14px;
			border: 1.4px solid rgba(var(--color-secondary-light-rgb), 0.4);
			padding: 0.65rem 0.9rem;
		}
		.form-control:focus,
		textarea.form-control:focus {
			border-color: rgba(var(--color-primary-rgb), 0.6);
			box-shadow: 0 0 0 0.25rem rgba(var(--color-primary-rgb), 0.14);
		}
		.form-check-input {
			width: 1.1rem;
			height: 1.1rem;
			margin-top: 0.2rem;
		}
		.form-check-label a {
			color: var(--color-primary-dark);
			text-decoration: underline;
		}
		.required::after {
      		content: ' *';
      		color: #dc3545;
    	}
		.btn-submit {
			border-radius: 16px;
			padding: 0.8rem 1.4rem;
			width: 100%;
			font-weight: 600;
			border: none;
			background: linear-gradient(135deg, rgba(var(--color-primary-rgb), 1), rgba(var(--color-primary-dark-rgb), 1));
			color: var(--color-white);
			transition: transform 0.2s ease, box-shadow 0.2s ease;
		}
		.btn-submit:hover {
			transform: translateY(-2px);
			box-shadow: 0 18px 40px rgba(22, 182, 156, 0.3);
		}
		.summary-card {
			background: var(--color-white);
			border-radius: 22px;
			padding: 1.75rem;
			position: sticky;
			top: 100px;
			box-shadow: 0 18px 45px rgba(16, 86, 82, 0.08);
		}
		.summary-header small {
			text-transform: uppercase;
			letter-spacing: 0.08em;
			font-weight: 600;
			color: rgba(var(--color-secondary-rgb), 0.7);
		}
		.summary-header h5 {
			color: var(--color-secondary-dark);
			font-weight: 700;
			margin: 0.35rem 0;
		}
		.summary-meta {
			font-size: 0.85rem;
			color: rgba(var(--color-secondary-rgb), 0.75);
		}
		.summary-line {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 0.6rem 0;
			border-bottom: 1px solid rgba(var(--color-secondary-light-rgb), 0.25);
			font-size: 0.95rem;
			color: var(--color-secondary);
		}
		.summary-line.total {
			border-bottom: none;
			font-weight: 700;
			font-size: 1.05rem;
			color: var(--color-secondary-dark);
		}
		.info-box {
			border-radius: 16px;
			background: rgba(var(--color-primary-rgb), 0.12);
			padding: 1rem;
			font-size: 0.85rem;
			color: var(--color-secondary);
		}
		@media (max-width: 991.98px) {
			.summary-card {
				position: static;
			}
		}
	</style>
@endsection

@section('content')
	<section class="buy-hero">
		<div class="container" style="position: relative; z-index: 1;">
			<div class="row align-items-center">
				<div class="col-lg-8">
					<p class="text-uppercase small fw-semibold mb-2">Form Pemesanan</p>
					<h1 class="display-6 fw-bold mb-3">Pesan {{ $product->name }} sekarang</h1>
					<p class="text-light lead mb-0">Lengkapi detail di bawah ini untuk mendapatkan penawaran terbaik sesuai kebutuhan bisnis Anda.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="py-5">
		<div class="container">
			<div class="row g-4">
				<div class="col-lg-7">
					<a class="back-link mb-3" href="{{ route('homes.product-details', $product->slug) }}">
						<i class="fas fa-arrow-left"></i>
						<span>Kembali ke detail produk</span>
					</a>

					<form method="POST" action="{{ route('homes.product.order') }}" id="buyForm">
						@csrf
						@php
							$defaultLicenseId = old('license_id') ?? optional($licenses->first())->id;
						@endphp

						<div class="card-surface">
							<h5 class="section-heading">Pilih paket lisensi</h5>

							@if($licenses->isNotEmpty())
								<div class="license-grid">
									@foreach ($licenses as $license)
										@php
											$basePrice = $license->price;
											$discountRaw = $license->discount ?? 0; // meyimpan diskon(%)
											$discountValue = 0;
											if ($discountRaw) {
												$discountValue = round($basePrice * ($discountRaw / 100)); //menyimpan jumlah diskon(Rp)
											}
											$finalPrice = max($basePrice - $discountValue, 0);
											$billingLabel = match ($license->license_type_id) {
												2 => 'Langganan bulanan',
												3 => 'Langganan tahunan',
												4 => 'Lisensi berbasis penggunaan',
												default => 'Sekali bayar',
											};
											$discountLabel = $discountValue > 0
												? (number_format($discountRaw, 0, ',', '.') . '% off')
												: null;
										@endphp

										<label class="license-card {{ (string) $defaultLicenseId === (string) $license->id ? 'active' : '' }}">
											<input type="radio"
														 name="license_id"
														 value="{{ $license->id }}"
														 {{ (string) old('license_id', $defaultLicenseId) === (string) $license->id ? 'checked' : '' }}
														 data-price="{{ $finalPrice }}"
														 data-original="{{ $basePrice }}"
														 data-discount="{{ $discountValue }}"
														 data-discount-raw="{{ $discountRaw }}"
														 data-license-name="{{ e($license->licenseType->name ?? 'Lisensi') }}"
														 data-billing-label="{{ e($billingLabel) }}"
														 data-seat="{{ $license->seat_limit ?? '' }}"
														 data-usage="{{ $license->usage_limit ?? '' }}">

											<div class="license-name">{{ $license->licenseType->name ?? 'Lisensi' }}</div>
											<div class="license-meta">
												<span class="badge-cycle">{{ $billingLabel }}</span>
												<div class="text-end">
													@if($discountValue > 0)
														<div class="price-old">Rp {{ number_format($basePrice, 0, ',', '.') }}</div>
													@endif
													<div class="price-current">Rp {{ number_format($finalPrice, 0, ',', '.') }}</div>
												</div>
											</div>
											@if($discountValue > 0)
												<span class="discount-chip"><i class="fas fa-tag"></i> {{ $discountLabel }}</span>
											@endif
											<div class="license-details mt-3">
												@if($license->seat_limit)
													<span><i class="fas fa-users me-1"></i> Hingga {{ $license->seat_limit }} pengguna</span>
												@endif
												@if($license->usage_limit)
													<span><i class="fas fa-chart-line me-1"></i> Batas penggunaan {{ $license->usage_limit }}</span>
												@endif
												@if($license->description)
													<span>{!! Str::limit(strip_tags($license->description), 110) !!}</span>
												@endif
											</div>
										</label>
									@endforeach
								</div>

							<div class="mt-3 p-3 rounded" style="background: rgba(var(--color-secondary-light-rgb), 0.08); border-left: 3px solid var(--color-primary);">
								<p class="mb-1 small fw-semibold text-secondary-dark">
									<i class="fas fa-handshake me-1"></i> Butuh penawaran khusus?
								</p>
								<p class="mb-0 small text-muted">
									Kami menyediakan paket kustom sesuai kebutuhan bisnis Anda. 
									<a href="{{ route('homes.contact') }}" class="text-primary fw-semibold text-decoration-none">
										Hubungi tim kami <i class="fas fa-arrow-right ms-1" style="font-size: 0.75rem;"></i>
									</a>
								</p>
							</div>

								@error('license_id')
									<div class="invalid-feedback d-block mt-2">{{ $message }}</div>
								@enderror
							@else
								<div class="alert alert-warning mb-0">
									Tidak ada paket lisensi aktif untuk produk ini. Silakan hubungi tim kami untuk informasi lebih lanjut.
								</div>
							@endif
						</div>

						<div class="card-surface">
							<h5 class="section-heading">Informasi pelanggan</h5>
							<div class="row g-3">
								<div class="col-12">
									<label for="customer_name" class="form-label required">Nama lengkap</label>
									<input type="text" class="form-control @error('customer_name') is-invalid @enderror"
												 id="customer_name" name="customer_name"
												 value="{{ old('customer_name', auth()->user()->name ?? '') }}"
												 placeholder="Nama sesuai identitas" required>
									@error('customer_name')
										<div class="invalid-feedback">{{ $message }}</div>
									@enderror
								</div>
								<div class="col-12">
									<label for="customer_email" class="form-label required">Email</label>
									<input type="email" class="form-control @error('customer_email') is-invalid @enderror"
												 id="customer_email" name="customer_email"
												 value="{{ old('customer_email', auth()->user()->email ?? '') }}"
												 placeholder="alamat@email.com" required>
									@error('customer_email')
										<div class="invalid-feedback">{{ $message }}</div>
									@enderror
								</div>
								<div class="col-md-6">
									<label for="customer_phone" class="form-label required">Nomor telepon</label>
									<input type="tel" class="form-control @error('customer_phone') is-invalid @enderror"
												 id="customer_phone" name="customer_phone"
												 value="{{ old('customer_phone') }}"
												 placeholder="Contoh: 0812xxxxxxx">
									@error('customer_phone')
										<div class="invalid-feedback">{{ $message }}</div>
									@enderror
								</div>
								<div class="col-md-6">
									<label for="customer_company" class="form-label">Nama perusahaan</label>
									<input type="text" class="form-control @error('customer_company') is-invalid @enderror"
												 id="customer_company" name="customer_company"
												 value="{{ old('customer_company') }}"
												 placeholder="Opsional">
									@error('customer_company')
										<div class="invalid-feedback">{{ $message }}</div>
									@enderror
								</div>
							</div>
						</div>

						<div class="card-surface">
							<h5 class="section-heading">Catatan tambahan</h5>
							<label for="notes" class="form-label">Informasikan kebutuhan khusus (opsional)</label>
							<textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4"
												placeholder="Beritahu kami konteks penggunaan atau permintaan khusus">{{ old('notes') }}</textarea>
							@error('notes')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>

						<div class="card-surface">
							<div class="form-check">
								<input class="form-check-input @error('agree_terms') is-invalid @enderror" type="checkbox" value="1"
											 id="agree_terms" name="agree_terms" {{ old('agree_terms') ? 'checked' : '' }} required>
								<label class="form-check-label" for="agree_terms">
									Saya telah membaca dan menyetujui <a href="{{ route('homes.police-privacy') }}" target="_blank">syarat dan ketentuan</a>
									serta <a href="{{ route('homes.police-privacy') }}" target="_blank">kebijakan privasi</a> Digiyok.
								</label>
								@error('agree_terms')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>
						</div>

						<input type="hidden" name="product_id" value="{{ $product->id }}">

						<button type="submit" class="btn-submit" id="submitBtn">Konfirmasi dan kirim pesanan</button>
					</form>
				</div>

				<div class="col-lg-5">
					<div class="summary-card" id="orderSummary">
						<div class="summary-header mb-4">
							<small>Ringkasan pesanan</small>
							<h5>{{ $product->name }}</h5>
							<p class="summary-meta" id="summaryBillingCycle">Pilih lisensi terlebih dahulu</p>
						</div>

						<div class="mb-4">
							<p class="mb-1 text-muted small">Paket terpilih</p>
							<h6 class="fw-semibold" id="summaryLicenseName">-</h6>
							<ul class="list-unstyled small text-muted mt-2" id="summaryFeatures"></ul>
						</div>

						<div class="summary-line">
							<span>Harga normal</span>
							<span id="summaryBasePrice">Rp 0</span>
						</div>
						<div class="summary-line d-none" id="summaryDiscountRow">
							<span>Diskon</span>
							<span id="summaryDiscountValue" class="text-success">-Rp 0</span>
						</div>
						<div class="summary-line total">
							<span>Total bayar</span>
							<span id="summaryTotalPrice">Rp 0</span>
						</div>

						<div class="info-box mt-4">
							<strong class="d-block mb-1"><i class="fas fa-info-circle me-1"></i> Setelah formulir dikirim</strong>
							Anda akan menerima email berisi nomor pesanan dan langkah lanjutan dari tim Digiyok.
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection

@section('footjs')
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
	<script>
		function formatCurrency(value) {
			return new Intl.NumberFormat('id-ID', {
				style: 'currency',
				currency: 'IDR',
				minimumFractionDigits: 0,
				maximumFractionDigits: 0,
			}).format(Number(value || 0)).replace('IDR', 'Rp');
		}

		function updateSummary(radio) {
			const cards = document.querySelectorAll('.license-card');
			cards.forEach(card => card.classList.remove('active'));
			if (radio) {
				const selectedCard = radio.closest('.license-card');
				if (selectedCard) {
					selectedCard.classList.add('active');
				}
			}

			const basePrice = Number(radio?.dataset.original || 0);
			const totalPrice = Number(radio?.dataset.price || 0);
			const discountValue = Number(radio?.dataset.discount || 0);

			document.getElementById('summaryBasePrice').textContent = formatCurrency(basePrice);
			document.getElementById('summaryTotalPrice').textContent = formatCurrency(totalPrice);

			const discountRow = document.getElementById('summaryDiscountRow');
			const discountEl = document.getElementById('summaryDiscountValue');
			if (discountValue > 0) {
				discountRow.classList.remove('d-none');
				discountEl.textContent = '-' + formatCurrency(discountValue);
			} else {
				discountRow.classList.add('d-none');
			}

			document.getElementById('summaryLicenseName').textContent = radio?.dataset.licenseName || '-';
			document.getElementById('summaryBillingCycle').textContent = radio?.dataset.billingLabel || 'Pilih lisensi terlebih dahulu';

			const features = [];
			if (radio?.dataset.seat) {
				features.push(`<li><i class="fas fa-user-friends me-1"></i> Hingga ${radio.dataset.seat} pengguna</li>`);
			}
			if (radio?.dataset.usage) {
				features.push(`<li><i class="fas fa-chart-line me-1"></i> Limit penggunaan ${radio.dataset.usage}</li>`);
			}

			const featureList = document.getElementById('summaryFeatures');
			featureList.innerHTML = features.join('');
		}

		function initializeSelection() {
			const activeRadio = document.querySelector('input[name="license_id"]:checked');
			if (activeRadio) {
				updateSummary(activeRadio);
			} else {
				document.getElementById('summaryBasePrice').textContent = 'Rp 0';
				document.getElementById('summaryTotalPrice').textContent = 'Rp 0';
			}
		}

		document.addEventListener('DOMContentLoaded', () => {
			document.querySelectorAll('input[name="license_id"]').forEach(radio => {
				radio.addEventListener('change', () => updateSummary(radio));
			});

			initializeSelection();
		});

		document.getElementById('buyForm').addEventListener('submit', function (event) {
			const terms = document.getElementById('agree_terms');
			const selectedLicense = document.querySelector('input[name="license_id"]:checked');

			if (!terms.checked) {
				event.preventDefault();
				Swal.fire({
					icon: 'warning',
					title: 'Syarat & ketentuan',
					text: 'Anda perlu menyetujui syarat penggunaan sebelum melanjutkan.',
					confirmButtonColor: '#16b69c',
				});
				return;
			}

			if (!selectedLicense) {
				event.preventDefault();
				Swal.fire({
					icon: 'warning',
					title: 'Pilih paket',
					text: 'Silakan pilih salah satu paket lisensi terlebih dahulu.',
					confirmButtonColor: '#16b69c',
				});
				return;
			}

			const submitBtn = document.getElementById('submitBtn');
			submitBtn.disabled = true;
			submitBtn.textContent = 'Memproses pesanan...';
		});
	</script>

	@if(session('success'))
		<script>
			Swal.fire({
				icon: 'success',
				title: 'Berhasil',
				text: @json(session('success')),
				confirmButtonColor: '#16b69c',
			});
		</script>
	@endif

	@if(session('error'))
		<script>
			Swal.fire({
				icon: 'error',
				title: 'Gagal',
				text: @json(session('error')),
				confirmButtonColor: '#df1529',
			});
		</script>
	@endif
@endsection

