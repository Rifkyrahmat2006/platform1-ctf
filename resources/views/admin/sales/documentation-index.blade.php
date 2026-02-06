@extends('template.admin.master')

@section('sidebar')
    @include('template.sidebar.admin.sales')
@endsection

@section('title')
    Daftar Dokumentasi Produk
@endsection

@section('headmeta')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        .badge-status {
            font-size: 0.78rem;
            padding: 0.4rem 0.6rem;
            border-radius: 6px;
            font-weight: 500;
        }

        .text-truncate-lg {
            max-width: 280px;
            display: inline-block;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        /* Hover pada baris tabel */
        #documentationTable tbody tr:hover {
            background: #f7faff;
            transition: .2s;
        }

        .btn-group-custom {
            display: flex;
            gap: 3px;
        }

        .btn-group-custom .btn {
            flex: 1;
            min-width: 35px;
        }
    </style>
@endsection

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-2">
        <h1 class="h3 mb-0 text-gray-800">Dokumentasi Produk</h1>

        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Dokumentasi</li>
        </ol>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-alt mr-2"></i>Daftar Dokumentasi
                    </h6>

                    <a class="btn btn-primary btn-sm" href="{{ route($route . '.create') }}">
                        <i class="fas fa-plus-circle mr-1"></i> Tambah Dokumen
                    </a>
                </div>

                <div class="card-body">

                    {{-- Flash Error --}}
                    @if ($message = Session::get('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Gagal!</strong> {{ $message }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    {{-- Flash Success --}}
                    @if ($message = Session::get('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', () => {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sukses!',
                                    text: '{{ $message }}',
                                    confirmButtonColor: '#28a745'
                                });
                            });
                        </script>
                    @endif

                    {{-- TABLE --}}
                    <div class="table-responsive">
                        <table class="table table-hover" id="documentationTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Produk</th>
                                    <th>Judul Dokumen</th>
                                    <th>Tipe</th>
                                    <th>File</th>
                                    <th>Ukuran</th>
                                    <th>Status</th>
                                    <th style="width: 100px; text-align: center;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($data as $doc)
                                    <tr>
                                        <td class="font-weight-bold text-primary">{{ $loop->iteration }}</td>

                                        <td>
                                            <span class="badge badge-light"
                                                style="background: #f0f0f0; color: #333; padding: 6px 10px;">
                                                {{ $doc->product->name ?? 'N/A' }}
                                            </span>
                                        </td>

                                        <td>
                                            <strong class="text-dark">{{ $doc->title }}</strong>
                                            @if ($doc->description)
                                                <br>
                                                <small class="text-truncate-lg text-muted" title="{{ $doc->description }}">
                                                    {{ Str::limit($doc->description, 50, '...') }}
                                                </small>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($doc->document_type)
                                                @switch($doc->document_type)
                                                    @case('pdf')
                                                        <a href="{{ route($route . '.view', $doc->id) }}" 
                                                           target="_blank" 
                                                           class="badge badge-danger" 
                                                           style="text-decoration: none; cursor: pointer;"
                                                           title="Klik untuk membuka PDF">
                                                            <i class="fas fa-file-pdf mr-1"></i>PDF
                                                        </a>
                                                    @break

                                                    @case('word')
                                                        <span class="badge badge-info">
                                                            <i class="fas fa-file-word mr-1"></i>Word
                                                        </span>
                                                    @break

                                                    @case('video')
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-video mr-1"></i>Video
                                                        </span>
                                                    @break

                                                    @case('image')
                                                        <a href="{{ route($route . '.view', $doc->id) }}" 
                                                           target="_blank" 
                                                           class="badge badge-primary" 
                                                           style="text-decoration: none; cursor: pointer;"
                                                           title="Klik untuk membuka gambar">
                                                            <i class="fas fa-image mr-1"></i>Image
                                                        </a>
                                                    @break

                                                    @default
                                                        <span class="badge badge-secondary">
                                                            <i class="fas fa-file mr-1"></i>{{ ucfirst($doc->document_type) }}
                                                        </span>
                                                @endswitch
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if(in_array($doc->document_type, ['pdf', 'image']))
                                                <a href="{{ route($route . '.view', $doc->id) }}" 
                                                   target="_blank" 
                                                   class="text-primary"
                                                   style="text-decoration: none;"
                                                   title="Klik untuk membuka file">
                                                    <small class="text-truncate-lg">
                                                        <i class="fas fa-external-link-alt mr-1" style="font-size: 0.7rem;"></i>
                                                        {{ Str::limit($doc->file_name, 25, '...') }}
                                                    </small>
                                                </a>
                                            @else
                                                <small class="text-truncate-lg" title="{{ $doc->file_name }}">
                                                    {{ Str::limit($doc->file_name, 25, '...') }}
                                                </small>
                                            @endif
                                        </td>

                                        <td>
                                            <small class="text-muted">
                                                {{ $doc->file_size ? number_format($doc->file_size / 1024 / 1024, 2) . ' MB' : '-' }}
                                            </small>
                                        </td>

                                        <td>
                                            @if ($doc->is_published)
                                                <span class="badge badge-success badge-status">
                                                    <i class="fas fa-check-circle mr-1"></i>Aktif
                                                </span>
                                            @else
                                                <span class="badge badge-secondary badge-status">
                                                    <i class="fas fa-times-circle mr-1"></i>Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="btn-group-custom">

                                                {{-- Download --}}
                                                <a href="{{ route($route . '.download', $doc->id) }}"
                                                    class="btn btn-sm btn-success" title="Download" data-toggle="tooltip">
                                                    <i class="fas fa-download"></i>
                                                </a>

                                                {{-- Edit --}}
                                                <a href="{{ route($route . '.edit', $doc->id) }}"
                                                    class="btn btn-sm btn-warning" title="Edit" data-toggle="tooltip">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                {{-- Hapus --}}
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="deleteDocumentation({{ $doc->id }}, '{{ $doc->title }}')"
                                                    title="Hapus" data-toggle="tooltip">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </div>
                                        </td>
                                    </tr>

                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                                <p class="mb-0"><strong>Belum ada dokumentasi</strong></p>
                                                <small>Mulai dengan menambahkan dokumentasi produk baru</small>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('footjs')
        <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function() {
                // Initialize DataTable
                $('#documentationTable').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
                    },
                    order: [
                        [0, 'desc']
                    ],
                    pageLength: 10,
                    columnDefs: [{
                            orderable: false,
                            targets: [7]
                        } // Disable sorting on Action column
                    ]
                });

                // Initialize Tooltips
                $('[data-toggle="tooltip"]').tooltip();
            });

            function deleteDocumentation(id, title) {
                Swal.fire({
                    title: 'Hapus Dokumen?',
                    text: `Yakin ingin menghapus dokumentasi "${title}"? Tindakan ini tidak dapat dibatalkan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then(res => {
                    if (res.isConfirmed) {
                        let form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/sales/documentation/${id}`;

                        let token = document.createElement('input');
                        token.type = 'hidden';
                        token.name = '_token';
                        token.value = '{{ csrf_token() }}';

                        let method = document.createElement('input');
                        method.type = 'hidden';
                        method.name = '_method';
                        method.value = 'DELETE';

                        form.appendChild(token);
                        form.appendChild(method);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        </script>
    @endsection
