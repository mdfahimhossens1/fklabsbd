<?php
if (!function_exists('admin_field')) {
    function admin_field(array $f, $val): void
    {
        $n = $f['name']; $t = $f['type']; $help = $f['help'] ?? '';
        $half = !empty($f['half']) ? ' half' : '';
        $req = !empty($f['req']) ? ' <span class="req">*</span>' : '';
        if ($t === 'bool') {
            echo '<div class="field' . $half . '"><label class="switch"><input type="checkbox" name="' . e($n) . '" value="1"' . ((string)$val === '1' ? ' checked' : '') . '><span class="slider"></span><span class="switch-label">' . e($f['label']) . '</span></label>' . ($help ? '<small>' . e($help) . '</small>' : '') . '</div>';
            return;
        }
        echo '<div class="field' . $half . '"><label for="f_' . e($n) . '">' . e($f['label']) . $req . '</label>';
        switch ($t) {
            case 'textarea':
            case 'lines':
                echo '<textarea id="f_' . e($n) . '" name="' . e($n) . '" rows="' . (int)($f['rows'] ?? ($t === 'lines' ? 6 : 4)) . '"' . ($t === 'lines' ? ' class="mono" spellcheck="false"' : '') . '>' . e($val) . '</textarea>';
                break;
            case 'rich':
                echo '<textarea id="f_' . e($n) . '" name="' . e($n) . '" class="rich-src" hidden>' . e($val) . '</textarea><div class="rich-box"><div class="rich-editor" data-for="f_' . e($n) . '"></div></div>';
                break;
            case 'number':
                echo '<input type="number" id="f_' . e($n) . '" name="' . e($n) . '" value="' . e($val) . '">';
                break;
            case 'select':
                echo '<select id="f_' . e($n) . '" name="' . e($n) . '">';
                foreach ($f['options'] as $k => $lab) echo '<option value="' . e($k) . '"' . ((string)$val === (string)$k ? ' selected' : '') . '>' . e($lab) . '</option>';
                echo '</select>';
                break;
            case 'datetime':
                echo '<input type="datetime-local" id="f_' . e($n) . '" name="' . e($n) . '" value="' . e(date('Y-m-d\TH:i', strtotime((string)$val) ?: time())) . '">';
                break;
            case 'color':
                echo '<div class="color-row"><input type="color" value="' . e($val) . '" data-color-for="f_' . e($n) . '"><input type="text" id="f_' . e($n) . '" name="' . e($n) . '" value="' . e($val) . '" maxlength="7"></div>';
                break;
            case 'icon':
                echo '<div class="icon-row"><span class="icon-prev"><i class="' . e(icon_class((string)$val)) . '"></i></span><input type="text" id="f_' . e($n) . '" name="' . e($n) . '" value="' . e($val) . '" placeholder="fa-code  or  fab fa-laravel" data-icon-input></div>';
                if (!$help) $help = 'Font Awesome icon name, for example: fa-code, fa-rocket, fab fa-wordpress. Browse icons at fontawesome.com/icons';
                break;
            case 'image':
                $src = media_url($val);
                echo '<div class="img-field">';
                echo '<div class="img-prev">' . ($src ? '<img src="' . e($src) . '" alt="">' : '<span>No image</span>') . '</div><div class="img-ctrl">';
                echo '<input type="file" name="file_' . e($n) . '" accept="image/*" data-preview>';
                if ($src) echo '<label class="check"><input type="checkbox" name="remove_' . e($n) . '" value="1"> Remove current image</label>';
                echo '<details><summary>Use an existing image path or URL instead</summary><input type="text" name="url_' . e($n) . '" placeholder="uploads/2026/12/photo.jpg  or  https://…"></details>';
                echo '</div></div>';
                break;
            default:
                echo '<input type="' . ($t === 'url' ? 'text' : 'text') . '" id="f_' . e($n) . '" name="' . e($n) . '" value="' . e($val) . '"' . (!empty($f['req']) ? ' required' : '') . '>';
        }
        if ($help) echo '<small>' . e($help) . '</small>';
        echo '</div>';
    }
}
