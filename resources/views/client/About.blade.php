@include('client.layout.header')

<section class="video-hero py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="video-title mb-2">Kho Video FashionTee</h1>
                <p class="video-subtitle mb-0">
                    Khám phá các video mới nhất về sản phẩm, phối đồ và cảm hứng thời trang.
                </p>
            </div>
            <div class="col-lg-5 mt-3 mt-lg-0">
                <form method="GET" action="{{ route('videos.index') }}" class="video-search-form">
                    @if (!empty($tag))
                        <input type="hidden" name="tag" value="{{ $tag }}">
                    @endif
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" value="{{ $keyword ?? '' }}"
                            placeholder="Tìm theo tiêu đề hoặc mô tả...">
                        <button class="btn btn-success px-4" type="submit">Tìm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="mb-3">Bộ lọc tag</h5>
                    <a href="{{ route('videos.index', array_filter(['q' => $keyword])) }}"
                        class="tag-link d-block mb-2 {{ empty($tag) ? 'active' : '' }}">
                        Tất cả video
                    </a>
                    @foreach ($tags as $tagItem)
                        <a href="{{ route('videos.index', array_filter(['q' => $keyword, 'tag' => $tagItem->slug])) }}"
                            class="tag-link d-block mb-2 {{ ($tag ?? '') === $tagItem->slug ? 'active' : '' }}">
                            #{{ $tagItem->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <h4 class="mb-2 mb-md-0">Danh sách video</h4>
                <p class="text-muted mb-0">Tổng: {{ $videos->total() }} video</p>
            </div>

            <div class="row">
                @forelse($videos as $video)
                    <div class="col-md-6 col-xl-4 mb-4">
                        <div class="card video-card border-0 shadow-sm h-100">
                            <button type="button" class="video-cover-wrap video-open-btn"
                                data-video-src="{{ asset('storage/' . $video->video_path) }}"
                                data-video-title="{{ $video->title }}"
                                data-bs-toggle="modal" data-bs-target="#videoPlayerModal">
                                @if ($video->cover_image)
                                    <img src="{{ asset('storage/' . $video->cover_image) }}" class="video-cover"
                                        alt="{{ $video->title }}">
                                @else
                                    <div class="video-cover-placeholder">Chưa có ảnh bìa</div>
                                @endif
                                <span class="video-play-icon"><i class="fa fa-play"></i></span>
                            </button>

                            <div class="card-body d-flex flex-column">
                                <h6 class="video-item-title mb-2">{{ $video->title }}</h6>
                                <p class="text-muted small mb-3">
                                    {{ \Illuminate\Support\Str::limit($video->description, 90) }}
                                </p>

                                <div class="mb-3 video-tags">
                                    @foreach ($video->tags as $videoTag)
                                        <a href="{{ route('videos.index', array_filter(['q' => $keyword, 'tag' => $videoTag->slug])) }}"
                                            class="badge video-tag-badge">#{{ $videoTag->name }}</a>
                                    @endforeach
                                </div>

                                <div class="mt-auto">
                                    <button type="button" class="btn btn-outline-success btn-sm video-open-btn"
                                        data-video-src="{{ asset('storage/' . $video->video_path) }}"
                                        data-video-title="{{ $video->title }}"
                                        data-bs-toggle="modal" data-bs-target="#videoPlayerModal">
                                        Xem video
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 bg-light rounded-3">
                            <p class="text-muted mb-0">Chưa có video phù hợp với bộ lọc hiện tại.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $videos->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="videoPlayerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h5 class="modal-title" id="videoModalTitle">Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <video id="videoModalPlayer" controls autoplay class="video-modal-player">
                    Trình duyệt của bạn không hỗ trợ phát video.
                </video>
            </div>
        </div>
    </div>
</div>

<style>
    .video-hero {
        background: linear-gradient(120deg, #edf9f0 0%, #f8fbff 100%);
        border-bottom: 1px solid #e8f0ea;
    }

    .video-title {
        font-size: 36px;
        font-weight: 700;
        color: #1d3b2a;
    }

    .video-subtitle {
        color: #556a5e;
        font-size: 16px;
    }

    .video-search-form .form-control {
        border-radius: 12px 0 0 12px;
        border: 1px solid #cfe4d4;
    }

    .video-search-form .btn {
        border-radius: 0 12px 12px 0;
    }

    .tag-link {
        border: 1px solid #e6ece7;
        border-radius: 10px;
        padding: 8px 12px;
        text-decoration: none;
        color: #2e3f35;
        transition: all 0.2s ease;
    }

    .tag-link:hover {
        background: #f1f8f3;
        color: #1b5e20;
        border-color: #cfe4d4;
    }

    .tag-link.active {
        background: #eaf6ec;
        color: #155d2f;
        border-color: #b8dbbf;
        font-weight: 600;
    }

    .video-card {
        border-radius: 14px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .video-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    }

    .video-cover-wrap {
        position: relative;
        width: 100%;
        border: 0;
        padding: 0;
        height: 180px;
        background: #f1f5f2;
        cursor: pointer;
    }

    .video-cover {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-cover-wrap::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.35), transparent 55%);
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .video-cover-wrap:hover::after {
        opacity: 1;
    }

    .video-play-icon {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.65);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        z-index: 2;
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .video-cover-wrap:hover .video-play-icon {
        transform: translate(-50%, -50%) scale(1.08);
        background: rgba(22, 163, 74, 0.9);
    }

    .video-cover-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #88958d;
        font-size: 14px;
    }

    .video-item-title {
        min-height: 42px;
        font-weight: 600;
        color: #1f2937;
    }

    .video-tags {
        min-height: 48px;
    }

    .video-tag-badge {
        background: #f4f7f5;
        color: #4b5563;
        border: 1px solid #e3e9e5;
        margin-right: 5px;
        margin-bottom: 5px;
        text-decoration: none;
    }

    .video-modal-player {
        width: 100%;
        max-height: 75vh;
        background: #000;
    }
</style>

<script>
    (() => {
        const modal = document.getElementById('videoPlayerModal');
        const modalTitle = document.getElementById('videoModalTitle');
        const modalPlayer = document.getElementById('videoModalPlayer');

        if (!modal || !modalPlayer || !modalTitle) return;

        document.querySelectorAll('.video-open-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const src = btn.getAttribute('data-video-src');
                const title = btn.getAttribute('data-video-title') || 'Video';

                modalTitle.textContent = title;
                modalPlayer.innerHTML = `<source src="${src}" type="video/mp4">`;
                modalPlayer.load();
            });
        });

        modal.addEventListener('hidden.bs.modal', () => {
            modalPlayer.pause();
            modalPlayer.removeAttribute('src');
            modalPlayer.innerHTML = '';
        });
    })();
</script>

@include('client.layout.scripts')
@include('client.layout.footer')
