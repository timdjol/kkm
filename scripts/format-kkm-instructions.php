<?php
// Run from a private release directory with: php format-kkm-instructions.php /path/to/wordpress --apply
if (PHP_SAPI !== 'cli' || !isset($argv[1])) {
    exit(1);
}

require_once rtrim($argv[1], '/') . '/wp-load.php';

function kkm_instruction_list(array $items, bool $ordered, string $class = ''): array
{
    $tag = $ordered ? 'ol' : 'ul';
    $attrs = $ordered ? array('ordered' => true) : array();
    if ($class !== '') {
        $attrs['className'] = $class;
    }
    $html = get_comment_delimited_block_content('core/list', $attrs,
        "<$tag class=\"wp-block-list" . ($class ? " $class" : '') . '">'
        . implode('', array_map(static function ($item) {
            return get_comment_delimited_block_content('core/list-item', array(), "<li>$item</li>");
        }, $items))
        . "</$tag>");
    return parse_blocks($html)[0];
}

$post = get_page_by_path('rasshirenie-1s-kkm-online');
if (!$post || $post->post_status !== 'publish') {
    throw new RuntimeException('Published instruction page not found.');
}

$blocks = parse_blocks($post->post_content);
$converted = array('contents' => 0, 'steps' => 0, 'headings' => 0);
foreach ($blocks as &$block) {
    if ($block['blockName'] !== 'core/paragraph') {
        continue;
    }
    $lines = preg_split('/<br\s*\/?\s*>/i', $block['innerHTML']);
    $lines = array_map(static fn($line) => trim(html_entity_decode(wp_strip_all_tags($line), ENT_QUOTES | ENT_HTML5, 'UTF-8')), $lines);
    if (count($lines) === 7 && str_contains($lines[0], 'Описании версии расширения')
        && str_starts_with($lines[3], '3.1') && str_starts_with($lines[4], '3.2')) {
        foreach (array(0, 1, 2, 5, 6) as $index) {
            $lines[$index] = '<strong>' . esc_html(preg_replace('/^\d\s*[-–—]\s*/u', '', $lines[$index])) . '</strong>';
        }
        $sublist = kkm_instruction_list(array_map('esc_html', array_slice($lines, 3, 2)), false);
        $block = kkm_instruction_list(array($lines[0], $lines[1], $lines[2] . serialize_block($sublist), $lines[5], $lines[6]), true);
        $converted['contents']++;
    } elseif (count($lines) === 4 && str_starts_with($lines[0], '2.1 Перед обновлением')
        && str_starts_with($lines[3], '2.4 Выполнить синхронизацию')) {
        $steps = array_map(static fn($step) => esc_html(preg_replace('/^2\.\d+\s+/', '', $step)), $lines);
        $steps[0] = '<strong>' . $steps[0] . '</strong>';
        $block = kkm_instruction_list($steps, true, 'kkm-update-steps');
        $converted['steps']++;
    } elseif (count($lines) === 1 && str_contains($block['innerHTML'], '<strong>') && (preg_match('/^(ОГЛАВЛЕНИЕ|[1-5]\.?\s)/u', $lines[0])
        || preg_match('/^3\.[12]\s+[-–—]/u', $lines[0]))) {
        $level = preg_match('/^3\.[12]\s+/u', $lines[0]) ? 3 : 2;
        $attrs = $level === 3 ? array('level' => 3) : array();
        $heading = esc_html($lines[0]);
        $block = parse_blocks(get_comment_delimited_block_content('core/heading', $attrs,
            "<h$level class=\"wp-block-heading\">$heading</h$level>"))[0];
        $converted['headings']++;
    }
}
unset($block);

if ($converted['contents'] === 0 && $converted['steps'] === 0 && str_contains($post->post_content, 'kkm-update-steps')) {
    echo "Instruction already formatted.\n";
    exit(0);
}
if ($converted['contents'] !== 1 || $converted['steps'] !== 1 || $converted['headings'] < 4) {
    throw new RuntimeException('Unexpected instruction structure: ' . wp_json_encode($converted));
}
echo wp_json_encode($converted), PHP_EOL;

if (($argv[2] ?? '') === '--apply') {
    if (wp_parse_url(home_url(), PHP_URL_HOST) !== 'kkm.kg') {
        throw new RuntimeException('Production WordPress was not selected.');
    }
    $backup = fopen(__DIR__ . '/kkm-instruction-' . $post->ID . '.bak', 'xb');
    if (!$backup || fwrite($backup, $post->post_content) !== strlen($post->post_content) || !fclose($backup)) {
        throw new RuntimeException('Could not back up the original instruction.');
    }
    clean_post_cache($post->ID);
    $current = get_post($post->ID);
    if (!$current || $current->post_content !== $post->post_content) {
        throw new RuntimeException('Instruction changed during formatting.');
    }
    $result = wp_update_post(wp_slash(array('ID' => $post->ID, 'post_content' => serialize_blocks($blocks))), true);
    if (is_wp_error($result) || !$result) {
        throw new RuntimeException('Could not save the formatted instruction.');
    }
    echo "Instruction updated.\n";
}
