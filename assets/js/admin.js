(function () {
    'use strict';
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    // mobile sidebar
    var burger = $('#burger'), side = $('#side');
    if (burger && side) {
        burger.addEventListener('click', function () { side.classList.toggle('open'); });
        document.addEventListener('click', function (e) { if (side.classList.contains('open') && !side.contains(e.target) && e.target !== burger && !burger.contains(e.target)) side.classList.remove('open'); });
    }

    // icon live preview
    $$('[data-icon-input]').forEach(function (inp) {
        var prev = inp.parentNode.querySelector('.icon-prev i');
        var upd = function () {
            var v = inp.value.replace(/[^a-z0-9\- ]/gi, '').trim();
            if (!v) v = 'fa-circle';
            prev.className = v.indexOf(' ') === -1 ? 'fas ' + v : v;
        };
        inp.addEventListener('input', upd);
    });

    // colour picker <-> text
    $$('[data-color-for]').forEach(function (c) {
        var t = document.getElementById(c.getAttribute('data-color-for'));
        c.addEventListener('input', function () { t.value = c.value; });
        t.addEventListener('input', function () { if (/^#[0-9a-f]{6}$/i.test(t.value)) c.value = t.value; });
    });

    // image preview
    $$('input[data-preview]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var f = inp.files && inp.files[0];
            if (!f) return;
            var box = inp.closest('.img-field').querySelector('.img-prev');
            box.innerHTML = '';
            var im = document.createElement('img');
            im.src = URL.createObjectURL(f);
            box.appendChild(im);
        });
    });

    // copy buttons
    $$('[data-copy]').forEach(function (b) {
        b.addEventListener('click', function () {
            var v = b.getAttribute('data-copy');
            (navigator.clipboard ? navigator.clipboard.writeText(v) : Promise.reject()).catch(function () {
                var t = document.createElement('textarea'); t.value = v; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove();
            });
            var i = b.querySelector('i'); if (i) { i.className = 'fas fa-check'; setTimeout(function () { i.className = 'fas fa-copy'; }, 1400); }
        });
    });

    // auto-hide success alerts
    setTimeout(function () { $$('.alert.ok').forEach(function (a) { a.style.transition = 'opacity .5s'; a.style.opacity = '0'; setTimeout(function () { a.remove(); }, 600); }); }, 5000);

    // rich text editors (Quill) – the plain textarea stays as a fallback if the CDN is blocked
    if (window.Quill) {
        $$('.rich-editor').forEach(function (el) {
            var src = document.getElementById(el.getAttribute('data-for'));
            var q = new Quill(el, {
                theme: 'snow',
                modules: {
                    toolbar: {
                        container: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'link', 'image'], ['clean']],
                        handlers: {
                            image: function () {
                                var inp = document.createElement('input'); inp.type = 'file'; inp.accept = 'image/*';
                                inp.onchange = function () {
                                    if (!inp.files[0]) return;
                                    var fd = new FormData(); fd.append('file', inp.files[0]);
                                    fetch(window.ADMIN.upload, { method: 'POST', body: fd, headers: { 'X-CSRF-Token': window.ADMIN.csrf } })
                                        .then(function (r) { return r.json(); })
                                        .then(function (j) { if (j.url) { var rg = q.getSelection(true); q.insertEmbed(rg.index, 'image', j.url); } else alert(j.error || 'Upload failed'); })
                                        .catch(function () { alert('Upload failed'); });
                                };
                                inp.click();
                            }
                        }
                    }
                }
            });
            q.root.innerHTML = src.value;
            var form = el.closest('form');
            form.addEventListener('submit', function () { src.value = q.root.innerHTML === '<p><br></p>' ? '' : q.root.innerHTML; });
        });
        $$('.rich-src').forEach(function (t) { t.hidden = true; });
    } else {
        $$('.rich-src').forEach(function (t) { t.hidden = false; t.rows = 12; });
        $$('.rich-box').forEach(function (b) { b.style.display = 'none'; });
    }
})();
