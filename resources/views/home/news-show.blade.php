@extends('template.home.master')

@section('keywords')
    {{ $data && $data->keywords ? str_replace(',', ', ', $data->keywords) . ', ' : '' }}
@endsection

@section('title')
    {{ $active }}
@endsection

@section('headmeta')
    <style>
        .social-platforms {
            background: #fafafa;
            padding: 12px 20px 2px;
            margin: 1.5rem 0 1rem;
        }

        .share-text {
            padding-right: 15px;
            display: inline-block;
            float: left;
            line-height: 40px;
            font-size: .8em;
            margin: 2px 0;
        }

        .social-platforms>.btn-social {
            clear: both;
            white-space: nowrap;
            font-size: 1em;
            display: inline-block;
            border-radius: 5px;
            margin: 2px;
            -webkit-transition: all .5s;
            -moz-transition: all .5s;
            transition: all .5s;
            overflow: hidden
        }

        .social-platforms>.btn-social:hover {
            opacity: 0.8;
        }

        .social-platforms>.btn-social:focus {
            opacity: 0.8;
        }

        .social-platforms>.btn-social>span,
        .btn-icon>i {
            float: left;
            padding: 9px;
            -webkit-transition: all .5s;
            -moz-transition: all .5s;
            transition: all .5s;
            line-height: 1em
        }

        .social-platforms>.btn-social>span {
            padding: 10px 20px;
            white-space: nowrap;
            color: #FFF;
            background: #b8b8b8
        }

        .social-platforms>.btn-social:focus>span {
            background: #9a9a9a
        }

        .btn-icon>i {
            border-radius: 5px 0 0 5px;
            position: relative;
            text-align: center;
            color: #fff;
            background: #212121
        }

        .btn-icon>i:after {
            content: "";
            border: 8px solid;
            border-color: transparent transparent transparent #222;
            position: absolute;
            top: 10px;
            right: -15px
        }

        .btn-icon:hover>i,
        .btn-icon:focus>i {
            color: #FFF
        }

        .btn-icon>span {
            border-radius: 0 5px 5px 0
        }

        /*Facebook*/
        .social-platforms>.btn-facebook:hover>i,
        .social-platforms>.btn-facebook:focus>i {
            color: #1877f2
        }

        .social-platforms>.btn-facebook>span {
            background: #1877f2
        }

        /*Link*/
        .social-platforms>.btn-raw-link:hover>i,
        .social-platforms>.btn-raw-link:focus>i {
            color: #fff
        }

        .social-platforms>.btn-raw-link>span {
            background: var(--color-primary)
        }

        /*Twitter*/
        .social-platforms>.btn-twitter:hover>i,
        .social-platforms>.btn-twitter:focus>i {
            color: #1D9BF0
        }

        .social-platforms>.btn-twitter>span {
            background: #1D9BF0
        }

        /*WhatsApp*/
        .social-platforms>.btn-whatsapp:hover>i,
        .social-platforms>.btn-whatsapp:focus>i {
            color: #1BD741
        }

        .social-platforms>.btn-whatsapp>span {
            background: #1BD741
        }
    </style>
@endsection

@section('content')
    <!-- Preview Mode Banner -->
    @if (isset($isPreview) && $isPreview)
        <div
            style="background: linear-gradient(135deg, {{ isset($isTempPreview) && $isTempPreview ? '#4e73df 0%, #224abe' : '#f6c23e 0%, #e9a825' }} 100%); color: #fff; padding: 15px 0; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); position: sticky; top: 0; z-index: 1000;">
            <div class="container">
                <i class="fas fa-eye" style="margin-right: 8px;"></i>
                <strong>PREVIEW MODE</strong> -
                @if (isset($isTempPreview) && $isTempPreview)
                    This is a preview of your article before saving.
                @else
                    This is a draft article preview. Only visible to authorized users (superadmin, admin, marketing).
                @endif
                @if ($data->is_draft == 1)
                    <span
                        style="margin-left: 15px; background: rgba(255,255,255,0.3); padding: 4px 12px; border-radius: 15px; font-size: 0.9em;">
                        <i class="fas fa-file-alt"></i>
                        {{ isset($isTempPreview) && $isTempPreview ? 'Unsaved Draft' : 'Draft' }}
                    </span>
                @endif
            </div>
        </div>
    @endif

    <!-- ======= Blog Single Section ======= -->
    <section class="blog" id="blog">
        <div class="container" data-aos="fade-up">
            @if ($data)
                <div class="row">

                    <div class="col-lg-12 entries">
                        <article class="entry entry-single">
                            @if (isset($isTempPreview) && $isTempPreview && isset($data->thumbnail))
                                <div class="entry-img">
                                    <img class="img-fluid" src="{{ $data->thumbnail }}" alt="">
                                </div>
                            @elseif($data->thumbnailPath)
                                <div class="entry-img">
                                    <img class="img-fluid" src="{{ asset($data->thumbnailPath) }}" alt="">
                                </div>
                            @endif
                            <h2 class="entry-title">
                                <h1 class="fs-2" href="blog-single.html">{{ $data->title }}</h1>
                            </h2>

                            <div class="entry-meta">
                                <ul>
                                    @if ($data->author)
                                        <li class="d-flex align-items-center"><i class="bi bi-person"></i>
                                            <a>{{ $data->author->name }}</a>
                                        </li>
                                    @endif
                                    <li class="d-flex align-items-center mt-2"><i class="bi bi-clock"></i> <a><time
                                                datetime="2020-01-01">{{ isset($isTempPreview) && $isTempPreview ? now()->format('d F Y') : ($data->published_at ? $data->publishedAtIdFull : $data->createdAtId) }}</time></a>
                                    </li>
                                </ul>
                            </div>

                            <div class="entry-content mt-5">
                                {!! $data->text !!}
                            </div>

                            <div class="social-platforms">
                                <div class="share-text">
                                    <i class="bi bi-share-fill me-2"></i>Bagikan:
                                </div>
                                @if (!isset($isTempPreview) || !$isTempPreview)
                                    @php
                                        $shareLinks = Share::page(
                                            route($route . '.show', ['slug' => $data->idSlug]),
                                            $data->title,
                                        )
                                            ->facebook()
                                            ->twitter()
                                            ->getRawLinks();
                                        $shareText =
                                            $data->title . ' ' . route($route . '.show', ['slug' => $data->idSlug]);
                                        $whatsAppText = rawurlencode($shareText);
                                    @endphp
                                    <a class="btn-social btn-icon btn-whatsapp"
                                        href="https://wa.me/?text={{ $whatsAppText }}"
                                        onclick="return !window.open(this.href, 'Whatsapp Share', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;"><i
                                            class="bi bi-whatsapp"></i><span>WhatsApp</span></a>

                                    <btn class="btn-social btn-icon btn-raw-link" data-clipboard-text="{{ $shareText }}"
                                        type="button"><i class="bi bi-link-45deg"></i><span>Tautan</span></button>
                                    @else
                                        <p class="text-muted"><small><i class="bi bi-info-circle"></i> Share buttons are
                                                disabled in preview mode</small></p>
                                @endif
                            </div>

                            <div class="entry-footer d-flex flex-column">
                                @if ($data->categories && (!isset($isTempPreview) || !$isTempPreview))
                                    <i class="bi bi-folder"></i>
                                    <ul class="cats ">
                                        <li>
                                            @foreach ($data->categories as $c)
                                                <a class="btn btn-sm btn-warning text-white mr-2 mb-3"
                                                    href="{{ route($route . '.index', ['cat' => $c->slug]) }}">{{ $c->name }}</a>
                                            @endforeach
                                        </li>
                                    </ul>
                                @endif

                                @if ($data->keywords && (!isset($isTempPreview) || !$isTempPreview))
                                    <i class="bi bi-tags"></i>
                                    <ul class="tags">
                                        <li>
                                            @foreach (explode(',', $data->keywords) as $k)
                                                <a class="btn btn-sm btn-success text-white mb-1 mr-2"
                                                    href="{{ route($route . '.tag', ['tag' => str_replace(' ', '-', $k)]) }}">{{ $k }}</a>
                                            @endforeach
                                        </li>
                                    </ul>
                                @elseif($data->keywords && isset($isTempPreview) && $isTempPreview)
                                    <i class="bi bi-tags"></i>
                                    <ul class="tags">
                                        <li>
                                            @foreach (explode(',', $data->keywords) as $k)
                                                <span
                                                    class="btn btn-sm btn-success text-white mb-1 mr-2">{{ $k }}</span>
                                            @endforeach
                                        </li>
                                    </ul>
                                @endif

                            </div>

                        </article><!-- End blog entry -->

                    </div><!-- End blog entries list -->

                </div>
            @endif

        </div>
    </section><!-- End Blog Single Section -->
@endsection

@section('footjs')
    <!-- Plugins and scripts required by this view-->

    <!-- Vendor JS Files -->
    <script src="{{ asset('vendor/clipboard.js/clipboard.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script>
        var clipboard = new ClipboardJS('.btn-raw-link');

        clipboard.on('success', function(e) {
            var target = e.trigger.getElementsByTagName("span")[0];
            const currentLabel = target.innerHTML;

            // Exit label update when already in progress
            if (target.innerHTML === 'Tersalin!') {
                return;
            }

            // Update button label
            target.innerHTML = 'Tersalin!';

            // Revert button label after 3 seconds
            setTimeout(function() {
                target.innerHTML = currentLabel;
            }, 3000)
        });
    </script>
@endsection
