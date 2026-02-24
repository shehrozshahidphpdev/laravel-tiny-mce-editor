<meta name="csrf-token" content="{{ csrf_token() }}">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.tiny.cloud/1/o2tn51z1a47anyadbsstx3m33i2o1dvfx3o0126wq0hysk3o/tinymce/8/tinymce.min.js"
    referrerpolicy="origin" crossorigin="anonymous"></script>

<script>
    tinymce.init({
        selector: '#myeditorinstance',
        height: 400,
        plugins: 'code table lists image link media paste',
        toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image media | code',

        // Image upload settings
        automatic_uploads: true,
        relative_urls: false,
        remove_script_host: false,
        convert_urls: false, // 🔥 IMPORTANT: Prevents URL conversion issues

        /* 🔥 IMAGE UPLOAD HANDLER - FIXED */
        images_upload_handler: function (blobInfo, progress) {
            return new Promise((resolve, reject) => {
                let formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());

                $.ajax({
                    url: '/editor/upload-image',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    xhr: function () {
                        let xhr = new XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function (e) {
                            if (e.lengthComputable) {
                                progress(e.loaded / e.total * 100);
                            }
                        });
                        return xhr;
                    },
                    success: function (response) {
                        console.log('✅ Upload Success:', response);

                        if (response.location) {
                            // Resolve with the image URL - this makes preview work
                            resolve(response.location);
                        } else {
                            reject('No location in response');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('❌ Upload Error:', {
                            status: xhr.status,
                            error: error,
                            response: xhr.responseText
                        });
                        reject('Image upload failed: ' + error);
                    }
                });
            });
        },

        /* 🔴 LIVE PREVIEW */
        setup: function (editor) {
            function updatePreview() {
                $('#preview-content').html(editor.getContent());
            }

            editor.on('keyup change NodeChange SetContent', updatePreview);
            editor.on('init', updatePreview);

            // Update preview after image is inserted
            editor.on('ExecCommand', function (e) {
                if (e.command === 'mceInsertContent' || e.command === 'mceUpdateImage') {
                    updatePreview();
                }
            });
        }
    });
</script>