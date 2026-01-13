<div class="modal fade" id="addVideoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">{{ __('Add Video') }}</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <!-- Video Type Radio -->
        <div class="form-group mb-3">
          <label class="d-block font-weight-bold">Video Type</label>

          <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" id="typeUpload" name="video_type" value="upload"
                   class="custom-control-input" checked>
            <label class="custom-control-label" for="typeUpload">Upload Video</label>
          </div>

          <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" id="typeUrl" name="video_type" value="url"
                   class="custom-control-input">
            <label class="custom-control-label" for="typeUrl">Video URL</label>
          </div>
        </div>

        <!-- Upload Video Section -->
        <div id="uploadVideoBox">

          <form id="video-dropzone" class="dropzone mt-2 mb-0" enctype="multipart/form-data">
            @csrf
            <div class="fallback"></div>
          </form>

          <p class="text-warning mt-2">Only .mp4 videos are allowed</p>
          <p class="em text-danger" id="err_vid"></p>

          <form action="{{ route('admin.course_management.lesson.store_video', ['id' => $lesson->id]) }}"
                method="POST" class="d-none" id="videoUploadForm">
            @csrf
            <input type="hidden" name="video_type" value="upload">
            <div id="video-original-name"></div>
            <div id="video-unique-name"></div>
            <div id="video-duration"></div>
          </form>

        </div>

        <!-- Video URL Section -->
        <div id="videoUrlBox" class="d-none">

          <form action="{{ route('admin.course_management.lesson.store_video', ['id' => $lesson->id]) }}"
                method="POST" id="videoUrlForm">
            @csrf
            <input type="hidden" name="video_type" value="url">

            <div class="form-group">
              <label>Video URL</label>
              <input type="url" name="video_url" class="form-control"
                     placeholder="https://youtube.com/xxxx">
            </div>
            <div class="form-group">
              <label>Start Time</label>
              <input type="datetime-local" name="start_time"
                    class="form-control" required>
            </div>
            <p class="text-muted">
              YouTube / Vimeo / Direct MP4 URL supported
            </p>

          </form>

        </div>

        <p class="em text-danger mt-2" id="err_video_content"></p>

      </div>

      <div class="modal-footer">
        <button class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
        <button class="btn btn-sm btn-primary" id="videoSubmitBtn">Save</button>
      </div>

    </div>
  </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
$(document).ready(function () {

  $('input[name="video_type"]').on('change', function () {

    if (this.value === 'upload') {
      $('#uploadVideoBox').removeClass('d-none');
      $('#videoUrlBox').addClass('d-none');
    } else {
      $('#uploadVideoBox').addClass('d-none');
      $('#videoUrlBox').removeClass('d-none');
    }

  });

  $('#videoSubmitBtn').on('click', function () {
    if ($('input[name="video_type"]:checked').val() === 'upload') {
      $('#videoUploadForm').submit();
    } else {
      $('#videoUrlForm').submit();
    }
  });

});
</script>
