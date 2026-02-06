@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.marketing')
@endsection

@section('title')
  Detail {{ $active }}
@endsection

@section('headmeta')
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <!-- GLightbox -->
  <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <style>
    .detail-label {
      font-weight: 600;
      color: #5a5c69;
      margin-bottom: 0.25rem;
    }
    .detail-value {
      margin-bottom: 1rem;
    }
    .file-card {
      border: 1px solid #e3e6f0;
      border-radius: 0.35rem;
      padding: 1rem;
      margin-bottom: 0.5rem;
      transition: all 0.2s;
      overflow: hidden;
    }
    .file-card:hover {
      background-color: #f8f9fc;
    }
    .file-card .file-name {
      word-break: break-word;
      overflow-wrap: break-word;
    }
    .file-card .file-link {
      word-break: break-all;
      overflow-wrap: break-word;
      font-size: 0.8rem;
    }
    .min-width-0 {
      min-width: 0;
    }
    .file-preview-image {
      max-width: 100%;
      max-height: 200px;
      border-radius: 0.25rem;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .file-preview-image:hover {
      transform: scale(1.02);
    }
    .file-preview-video {
      max-width: 100%;
      max-height: 200px;
      border-radius: 0.25rem;
      cursor: pointer;
    }
    .caption-box {
      background-color: #f8f9fc;
      border-left: 4px solid #1cc88a;
      padding: 1rem;
      border-radius: 0 0.35rem 0.35rem 0;
    }
    .publish-proof-image {
      max-height: 200px;
      border: 1px solid #e3e6f0;
      border-radius: 4px;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .publish-proof-image:hover {
      transform: scale(1.02);
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">Detail {{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('digital-marketing.index') }}">{{ $module }}</a></li>
      <li class="breadcrumb-item"><a href="{{ route($route . '.index') }}">{{ $active }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
  </div>

  <div class="row mb-4">
    {{-- Main Content --}}
    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-file-document mr-2"></i>{{ $data->title }}</h6>
          <div>
            <a href="{{ route($route . '.edit', ['id' => $data->id]) }}" class="btn btn-sm btn-warning"><i class="fas fa-pen mr-1"></i> Edit</a>
            <a href="{{ route($route . '.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
          </div>
        </div>
        <div class="card-body">
          {{-- Caption --}}
          @if($data->caption)
          <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <div class="detail-label mb-0">Caption</div>
              <button type="button" class="btn btn-sm btn-outline-success" id="copyCaption" data-toggle="tooltip" title="Copy to clipboard">
                <i class="fas fa-copy"></i>
              </button>
            </div>
            <div class="caption-box" id="captionText">
              {!! nl2br(e($data->caption)) !!}
            </div>
          </div>
          @endif

          {{-- Notes --}}
          @if($data->notes)
          <div class="mb-4">
            <div class="detail-label">Notes</div>
            <div class="detail-value">
              {!! nl2br(e($data->notes)) !!}
            </div>
          </div>
          @endif

          {{-- Files --}}
          @if($data->files->count() > 0)
          <div class="mb-4">
            <div class="detail-label mb-2">Files & Links</div>
            <div class="row">
              @foreach($data->files as $file)
                <div class="col-md-6 mb-3">
                  <div class="file-card">
                    @if($file->is_file)
                      @if($file->isImage)
                        <a href="{{ $file->fileUrl }}" class="glightbox" data-gallery="files-gallery">
                          <img src="{{ $file->fileUrl }}" alt="{{ $file->displayName }}" class="file-preview-image mb-2">
                        </a>
                      @elseif($file->isVideo)
                        <a href="{{ $file->fileUrl }}" class="glightbox" data-gallery="files-gallery">
                          <video class="file-preview-video mb-2" muted>
                            <source src="{{ $file->fileUrl }}" type="video/mp4">
                          </video>
                          <div class="text-center mb-2">
                            <span class="badge badge-success"><i class="fas fa-play mr-1"></i> Klik untuk putar</span>
                          </div>
                        </a>
                      @endif
                      <div class="d-flex align-items-center">
                        <i class="{{ $file->icon }} mr-2 flex-shrink-0" style="font-size: 1.5rem;"></i>
                        <div class="min-width-0">
                          <a href="{{ $file->fileUrl }}" target="_blank" class="font-weight-bold file-name">{{ $file->displayName }}</a>
                          <br><small class="text-muted">File</small>
                        </div>
                      </div>
                    @else
                      <div class="d-flex align-items-center">
                        <i class="{{ $file->icon }} mr-2 flex-shrink-0" style="font-size: 1.5rem;"></i>
                        <div class="min-width-0">
                          <a href="{{ $file->link }}" target="_blank" class="font-weight-bold file-name">{{ $file->displayName }}</a>
                          <br><small class="text-muted file-link">{{ $file->link }}</small>
                        </div>
                      </div>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Sidebar Info --}}
    <div class="col-lg-4">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-information mr-2"></i>Informasi</h6>
        </div>
        <div class="card-body">
          <div class="row">
            {{-- Left Column --}}
            <div class="col-6">
              <div class="mb-3">
                <div class="detail-label">Status</div>
                <span class="badge" style="font-size: 0.85rem; background-color: {{ $data->status->color ?? '#6c757d' }}; color: #fff;">{{ $data->status->name ?? '-' }}</span>
                @if($data->status && $data->status->name === 'Overdue' && $data->overdueDuration)
                  <div class="mt-1">
                    <small class="text-danger"><i class="fas fa-exclamation-circle mr-1"></i>Telat {{ $data->overdueDuration }}</small>
                  </div>
                @endif
              </div>

              <div class="mb-3">
                <div class="detail-label">Channel</div>
                <div class="detail-value">
                  @if($data->channel)
                    <span class="badge" style="background-color: {{ $data->channel->color ?? '#6c757d' }}; color: #fff;">{{ $data->channel->name }}</span>
                  @else
                    -
                  @endif
                </div>
              </div>

              <div class="mb-3">
                <div class="detail-label">Tipe Content</div>
                <div class="detail-value">
                  @if($data->type)
                    <span class="badge" style="background-color: {{ $data->type->color ?? '#6c757d' }}; color: #fff;">{{ $data->type->name }}</span>
                  @else
                    -
                  @endif
                </div>
              </div>

              <div class="mb-3">
                <div class="detail-label">Content Pillar</div>
                <div class="detail-value">
                  @if($data->pillar)
                    <span class="badge" style="background-color: {{ $data->pillar->color ?? '#6c757d' }}; color: #fff;">{{ $data->pillar->name }}</span>
                  @else
                    -
                  @endif
                </div>
              </div>
            </div>

            {{-- Right Column --}}
            <div class="col-6">
              <div class="mb-3">
                <div class="detail-label">Brand</div>
                <div class="detail-value">
                  @if($data->brand)
                    <span class="badge d-inline-flex align-items-center" style="background-color: {{ $data->brand->color ?? '#6c757d' }}; color: #fff;">
                      @if($data->brand->logoUrl)
                        <img src="{{ $data->brand->logoUrl }}" alt="" style="max-height: 25px; object-fit: contain; margin-right: 5px;">
                      @endif
                      {{ $data->brand->name }}
                    </span>
                  @else
                    -
                  @endif
                </div>
              </div>

              <div class="mb-3">
                <div class="detail-label">Rencana Tanggal Post</div>
                <div class="detail-value">
                  <i class="mdi mdi-calendar mr-1"></i> {{ $data->formattedPostDate }}
                </div>
              </div>

              <div class="mb-3">
                <div class="detail-label">Rencana Waktu Post</div>
                <div class="detail-value">
                  <i class="mdi mdi-clock mr-1"></i> {{ $data->formattedPostTime }}
                </div>
              </div>

              <div class="mb-3">
                <div class="detail-label">PIC</div>
                <div class="detail-value">
                  <i class="mdi mdi-account mr-1"></i> {{ $data->pic->name ?? '-' }}
                </div>
              </div>
            </div>
          </div>

          <hr>

          <div class="mb-3">
            <div class="detail-label">Dibuat oleh</div>
            <div class="detail-value">
              {{ $data->creator->name ?? '-' }}
              <br><small class="text-muted">{{ $data->created_at->format('d M Y H:i') }}</small>
            </div>
          </div>

          @if($data->updater)
          <div class="mb-3">
            <div class="detail-label">Terakhir diubah oleh</div>
            <div class="detail-value">
              {{ $data->updater->name ?? '-' }}
              <br><small class="text-muted">{{ $data->updated_at->format('d M Y H:i') }}</small>
            </div>
          </div>
          @endif
        </div>
      </div>

      {{-- Publish Proof Card (only show if status is Published and has proof) --}}
      @if($data->status && $data->status->name === 'Published' && ($data->publish_proof_file || $data->publish_proof_link || $data->publish_date))
      <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
          <h6 class="m-0 font-weight-bold"><i class="fas fa-check-circle mr-1"></i> Bukti Publish</h6>
        </div>
        <div class="card-body">
          @if($data->publish_date || $data->publish_time)
          <div class="row mb-3">
            <div class="col-md-6">
              <div class="detail-label">Tanggal Publish</div>
              <div class="detail-value">
                <i class="mdi mdi-calendar-check mr-1 text-success"></i> {{ $data->publish_date ? $data->publish_date->format('d M Y') : '-' }}
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-label">Waktu Publish</div>
              <div class="detail-value">
                <i class="mdi mdi-clock-check mr-1 text-success"></i> {{ $data->publish_time ? \Carbon\Carbon::parse($data->publish_time)->format('H:i') : '-' }}
              </div>
            </div>
          </div>
          @endif

          @if($data->publish_proof_file)
          <div class="mb-3">
            <div class="detail-label">Screenshot/Gambar</div>
            <div class="detail-value">
              <a href="{{ asset('storage/content-plans/publish-proofs/' . rawurlencode($data->publish_proof_file)) }}" class="glightbox" data-gallery="proof-gallery">
                <img src="{{ asset('storage/content-plans/publish-proofs/' . rawurlencode($data->publish_proof_file)) }}" alt="Publish Proof" class="publish-proof-image">
              </a>
            </div>
          </div>
          @endif

          @if($data->publish_proof_link)
          <div class="mb-0">
            <div class="detail-label">Link Post</div>
            <div class="detail-value">
              <a href="{{ $data->publish_proof_link }}" target="_blank" class="btn btn-sm btn-outline-success">
                <i class="fas fa-external-link-alt mr-1"></i> {{ $data->publish_proof_link }}
              </a>
            </div>
          </div>
          @endif
        </div>
      </div>
      @endif
    </div>
  </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script>
    // Initialize GLightbox for image and video preview
    var lightbox = GLightbox({
      selector: '.glightbox',
      touchNavigation: true,
      loop: true,
      autoplayVideos: true,
      descPosition: 'none'
    });

    // Copy caption to clipboard
    $('#copyCaption').on('click', function() {
      const captionText = $('#captionText').text().trim();
      
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(captionText).then(function() {
          // Change button icon temporarily
          const btn = $('#copyCaption');
          btn.html('<i class="fas fa-check"></i>');
          btn.removeClass('btn-outline-success').addClass('btn-success');
          
          setTimeout(function() {
            btn.html('<i class="fas fa-copy"></i>');
            btn.removeClass('btn-success').addClass('btn-outline-success');
          }, 2000);
        });
      } else {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = captionText;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        
        const btn = $('#copyCaption');
        btn.html('<i class="fas fa-check"></i>');
        btn.removeClass('btn-outline-success').addClass('btn-success');
        
        setTimeout(function() {
          btn.html('<i class="fas fa-copy"></i>');
          btn.removeClass('btn-success').addClass('btn-outline-success');
        }, 2000);
      }
    });
  </script>
@endsection
