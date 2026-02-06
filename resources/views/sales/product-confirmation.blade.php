@extends('template.home.master')

@section('title')
	Konfirmasi Pesanan
@endsection

@section('headmeta')
	<style>
		.confirm-hero {
			background: linear-gradient(135deg, rgba(var(--color-primary-rgb), 0.95), rgba(var(--color-primary-dark-rgb), 0.9));
			color: var(--color-white);
			margin-top: 40px;
			padding-top: 100px;
			padding-bottom: 80px;
			position: relative;
			overflow: hidden;
		}
		.confirm-hero::before {
			content: '';
			position: absolute;
			top: -50%;
			right: -10%;
			width: 400px;
			height: 400px;
			background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
			border-radius: 50%;
		}
		.confirm-hero::after {
			content: '';
			position: absolute;
			bottom: -30%;
			left: -5%;
			width: 300px;
			height: 300px;
			background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
			border-radius: 50%;
		}
		.confirm-hero .icon-circle {
			width: 74px;
			height: 74px;
			border-radius: 50%;
			background: rgba(var(--color-white-rgb), 0.14);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 2rem;
			margin-bottom: 1rem;
			position: relative;
			z-index: 1;
		}
		.card-elevated {
			background: var(--color-white);
			border-radius: 20px;
			padding: 1.75rem;
			box-shadow: 0 18px 45px rgba(16, 86, 82, 0.1);
			margin-bottom: 1.5rem;
		}
		.order-number {
			font-family: 'Courier New', monospace;
			font-size: 1.35rem;
			letter-spacing: 0.08em;
			color: var(--color-secondary-dark);
		}
		.meta-line {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 0.6rem 0;
			border-bottom: 1px solid rgba(var(--color-secondary-light-rgb), 0.25);
			font-size: 0.95rem;
			color: var(--color-secondary);
		}
		.meta-line:last-child {
			border-bottom: none;
		}
		.meta-label {
			font-weight: 500;
		}
		.meta-value {
			font-weight: 600;
			color: var(--color-secondary-dark);
			text-align: right;
		}
		.badge-status {
			border-radius: 999px;
			padding: 0.35rem 0.75rem;
			font-weight: 600;
			text-transform: capitalize;
		}
		.summary-total {
			font-size: 1.1rem;
			font-weight: 700;
			color: var(--color-secondary-dark);
		}
		.next-steps {
			background: rgba(var(--color-primary-rgb), 0.12);
			border-radius: 16px;
			padding: 1.25rem 1.5rem;
			color: var(--color-secondary);
		}
		.next-steps li {
			margin-bottom: 0.75rem;
		}
		.support-card {
			position: sticky;
			top: 100px;
			background: var(--color-white);
			border-radius: 20px;
			padding: 1.75rem;
			box-shadow: 0 18px 45px rgba(16, 86, 82, 0.1);
		}
		.action-buttons .btn {
			border-radius: 16px;
			padding: 0.75rem 1.4rem;
			font-weight: 600;
			transition: all 0.3s ease;
		}
		@media (max-width: 991.98px) {
			.support-card {
				position: static;
				margin-top: 1rem;
			}
		}
	</style>
@endsection

@section('content')
	@php
		$license = $order->license;
		$product = $license?->product;
		$category = $product?->category;
		$licenseName = $license?->licenseType->name ?? 'Lisensi';
		$billingLabel = match ($license?->license_type_id) {
			2 => 'Langganan bulanan',
			3 => 'Langganan tahunan',
			4 => 'Lisensi berbasis penggunaan',
			default => 'Sekali bayar',
		};
		$subtotal = $order->subtotal ?? 0;
		$discount = $order->discount_amount ?? 0;
		$total = $order->total_amount ?? 0;
		$statusBadgeColor = $order->getStatusBadgeClass();
		$statusTextClass = $statusBadgeColor === 'warning' ? 'text-dark' : 'text-white';
	@endphp

	<section class="confirm-hero">
		<div class="container text-center" style="position: relative; z-index: 1;">
			<div class="icon-circle">
				<i class="fas fa-check"></i>
			</div>
			<h1 class="fw-bold mb-3">Pesanan diterima!</h1>
			<p class="text-light lead mb-4">Terima kasih, {{ $order->customer_name }}. Kami telah menerima detail pemesanan Anda dan segera memprosesnya.</p>
			<div class="d-inline-flex flex-column align-items-center gap-1">
				<span class="small text-uppercase fw-semibold opacity-75">Nomor pesanan</span>
				<span class="text-light order-number">{{ $order->order_number }}</span>
			</div>
		</div>
	</section>

	<section class="py-5">
		<div class="container">
			<div class="row g-4">
				<div class="col-lg-7">
					<div class="card-elevated">
						<h5 class="fw-semibold mb-3">Ringkasan pesanan</h5>
						<div class="meta-line">
							<span class="meta-label">Produk</span>
							<span class="meta-value">{{ $product->name ?? 'Produk tidak tersedia' }}</span>
						</div>
						<div class="meta-line">
							<span class="meta-label">Kategori</span>
							<span class="meta-value">{{ $category->name ?? '-' }}</span>
						</div>
						<div class="meta-line">
							<span class="meta-label">Paket lisensi</span>
							<span class="meta-value">{{ $licenseName }}</span>
						</div>
						<div class="meta-line">
							<span class="meta-label">Jenis penagihan</span>
							<span class="meta-value">{{ $billingLabel }}</span>
						</div>
						@if($license?->seat_limit || $license?->usage_limit)
							<div class="meta-line">
								<span class="meta-label">Kapasitas</span>
								<span class="meta-value">
									@if($license?->seat_limit)
										{{ $license->seat_limit }} pengguna
									@endif
									@if($license?->seat_limit && $license?->usage_limit)
										 &middot;
									@endif
									@if($license?->usage_limit)
										Limit {{ $license->usage_limit }}
									@endif
								</span>
							</div>
						@endif
						<div class="meta-line">
							<span class="meta-label">Tanggal dibuat</span>
							<span class="meta-value">{{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y \p\u\k\u H:i') }}</span>
						</div>
						<div class="meta-line">
							<span class="meta-label">Status pesanan</span>
							<span class="meta-value">
								<span class="badge badge-status bg-{{ $statusBadgeColor }} {{ $statusTextClass }}">{{ $order->getStatusLabel() }}</span>
							</span>
						</div>
					</div>

					<div class="card-elevated">
						<h5 class="fw-semibold mb-3">Detail pembayaran</h5>
						<div class="meta-line">
							<span class="meta-label">Subtotal</span>
							<span class="meta-value">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
						</div>
						@if($discount > 0)
							<div class="meta-line">
								<span class="meta-label">Diskon</span>
								<span class="meta-value text-success">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
							</div>
						@endif
						<div class="meta-line">
							<span class="meta-label">PPN</span>
							<span class="meta-value">Rp {{ number_format($order->tax_amount ?? 0, 0, ',', '.') }}</span>
						</div>
						<div class="meta-line">
							<span class="meta-label summary-total">Total dibayar</span>
							<span class="summary-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
						</div>
						@if($order->notes)
							<div class="mt-3 p-3 bg-light rounded-3">
								<strong>Catatan Anda:</strong>
								<p class="mb-0 text-muted">{{ $order->notes }}</p>
							</div>
						@endif
					</div>

					<div class="card-elevated">
						<h5 class="fw-semibold mb-3">Informasi pelanggan</h5>
						<div class="meta-line">
							<span class="meta-label">Nama</span>
							<span class="meta-value">{{ $order->customer_name }}</span>
						</div>
						<div class="meta-line">
							<span class="meta-label">Email</span>
							<span class="meta-value">{{ $order->customer_email }}</span>
						</div>
						<div class="meta-line">
							<span class="meta-label">Telepon</span>
							<span class="meta-value">{{ $order->customer_phone ?? '-' }}</span>
						</div>
						@if($order->customer_company)
							<div class="meta-line">
								<span class="meta-label">Perusahaan</span>
								<span class="meta-value">{{ $order->customer_company }}</span>
							</div>
						@endif
					</div>

					<div class="next-steps">
						<h6 class="fw-semibold mb-3">Langkah selanjutnya</h6>
						<ol class="mb-0 ps-3">
							<li>Tim kami akan menghubungi Anda maksimal 1x24 jam kerja untuk konfirmasi dan detail pembayaran.</li>
							<li>Cek email secara berkala, termasuk folder spam, untuk menerima invoice dan arahan resmi.</li>
							<li>Lakukan pembayaran sesuai instruksi agar aktivasi lisensi dapat diproses tepat waktu.</li>
							<li>Setelah pembayaran terkonfirmasi, kami akan mengaktifkan akses dan mengirimkan panduan penggunaan.</li>
						</ol>
					</div>

					<div class="action-buttons d-flex flex-wrap gap-3 mt-4">
						<a href="{{ route('homes.product-list') }}" class="btn btn-primary flex-grow-1"><i class="fas fa-shopping-bag me-2"></i>Jelajahi produk lain</a>
						<a href="{{ route('homes.index') }}" class="btn btn-outline-primary flex-grow-1"><i class="fas fa-home me-2"></i>Kembali ke beranda</a>
					</div>
				</div>

				<div class="col-lg-5">
					<div class="support-card">
						<h5 class="fw-semibold mb-3">Butuh bantuan?</h5>
						<p class="text-muted mb-4">Tim support kami siap membantu jika Anda memiliki pertanyaan mengenai pesanan, pembayaran, atau aktivasi produk.</p>
						<ul class="list-unstyled small text-muted mb-4">
							<li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i><a href="mailto:support@digiyok.com" class="text-decoration-none">support@digiyok.com</a></li>
							<li class="mb-2"><i class="fas fa-phone me-2 text-primary"></i><a href="tel:+6281234567890" class="text-decoration-none">+62 812-3456-7890</a></li>
							<li><i class="fas fa-clock me-2 text-primary"></i>Senin - Jumat, 09.00 - 18.00 WIB</li>
						</ul>
						<div class="bg-light rounded-3 p-3">
							<strong class="d-block mb-1">Tips keamanan</strong>
							<small>Kami tidak pernah meminta kata sandi atau kode OTP. Pastikan Anda hanya mengikuti instruksi yang dikirimkan dari domain <span class="fw-semibold">@digiyok.com</span>.</small>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection
