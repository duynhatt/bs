@extends('admin.layout.AdminLayout')

@section('AdminContent')
    <div class="container-fluid" style="margin-top: 30px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <button class="btn btn-primary" data-toggle="modal" data-target="#modalAddVideo">
                <i class="fas fa-plus"></i> Thêm video
            </button>
            <button class="btn btn-outline-info" data-toggle="modal" data-target="#modalManageTags">
                <i class="fas fa-tags"></i> Quản lý tag
            </button>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.videos.index') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="font-weight-bold">Từ khóa</label>
                            <input type="text" name="keyword" class="form-control" value="{{ request('keyword') }}"
                                placeholder="Tiêu đề hoặc mô tả...">
                        </div>
                        <div class="col-md-3">
                            <label class="font-weight-bold">Tag</label>
                            <input type="text" name="tag" class="form-control" value="{{ request('tag') }}"
                                placeholder="Tên tag...">
                        </div>
                        <div class="col-md-3">
                            <label class="font-weight-bold">Trạng thái</label>
                            <select name="trang_thai" class="form-control">
                                <option value="">Tất cả</option>
                                <option value="1" {{ request('trang_thai') === '1' ? 'selected' : '' }}>Hiển thị</option>
                                <option value="0" {{ request('trang_thai') === '0' ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button class="btn btn-primary mr-2">Tìm</button>
                            <a href="{{ route('admin.videos.index') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered table-hover text-center">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Ảnh bìa</th>
                            <th>Tiêu đề</th>
                            <th>Tag</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($videos as $index => $video)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($video->cover_image)
                                        <img src="{{ asset('storage/' . $video->cover_image) }}" alt="{{ $video->title }}"
                                            style="max-width: 90px; border-radius: 6px;">
                                    @else
                                        <span class="text-muted">Chưa có ảnh</span>
                                    @endif
                                </td>
                                <td class="text-left">{{ $video->title }}</td>
                                <td class="text-left">
                                    @if ($video->tags->isNotEmpty())
                                        {{ $video->tags->pluck('name')->implode(', ') }}
                                    @else
                                        <span class="text-muted">Không có tag</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($video->status)
                                        <span class="badge badge-success">Hiển thị</span>
                                    @else
                                        <span class="badge badge-secondary">Ẩn</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning btn-edit" data-id="{{ $video->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-delete" data-id="{{ $video->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Chưa có video nào</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAddVideo">
        <div class="modal-dialog modal-lg">
            <form id="formAddVideo" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Thêm video</h5>
                        <button type="button" class="close" data-dismiss="modal">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Tiêu đề <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Mô tả</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>File video <span class="text-danger">*</span></label>
                            <input type="file" name="video_file" class="form-control-file" accept="video/mp4,video/webm,video/quicktime"
                                required>
                            <small class="text-muted">Hỗ trợ mp4, webm, mov - tối đa 50MB.</small>
                        </div>
                        <div class="form-group">
                            <label>Ảnh bìa</label>
                            <input type="file" name="cover_image" class="form-control-file" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label>Tags</label>
                            <select name="tag_ids[]" class="form-control" multiple size="6">
                                @foreach ($allTags as $tag)
                                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Chọn 1 hoặc nhiều tag có sẵn.</small>
                        </div>
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select name="status" class="form-control">
                                <option value="1" selected>Hiển thị</option>
                                <option value="0">Ẩn</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Lưu</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalEditVideo">
        <div class="modal-dialog modal-lg">
            <form id="formEditVideo" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Sửa video</h5>
                        <button type="button" class="close" data-dismiss="modal">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Tiêu đề <span class="text-danger">*</span></label>
                            <input type="text" id="edit_title" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Mô tả</label>
                            <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Thay video (nếu cần)</label>
                            <input type="file" name="video_file" class="form-control-file" accept="video/mp4,video/webm,video/quicktime">
                        </div>
                        <div class="form-group">
                            <label>Ảnh bìa hiện tại</label>
                            <div id="current_cover" class="mb-2 text-muted">Chưa có ảnh</div>
                            <input type="file" name="cover_image" class="form-control-file" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label>Tags</label>
                            <select id="edit_tag_ids" name="tag_ids[]" class="form-control" multiple size="6">
                                @foreach ($allTags as $tag)
                                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select id="edit_status" name="status" class="form-control">
                                <option value="1">Hiển thị</option>
                                <option value="0">Ẩn</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalManageTags">
        <div class="modal-dialog">
            <form id="formAddTag">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Quản lý tag video</h5>
                        <button type="button" class="close" data-dismiss="modal">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Tên tag mới</label>
                            <div class="input-group">
                                <input type="text" name="name" id="tag_name" class="form-control"
                                    placeholder="Nhập tên tag">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">Thêm</button>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div id="tagList">
                            @forelse($allTags as $tag)
                                <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2"
                                    data-tag-id="{{ $tag->id }}" data-tag-name="{{ $tag->name }}">
                                    <span>{{ $tag->name }}</span>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-tag"
                                        data-id="{{ $tag->id }}">
                                        Xóa
                                    </button>
                                </div>
                            @empty
                                <div class="text-muted" id="emptyTagNotice">Chưa có tag nào.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(function() {
            function ensureEmptyNotice() {
                if ($('#tagList [data-tag-id]').length === 0 && $('#emptyTagNotice').length === 0) {
                    $('#tagList').append('<div class="text-muted" id="emptyTagNotice">Chưa có tag nào.</div>');
                }
            }

            function appendTagToVideoSelects(tag) {
                const optionHtml = `<option value="${tag.id}">${tag.name}</option>`;
                $('#formAddVideo select[name="tag_ids[]"]').append(optionHtml);
                $('#edit_tag_ids').append(optionHtml);
            }

            function removeTagFromVideoSelects(id) {
                $('#formAddVideo select[name="tag_ids[]"] option[value="' + id + '"]').remove();
                $('#edit_tag_ids option[value="' + id + '"]').remove();
            }

            function appendTagToList(tag) {
                $('#emptyTagNotice').remove();
                $('#tagList').append(`
                    <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2"
                        data-tag-id="${tag.id}" data-tag-name="${tag.name}">
                        <span>${tag.name}</span>
                        <button type="button" class="btn btn-sm btn-danger btn-delete-tag" data-id="${tag.id}">
                            Xóa
                        </button>
                    </div>
                `);
            }

            $('#formAddVideo').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin.videos.store') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        toastr.success(res.message || 'Thêm video thành công');
                        $('#modalAddVideo').modal('hide');
                        setTimeout(() => location.reload(), 800);
                    },
                    error: function(xhr) {
                        const data = xhr.responseJSON || {};
                        if (data.errors) {
                            Object.values(data.errors).flat().forEach(msg => toastr.error(msg));
                            return;
                        }
                        toastr.error(data.message || 'Có lỗi xảy ra khi thêm video');
                    }
                });
            });

            $('.btn-edit').on('click', function() {
                const id = $(this).data('id');
                $.get("{{ url('admin/videos') }}/" + id + "/edit", function(res) {
                    if (!res.status) return toastr.error('Không tìm thấy video');
                    const video = res.data;
                    $('#edit_id').val(video.id);
                    $('#edit_title').val(video.title);
                    $('#edit_description').val(video.description || '');
                    $('#edit_status').val(video.status ? 1 : 0);
                    $('#edit_tag_ids option').prop('selected', false);
                    (res.tag_ids || []).forEach(function(tagId) {
                        $('#edit_tag_ids option[value="' + tagId + '"]').prop('selected', true);
                    });

                    if (video.cover_image) {
                        $('#current_cover').html(
                            `<img src="{{ asset('storage') }}/${video.cover_image}" style="max-width:120px;border-radius:6px;">`
                        );
                    } else {
                        $('#current_cover').html('<span class="text-muted">Chưa có ảnh</span>');
                    }

                    $('#modalEditVideo').modal('show');
                }).fail(function() {
                    toastr.error('Lỗi tải dữ liệu video');
                });
            });

            $('#formEditVideo').on('submit', function(e) {
                e.preventDefault();
                const id = $('#edit_id').val();
                const formData = new FormData(this);
                formData.append('_method', 'PUT');

                $.ajax({
                    url: "{{ url('admin/videos') }}/" + id,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        toastr.success(res.message || 'Cập nhật video thành công');
                        $('#modalEditVideo').modal('hide');
                        setTimeout(() => location.reload(), 800);
                    },
                    error: function(xhr) {
                        const data = xhr.responseJSON || {};
                        if (data.errors) {
                            Object.values(data.errors).flat().forEach(msg => toastr.error(msg));
                            return;
                        }
                        toastr.error(data.message || 'Có lỗi xảy ra khi cập nhật video');
                    }
                });
            });

            $('#formAddTag').on('submit', function(e) {
                e.preventDefault();
                const name = $('#tag_name').val().trim();

                if (!name) {
                    toastr.error('Vui lòng nhập tên tag');
                    return;
                }

                $.ajax({
                    url: "{{ route('admin.video-tags.store') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        name
                    },
                    success: function(res) {
                        toastr.success(res.message || 'Tạo tag thành công');
                        $('#tag_name').val('');
                        appendTagToList(res.data);
                        appendTagToVideoSelects(res.data);
                    },
                    error: function(xhr) {
                        const data = xhr.responseJSON || {};
                        if (data.errors) {
                            Object.values(data.errors).flat().forEach(msg => toastr.error(msg));
                            return;
                        }
                        toastr.error(data.message || 'Không thể tạo tag');
                    }
                });
            });

            $(document).on('click', '.btn-delete-tag', function() {
                const id = $(this).data('id');
                if (!confirm('Bạn có chắc muốn xóa tag này?')) return;

                $.ajax({
                    url: "{{ url('admin/video-tags') }}/" + id,
                    type: 'DELETE',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        toastr.success(res.message || 'Xóa tag thành công');
                        $('#tagList [data-tag-id="' + id + '"]').remove();
                        removeTagFromVideoSelects(id);
                        ensureEmptyNotice();
                    },
                    error: function(xhr) {
                        const data = xhr.responseJSON || {};
                        toastr.error(data.message || 'Không thể xóa tag');
                    }
                });
            });

            $('.btn-delete').on('click', function() {
                if (!confirm('Bạn có chắc muốn xóa video này?')) return;

                const id = $(this).data('id');
                $.ajax({
                    url: "{{ url('admin/videos') }}/" + id,
                    type: 'DELETE',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        toastr.success(res.message || 'Xóa video thành công');
                        setTimeout(() => location.reload(), 800);
                    },
                    error: function() {
                        toastr.error('Không thể xóa video');
                    }
                });
            });
        });
    </script>
@endsection
