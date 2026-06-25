<?php

/**
 * Render settings fields based on type
 */
function render_settings_fields($fields = [], $group = 'general')
{
    if (empty($fields)) {
        return '<p class="text-muted text-center">No settings configured for this section.</p>';
    }

    $html = '<div class="row">';
    
    foreach ($fields as $field) {
        $key = $field['key'];
        $value = $field['value'] ?? '';
        $type = $field['type'] ?? 'text';
        $label = ucwords(str_replace(['site_', '_'], ['', ' '], $key));
        $placeholder = 'Enter ' . strtolower($label);
        
        $html .= '<div class="col-md-6 mb-3">';
        $html .= '<label for="' . $key . '" class="form-label fw-semibold">' . $label . '</label>';
        
        switch ($type) {
            case 'boolean':
                $checked = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                $html .= '<div class="form-check form-switch">';
                $html .= '<input type="hidden" name="' . $key . '" value="0">';
                $html .= '<input type="checkbox" class="form-check-input" id="' . $key . '" name="' . $key . '" value="1" ' . ($checked ? 'checked' : '') . '>';
                $html .= '</div>';
                break;
                
            case 'password':
                $html .= '<input type="password" class="form-control" id="' . $key . '" name="' . $key . '" value="' . htmlspecialchars($value) . '" placeholder="' . $placeholder . '">';
                $html .= '<small class="text-muted">Leave blank to keep current value.</small>';
                break;
                
            case 'email':
                $html .= '<input type="email" class="form-control" id="' . $key . '" name="' . $key . '" value="' . htmlspecialchars($value) . '" placeholder="' . $placeholder . '">';
                break;
                
            case 'url':
                $html .= '<input type="url" class="form-control" id="' . $key . '" name="' . $key . '" value="' . htmlspecialchars($value) . '" placeholder="' . $placeholder . '">';
                break;
                
            case 'number':
                $html .= '<input type="number" class="form-control" id="' . $key . '" name="' . $key . '" value="' . htmlspecialchars($value) . '" placeholder="' . $placeholder . '">';
                break;
                
            case 'textarea':
                $html .= '<textarea class="form-control" id="' . $key . '" name="' . $key . '" rows="3" placeholder="' . $placeholder . '">' . htmlspecialchars($value) . '</textarea>';
                break;
                
            case 'json':
                $jsonValue = is_array($value) ? json_encode($value) : $value;
                $html .= '<textarea class="form-control" id="' . $key . '" name="' . $key . '" rows="3" placeholder="' . $placeholder . '">' . htmlspecialchars($jsonValue) . '</textarea>';
                break;
                
            case 'color':
                $html .= '<div class="d-flex align-items-center">';
                $html .= '<input type="color" class="form-control form-control-color me-2" id="' . $key . '" name="' . $key . '" value="' . htmlspecialchars($value) . '" style="width:50px;height:38px;padding:3px;">';
                $html .= '<input type="text" class="form-control" id="' . $key . '_text" value="' . htmlspecialchars($value) . '" placeholder="#hexcolor" style="flex:1;">';
                $html .= '</div>';
                $html .= '<script>
                            document.getElementById("' . $key . '").addEventListener("input", function() {
                                document.getElementById("' . $key . '_text").value = this.value;
                            });
                            document.getElementById("' . $key . '_text").addEventListener("input", function() {
                                document.getElementById("' . $key . '").value = this.value;
                            });
                        </script>';
                break;
                
            default: // text
                $html .= '<input type="text" class="form-control" id="' . $key . '" name="' . $key . '" value="' . htmlspecialchars($value) . '" placeholder="' . $placeholder . '">';
                break;
        }
        
        $html .= '</div>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Get setting value by key
 */
function get_setting($key, $default = null)
{
    $settings = \Config\Services::settings();
    return $settings->get($key, $default);
}

/**
 * Set setting value
 */
function set_setting($key, $value)
{
    $settings = \Config\Services::settings();
    return $settings->set($key, $value);
}

/**
 * Format site name with tagline
 */
function site_name()
{
    $name = get_setting('site_name', 'Organization CMS');
    $tagline = get_setting('site_tagline', '');
    
    return $tagline ? $name . ' - ' . $tagline : $name;
}