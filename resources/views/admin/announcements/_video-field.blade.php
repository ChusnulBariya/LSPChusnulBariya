{{-- Video Pengumuman (Opsional) --}}
<div>
    <label for="video" class="block text-sm font-semibold text-[#1F2937] mb-1.5">
        Video Pengumuman <span class="text-xs font-normal text-[#64748B]">(Opsional)</span>
    </label>

    <input type="file" id="video" name="video" accept=".mp4,.mov,.webm,video/mp4,video/quicktime,video/webm"
           class="w-full text-sm border border-[#E5E7EB] rounded-lg px-4 py-2 text-[#1F2937] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#E8F5ED] file:text-[#087443] file:font-medium hover:file:bg-green-100 @error('video') border-red-500 @enderror" />
    <p class="text-xs text-[#64748B] mt-1.5">Format yang didukung: MP4, MOV, dan WebM. Maksimal ukuran file 100 MB.</p>
    <p id="announcement-video-error" class="hidden text-red-600 text-xs mt-1 font-medium"></p>
    @error('video')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror

    {{-- Preview Video Baru --}}
    <div id="announcement-video-preview-box" class="hidden mt-3 p-4 bg-[#F8FAF9] border border-[#E5E7EB] rounded-lg space-y-3">
        <video id="announcement-video-preview" controls preload="metadata" class="w-full max-h-72 rounded-lg bg-black"></video>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-[#64748B]">
            <p class="truncate">
                File dipilih: <span id="announcement-video-filename" class="font-semibold text-[#1F2937]"></span>
            </p>
            <button type="button" id="announcement-video-remove-btn"
                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium transition shrink-0">
                Hapus Video
            </button>
        </div>
    </div>

    {{-- Video Saat Ini (khusus halaman Edit) --}}
    @if(isset($announcement) && $announcement->video_path)
        <input type="hidden" id="remove_video" name="remove_video" value="0" />
        <div id="existing-announcement-video-box" class="mt-3 p-4 bg-[#F8FAF9] border border-[#E5E7EB] rounded-lg space-y-3">
            <video controls preload="metadata" class="w-full max-h-72 rounded-lg bg-black">
                <source src="{{ $announcement->video_url }}" type="{{ $announcement->video_mime_type }}">
                Browser Anda tidak mendukung pemutaran video HTML5.
            </video>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-[#64748B]">
                <p class="truncate">
                    Video saat ini: <span class="font-semibold text-[#1F2937]">{{ $announcement->video_filename }}</span>
                </p>
                <button type="button" id="remove-existing-video-btn"
                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium transition shrink-0">
                    Hapus Video
                </button>
            </div>
        </div>
        <p id="existing-video-removed-notice" class="hidden mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
            Video pengumuman akan dihapus saat Anda menekan <strong>Simpan Perubahan</strong>.
        </p>
    @endif
</div>

@push('scripts')
<script>
(function () {
    const videoInput = document.getElementById('video');
    const errorEl = document.getElementById('announcement-video-error');
    const previewBox = document.getElementById('announcement-video-preview-box');
    const previewVideo = document.getElementById('announcement-video-preview');
    const filenameEl = document.getElementById('announcement-video-filename');
    const removeNewBtn = document.getElementById('announcement-video-remove-btn');
    const removeExistingInput = document.getElementById('remove_video');
    const existingBox = document.getElementById('existing-announcement-video-box');
    const removeExistingBtn = document.getElementById('remove-existing-video-btn');
    const removedNotice = document.getElementById('existing-video-removed-notice');
    const MAX_BYTES = 100 * 1024 * 1024;
    let objectUrl = null;

    function resetNewPreview() {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
        previewVideo.removeAttribute('src');
        previewVideo.load();
        previewBox.classList.add('hidden');
        filenameEl.textContent = '';
    }

    function showError(msg) {
        errorEl.textContent = msg;
        errorEl.classList.remove('hidden');
    }

    function clearError() {
        errorEl.textContent = '';
        errorEl.classList.add('hidden');
    }

    videoInput.addEventListener('change', function () {
        clearError();
        const file = this.files[0];

        if (!file) {
            resetNewPreview();
            return;
        }

        const ext = file.name.split('.').pop().toLowerCase();
        const allowedExts = ['mp4', 'mov', 'webm'];
        const allowedMimes = ['video/mp4', 'video/quicktime', 'video/webm'];

        if (!allowedExts.includes(ext) && !allowedMimes.includes(file.type)) {
            this.value = '';
            resetNewPreview();
            showError('Format video tidak didukung. Gunakan format MP4, MOV, atau WebM.');
            return;
        }

        if (file.size > MAX_BYTES) {
            this.value = '';
            resetNewPreview();
            showError('Ukuran video melebihi batas maksimal 100 MB.');
            return;
        }

        resetNewPreview();
        objectUrl = URL.createObjectURL(file);
        previewVideo.src = objectUrl;
        filenameEl.textContent = file.name;
        previewBox.classList.remove('hidden');

        if (removeExistingInput) {
            removeExistingInput.value = '0';
        }
        if (removedNotice) {
            removedNotice.classList.add('hidden');
        }
        if (existingBox) {
            existingBox.classList.add('hidden');
        }
    });

    removeNewBtn.addEventListener('click', function () {
        videoInput.value = '';
        clearError();
        resetNewPreview();
        if (existingBox && removeExistingInput && removeExistingInput.value !== '1') {
            existingBox.classList.remove('hidden');
        }
    });

    if (removeExistingBtn && removeExistingInput) {
        removeExistingBtn.addEventListener('click', function () {
            removeExistingInput.value = '1';
            if (existingBox) {
                existingBox.classList.add('hidden');
            }
            if (removedNotice) {
                removedNotice.classList.remove('hidden');
            }
        });
    }
})();
</script>
@endpush
