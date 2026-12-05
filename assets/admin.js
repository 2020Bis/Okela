document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('input[type="file"]').forEach(function (input) {
    var preview = document.createElement('div');
    var objectUrls = [];

    preview.className = 'file-preview';
    preview.hidden = true;
    preview.setAttribute('aria-live', 'polite');
    input.insertAdjacentElement('afterend', preview);

    input.addEventListener('change', function () {
      objectUrls.forEach(function (url) {
        URL.revokeObjectURL(url);
      });
      objectUrls = [];
      preview.replaceChildren();

      var files = Array.prototype.slice.call(input.files || []);
      preview.hidden = files.length === 0;

      files.forEach(function (file) {
        var card = document.createElement('figure');
        var caption = document.createElement('figcaption');
        var isImage = file.type.indexOf('image/') === 0 || /\.(jpe?g|png|webp|gif)$/i.test(file.name);
        var isVideo = file.type.indexOf('video/') === 0 || /\.(mp4|webm)$/i.test(file.name);

        card.className = 'file-preview-item';

        if (isImage || isVideo) {
          var media = document.createElement(isVideo ? 'video' : 'img');
          var url = URL.createObjectURL(file);
          objectUrls.push(url);
          media.src = url;

          if (isVideo) {
            media.controls = true;
            media.preload = 'metadata';
            media.playsInline = true;
          } else {
            media.alt = file.name;
          }

          card.appendChild(media);
        }

        caption.textContent = file.name;
        card.appendChild(caption);
        preview.appendChild(card);
      });
    });
  });
});
