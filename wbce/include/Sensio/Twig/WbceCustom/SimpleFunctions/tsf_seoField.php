<?php
/**
 * Twig function: seoField(field)
 *
 * How a title, description or keywords field of a backend form follows
 * wbSeoTool. Its config is the JSON setting 'seo_cfg'; without the module
 * there are no counters and the keywords field is always there, under the
 * form's own label.
 *
 *   seoField('title'), seoField('description')
 *       the character counter {min, optimum, max, remaining} — or null:
 *       module absent, or that counter switched off in the tool
 *       (include/CharCounter/CharCounter.js fills it)
 *   seoField('keywords')
 *       null — switched off in the tool: leave the field out (a field that
 *              is not posted is not saved either);
 *       ''   — shown, under the form's own label;
 *       else — shown, under the tool's own name for it (escaped: labels
 *              are printed raw)
 *
 * Usage (settings.twig, pages_settings.twig, pages_add.twig):
 *   {% set counter = seoField('title') %}
 *   {% if counter %} data-min="{{ counter.min }}" … {% endif %}
 *
 *   {% set kw = seoField('keywords') %}
 *   {% if kw is not null %}<label>{{ kw ?: L_('TEXT:KEYWORDS') }}</label> … {% endif %}
 *
 * The second argument replaces the stored seo_cfg (tests; null = module
 * absent).
 *
 * @since 1.7.0
 */
$oTwig->addFunction(new \Twig\TwigFunction('seoField',
    function (string $field, array|null|false $cfg = false): array|string|null {
        static $stored = false; // false = not looked up yet, null = module absent
        if ($cfg === false) {
            if ($stored === false) {
                $installed = (int) $GLOBALS['database']->fetchValue(
                    "SELECT COUNT(*) FROM `{TP}addons` WHERE `type` = 'module' AND `directory` = ?",
                    ['wbSeoTool']
                ) > 0;
                $json   = $installed ? json_decode((string) Settings::get('seo_cfg', ''), true) : null;
                $stored = is_array($json) ? $json : null;
            }
            $cfg = $stored;
        }

        if ($field === 'keywords') {
            if ($cfg !== null && empty($cfg['keywordsConfig']['use'])) {
                return null;
            }
            $word = trim((string) ($cfg['keywordsConfig']['wordReplace'] ?? ''));
            return ($word !== '' && strcasecmp($word, 'keywords') !== 0) ? h($word) : '';
        }

        $key = ['title' => 'iTitleCount', 'description' => 'iDescriptionCount'][$field]
            ?? throw new InvalidArgumentException("seoField(): unknown field '{$field}'");
        $counter = $cfg[$key] ?? null;
        if (!is_array($counter) || empty($counter['use'])) {
            return null;
        }
        return [
            'min'       => (int) ($counter['minimum'] ?? 0),
            'optimum'   => (int) ($counter['optimum'] ?? 0),
            'max'       => (int) ($counter['maximum'] ?? 0),
            'remaining' => !empty($cfg['bUseRemainingChars']),
        ];
    }
));
