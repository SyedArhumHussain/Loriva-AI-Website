<?php
/**
 * Loriva AI — PHP render helpers shared by every page.
 *
 *   icon()          inline SVG line icons (24px grid, currentColor stroke)
 *   logo()          wordmark + teal waveform mark
 *   button()        ink pill buttons (filled / outline / ghost / light)
 *   sectionLabel()  small-caps teal label
 *   displayTitle()  serif headline; wrap the signature word in *asterisks* → teal italic
 *   proofPoint()    the signature metric formula (label → icon → number → caption)
 *   statCard()      proofPoint() inside a mist tilt card
 *   callFlow()      the 7-step call-flow section (works without JS as a static list)
 *   escalationDiagram()  SVG decision diagram (routine vs. hand-off)
 */

declare(strict_types=1);

/** Inline SVG icon. All paths are drawn on a 24×24 grid with a 1.75 stroke. */
function icon(string $name, int $size = 24, string $class = 'icon'): string
{
    static $paths = [
        'phone'      => '<path d="M5 4h3.5l1.8 4.5-2.3 1.4a11 11 0 0 0 6.1 6.1l1.4-2.3L20 15.5V19a1.5 1.5 0 0 1-1.6 1.5A16 16 0 0 1 3.5 5.6 1.5 1.5 0 0 1 5 4z"/>',
        'phone-in'   => '<path d="M5 4h3.5l1.8 4.5-2.3 1.4a11 11 0 0 0 6.1 6.1l1.4-2.3L20 15.5V19a1.5 1.5 0 0 1-1.6 1.5A16 16 0 0 1 3.5 5.6 1.5 1.5 0 0 1 5 4z"/><path d="M15 3v6h6M21 3l-6 6"/>',
        'calendar'   => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/><path d="m9 15 2 2 4-4"/>',
        'chat'       => '<path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-4.5 3.5V17h0A2.5 2.5 0 0 1 4 14.5z"/><path d="M8.5 9h7M8.5 12.5h4.5"/>',
        'bell'       => '<path d="M6 16V11a6 6 0 1 1 12 0v5l1.5 2h-15z"/><path d="M10 20.5a2 2 0 0 0 4 0"/>',
        'refresh'    => '<path d="M20 11a8 8 0 0 0-14.3-4.6L4 8"/><path d="M4 4v4h4"/><path d="M4 13a8 8 0 0 0 14.3 4.6L20 16"/><path d="M20 20v-4h-4"/>',
        'shield'     => '<path d="M12 3 4.5 6v5.5c0 4.5 3.1 8.2 7.5 9.5 4.4-1.3 7.5-5 7.5-9.5V6z"/><path d="m9 12 2 2 4-4"/>',
        'arrow-up'   => '<path d="M7 17 17 7M9 7h8v8"/>',
        'arrow-right'=> '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'bolt'       => '<path d="M13 3 5 13.5h6L10 21l8-10.5h-6z"/>',
        'clock'      => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'check'      => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'check-circle'=> '<circle cx="12" cy="12" r="8.5"/><path d="m8.5 12.2 2.4 2.4 4.7-4.8"/>',
        'tooth'      => '<path d="M12 6.2C10.2 4.6 6.5 3.8 5.3 6.5c-1 2.3.3 4.5.9 6.9.5 2 .6 6.6 2.5 6.6 1.6 0 1.4-4.5 3.3-4.5s1.7 4.5 3.3 4.5c1.9 0 2-4.6 2.5-6.6.6-2.4 1.9-4.6.9-6.9C17.5 3.8 13.8 4.6 12 6.2z"/>',
        'sparkle'    => '<path d="M12 3.5 13.8 10l6.2 2-6.2 2L12 20.5 10.2 14 4 12l6.2-2z"/><path d="M19 4v3M17.5 5.5h3"/>',
        'drop'       => '<path d="M12 3.5s6 6.4 6 10.5a6 6 0 0 1-12 0c0-4.1 6-10.5 6-10.5z"/><path d="M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5"/>',
        'activity'   => '<path d="M3 12h4l2.5-6 5 12 2.5-6h4"/>',
        'user'       => '<circle cx="12" cy="8" r="3.75"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/>',
        'users'      => '<circle cx="9" cy="8.5" r="3.25"/><path d="M3 19.5a6 6 0 0 1 12 0"/><path d="M15.5 5.5a3.25 3.25 0 0 1 0 6.3M17.5 14a6 6 0 0 1 3.5 5.5"/>',
        'wave'       => '<path d="M4 10v4M8 7v10M12 4v16M16 8v8M20 10.5v3"/>',
        'queue'      => '<path d="M8 6h12M8 12h12M8 18h12"/><circle cx="4" cy="6" r=".9"/><circle cx="4" cy="12" r=".9"/><circle cx="4" cy="18" r=".9"/>',
        'sms'        => '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M9 7.5h6M9 11h4"/><path d="M11 18.5h2"/>',
        'dashboard'  => '<rect x="3.5" y="4" width="17" height="16" rx="2.5"/><path d="M3.5 9h17M9 9v11"/><path d="M12 13h5M12 16.5h3"/>',
        'mic'        => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5.5 11a6.5 6.5 0 0 0 13 0M12 17.5V21"/>',
        'cpu'        => '<rect x="6.5" y="6.5" width="11" height="11" rx="2"/><path d="M10 10h4v4h-4zM9.5 3v3M14.5 3v3M9.5 18v3M14.5 18v3M3 9.5h3M3 14.5h3M18 9.5h3M18 14.5h3"/>',
        'database'   => '<ellipse cx="12" cy="6" rx="7" ry="2.75"/><path d="M5 6v12c0 1.5 3.1 2.75 7 2.75s7-1.25 7-2.75V6"/><path d="M5 12c0 1.5 3.1 2.75 7 2.75S19 13.5 19 12"/>',
        'speaker'    => '<path d="M4 9.5h3.5L12 5.5v13l-4.5-4H4z"/><path d="M15.5 9a4 4 0 0 1 0 6M18 6.5a7.5 7.5 0 0 1 0 11"/>',
        'route'      => '<circle cx="6" cy="18" r="2.25"/><circle cx="18" cy="6" r="2.25"/><path d="M8.2 18H16a3 3 0 0 0 0-6H8a3 3 0 0 1 0-6h7.8"/>',
        'mail'       => '<rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/><path d="m4 7 8 6 8-6"/>',
        'lock'       => '<rect x="5" y="10.5" width="14" height="10" rx="2.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/><path d="M12 14.5v2"/>',
        'key'        => '<circle cx="8" cy="15" r="4"/><path d="m11 12 8.5-8.5M16 6.5l2.5 2.5M14 8.5l2 2"/>',
        'file'       => '<path d="M7 3.5h7l4.5 4.5v12.5H7z"/><path d="M14 3.5V8h4.5M10 13h5M10 16.5h5"/>',
        'eye'        => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',
        'filter'     => '<path d="M4 5h16l-6 7.5V19l-4 1.5v-8z"/>',
        'trash-clock'=> '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12h4"/><path d="M4.5 4.5l2 2"/>',
        'handoff'    => '<path d="M3 13.5 7.5 9l3.5 2.5 3-2.5"/><path d="M21 10.5 16.5 15H11l-2-2"/><path d="m7.5 9 3-3.5h4L21 10.5"/><path d="M3 13.5 7 17.5"/>',
        'help'       => '<circle cx="12" cy="12" r="8.5"/><path d="M9.6 9.5a2.5 2.5 0 1 1 3.4 2.3c-.6.3-1 .8-1 1.5v.4"/><circle cx="12" cy="16.6" r=".6"/>',
        'pin'        => '<path d="M12 21s6.5-5.6 6.5-11a6.5 6.5 0 0 0-13 0c0 5.4 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'play'       => '<path d="M8 5.5v13l10.5-6.5z"/>',
        'pause'      => '<path d="M8 5.5v13M16 5.5v13"/>',
        'chevron-left'  => '<path d="m15 5-7 7 7 7"/>',
        'chevron-right' => '<path d="m9 5 7 7-7 7"/>',
        'chevron-down'  => '<path d="m5 9 7 7 7-7"/>',
        'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'      => '<path d="M6 6l12 12M18 6 6 18"/>',
        'quote'      => '<path d="M9.5 7C6.5 8 5 10.3 5 13.5V17h4.5v-4.5H7c0-2 .9-3.3 2.5-4M18.5 7c-3 1-4.5 3.3-4.5 6.5V17h4.5v-4.5H16c0-2 .9-3.3 2.5-4"/>',
        'server'     => '<rect x="4" y="4" width="16" height="7" rx="2"/><rect x="4" y="13" width="16" height="7" rx="2"/><path d="M7.5 7.5h.01M7.5 16.5h.01"/>',
        'plug'       => '<path d="M9 3v4.5M15 3v4.5M6.5 7.5h11V11a5.5 5.5 0 0 1-11 0zM12 16.5V21"/>',
        // Social (filled marks, drawn simply — not official logos)
        'linkedin'   => '<rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 10.5v6M8 7.6v.01M11.5 16.5v-3.5a2.5 2.5 0 0 1 5 0v3.5M11.5 10.5v6"/>',
        'x'          => '<path d="M4.5 4.5 19.5 19.5M19.5 4.5 13.6 10.4M10.4 13.6 4.5 19.5"/>',
        'youtube'    => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3z"/>',
    ];
    $inner = $paths[$name] ?? $paths['check'];
    return sprintf(
        '<svg class="%s" width="%d" height="%d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
        e($class), $size, $size, $inner
    );
}

/** Loriva AI wordmark (text only). $variant: 'ink' | 'light'. */
function logo(string $variant = 'ink'): string
{
    return '<span class="logo logo--' . e($variant) . '">Loriva AI</span>';
}

/**
 * Pill button / link.
 * $variant: 'primary' (filled ink) | 'secondary' (outlined ink) | 'ghost' | 'light' (white on dark)
 * $attrs:   extra HTML attributes, e.g. ['data-open-sample' => '', 'type' => 'button']
 */
function button(string $label, string $href = '', string $variant = 'primary', array $attrs = [], bool $arrow = false): string
{
    $class = 'btn btn--' . $variant . (isset($attrs['class']) ? ' ' . $attrs['class'] : '');
    unset($attrs['class']);
    $attrString = '';
    foreach ($attrs as $k => $v) {
        $attrString .= ' ' . e((string) $k) . ($v === '' ? '' : '="' . e((string) $v) . '"');
    }
    $inner = '<span class="btn__label">' . e($label) . '</span>'
        . ($arrow ? '<span class="btn__arrow">' . icon('arrow-right', 18) . '</span>' : '');
    if ($href === '') {
        $type = isset($attrs['type']) ? '' : ' type="button"';
        return '<button class="' . e($class) . '"' . $type . $attrString . '>' . $inner . '</button>';
    }
    return '<a class="' . e($class) . '" href="' . e(url($href)) . '"' . $attrString . '>' . $inner . '</a>';
}

/** Small-caps teal section label. */
function sectionLabel(string $text, string $tag = 'p'): string
{
    return '<' . $tag . ' class="label">' . e($text) . '</' . $tag . '>';
}

/**
 * Serif display headline. Wrap the signature word(s) in *asterisks*:
 *   displayTitle('Every patient call, *handled.*')
 */
function displayTitle(string $text, string $tag = 'h2', string $class = 'display', string $id = ''): string
{
    $html = preg_replace('/\*(.+?)\*/u', '<em class="signature">$1</em>', e($text));
    $idAttr = $id !== '' ? ' id="' . e($id) . '"' : '';
    return '<' . $tag . $idAttr . ' class="' . e($class) . '">' . $html . '</' . $tag . '>';
}

/**
 * Proof point: teal icon → big number (count-up) → small-caps label → caption.
 * $value may be "99.2%", "1.8s", "12,400+" or a placeholder like "[XX]%".
 * Count-up only runs for numeric values; thousands separators are preserved.
 */
function proofPoint(string $label, string $value, string $caption, string $iconName = 'arrow-up'): string
{
    $numeric = preg_match('/^([^\d\-]*)(-?\d{1,3}(?:,\d{3})+(?:\.\d+)?|-?\d+(?:\.\d+)?)(.*)$/', $value, $m) === 1;
    $valueHtml = $numeric
        ? '<span class="proof__value" data-count="' . e(str_replace(',', '', $m[2])) . '"'
            . (str_contains($m[2], ',') ? ' data-group="1"' : '')
            . ' data-prefix="' . e($m[1]) . '" data-suffix="' . e($m[3]) . '">' . e($value) . '</span>'
        : '<span class="proof__value proof__value--placeholder">' . e($value) . '</span>';
    return '<div class="proof">'
        . '<span class="proof__icon">' . icon($iconName, 20) . '</span>'
        . $valueHtml
        . '<p class="label">' . e($label) . '</p>'
        . '<p class="proof__caption">' . e($caption) . '</p>'
        . '</div>';
}

/** proofPoint() inside a mist card with 3D tilt. */
function statCard(string $label, string $value, string $caption, string $iconName = 'arrow-up'): string
{
    return '<article class="card card--mist tilt" data-tilt data-reveal>'
        . '<span class="tilt__glare" aria-hidden="true"></span>'
        . proofPoint($label, $value, $caption, $iconName)
        . '</article>';
}

/**
 * Call-flow section. Without JS it is an ordered list of cards; call-flow.js upgrades it
 * to a pinned 3D track on desktop or a drawn vertical timeline on smaller screens.
 */
function callFlow(array $steps, bool $expanded = false): string
{
    $count = count($steps);
    ob_start(); ?>
    <div class="flow" data-call-flow data-steps="<?= $count ?>">
      <div class="flow__stage">
        <svg class="flow__wave" viewBox="0 0 1200 200" preserveAspectRatio="none" aria-hidden="true" focusable="false">
          <defs>
            <linearGradient id="flowWaveGrad" x1="0" x2="1" y1="0" y2="0">
              <stop offset="0" stop-color="#0E8A72" stop-opacity=".15"/>
              <stop offset=".5" stop-color="#0E8A72"/>
              <stop offset="1" stop-color="#2DD4BF" stop-opacity=".5"/>
            </linearGradient>
          </defs>
          <path class="flow__wave-track" d="M0 100 C 100 40, 200 160, 300 100 S 500 40, 600 100 S 800 160, 900 100 S 1100 40, 1200 100"/>
          <path class="flow__wave-line" d="M0 100 C 100 40, 200 160, 300 100 S 500 40, 600 100 S 800 160, 900 100 S 1100 40, 1200 100"/>
        </svg>
        <ol class="flow__list">
          <?php foreach ($steps as $i => $step): $n = $i + 1; ?>
          <li class="flow__item">
            <article class="flow__card" tabindex="0" data-step="<?= $n ?>" aria-label="Step <?= $n ?> of <?= $count ?>: <?= e($step['title']) ?>">
              <div class="flow__card-top">
                <span class="flow__num" aria-hidden="true"><?= str_pad((string) $n, 2, '0', STR_PAD_LEFT) ?></span>
                <span class="icon-tile"><?= icon($step['icon']) ?></span>
              </div>
              <h3 class="flow__title"><?= e($step['title']) ?></h3>
              <p class="flow__desc"><?= e($step['text']) ?></p>
              <?php if ($expanded && !empty($step['detail'])): ?>
              <p class="flow__detail"><?= e($step['detail']) ?></p>
              <?php endif; ?>
            </article>
          </li>
          <?php endforeach; ?>
        </ol>
      </div>
      <p class="flow__progress" aria-hidden="true">
        <span class="label">Step</span>
        <span class="flow__progress-num"><span data-flow-current>1</span> / <?= $count ?></span>
        <span class="flow__progress-bar"><span data-flow-bar></span></span>
      </p>
    </div>
    <?php
    return (string) ob_get_clean();
}

/** Escalation decision diagram (SVG). Animated by main.js; fully readable static. */
function escalationDiagram(): string
{
    ob_start(); ?>
    <figure class="decision" data-decision>
      <svg viewBox="0 0 440 340" role="img" aria-labelledby="decisionTitle decisionDesc">
        <title id="decisionTitle">How Loriva AI routes a call</title>
        <desc id="decisionDesc">Every call starts with the caller's intent. Routine requests are handled by Loriva AI. Clinical, urgent or unclear requests are warmly transferred to clinic staff.</desc>
        <g class="decision__paths" fill="none">
          <path class="decision__path" d="M220 62 V112"/>
          <path class="decision__path decision__path--a" d="M220 160 C 220 200, 110 196, 110 236"/>
          <path class="decision__path decision__path--b" d="M220 160 C 220 200, 330 196, 330 236"/>
        </g>
        <g class="decision__node" transform="translate(140 18)">
          <rect width="160" height="44" rx="22"/>
          <text x="80" y="27">Caller intent</text>
        </g>
        <g class="decision__node decision__node--q" transform="translate(150 112)">
          <rect width="140" height="48" rx="24"/>
          <text x="70" y="29">Routine?</text>
        </g>
        <text class="decision__tag" x="128" y="196">Yes</text>
        <text class="decision__tag" x="370" y="182">Clinical, urgent</text>
        <text class="decision__tag" x="370" y="198">or unclear</text>
        <g class="decision__node decision__node--end" transform="translate(30 236)">
          <rect width="160" height="64" rx="20"/>
          <text x="80" y="29">Loriva AI handles</text>
          <text class="decision__sub" x="80" y="47">book · remind · answer</text>
        </g>
        <g class="decision__node decision__node--end decision__node--staff" transform="translate(250 236)">
          <rect width="160" height="64" rx="20"/>
          <text x="80" y="29">Warm transfer</text>
          <text class="decision__sub" x="80" y="47">to your staff, with context</text>
        </g>
        <circle class="decision__pulse" r="5" cx="220" cy="62"/>
      </svg>
    </figure>
    <?php
    return (string) ob_get_clean();
}
