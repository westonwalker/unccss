<?php

function demo($preview, $code = null)
{
    if ($code === null) $code = $preview;
    echo '<div class="demo-block">';
    echo '<div class="demo-preview">' . $preview . '</div>';
    echo '<pre class="demo-code"><code>' . htmlspecialchars(trim($code)) . '</code></pre>';
    echo '</div>';
}

function snippet($code)
{
    echo '<div class="demo-block">';
    echo '<pre class="demo-code" style="border-radius: var(--radius-lg);"><code>' . htmlspecialchars(trim($code)) . '</code></pre>';
    echo '</div>';
}

function section_heading($id, $title, $desc = '')
{
    echo '<h2 id="' . $id . '" class="section-title">' . $title . '</h2>';
    if ($desc) echo '<p class="section-desc">' . $desc . '</p>';
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>unc.css — Docs</title>
    <link rel="stylesheet" href="unc.css">
    <link rel="stylesheet" href="unc-extend.css">
    <style>
        /* ── Demo blocks ── */
        .demo-block {
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: var(--space-6);
        }

        .demo-preview {
            padding: var(--space-6);
            background: #fff;
        }

        .demo-code {
            margin: 0;
            padding: var(--space-4) var(--space-5);
            background: var(--color-surface);
            border-top: 1px solid var(--color-border);
            font-family: ui-monospace, 'Cascadia Code', monospace;
            font-size: var(--text-sm);
            line-height: 1.6;
            overflow-x: auto;
            color: var(--color-text);
        }

        .demo-code code {
            font-family: inherit;
        }

        /* ── Docs nav ── */
        .docs-nav a {
            display: block;
            padding: var(--space-1) var(--space-3);
            font-size: var(--text-sm);
            color: var(--color-muted);
            text-decoration: none;
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .docs-nav a:hover {
            color: var(--color-text);
            background: var(--color-surface);
        }

        .nav-group {
            font-size: 0.65rem;
            font-weight: var(--font-semibold);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--color-muted);
            padding: var(--space-1) var(--space-3);
            margin-top: var(--space-5);
        }

        .nav-group:first-child {
            margin-top: 0;
        }

        /* ── Section headings ── */
        .section-title {
            font-size: var(--text-xl);
            font-weight: var(--font-bold);
            margin: 0 0 var(--space-2);
            padding-top: var(--space-10);
        }

        .section-divider {
            border: none;
            border-top: 1px solid var(--color-border);
            margin: var(--space-10) 0 0;
        }

        .section-desc {
            color: var(--color-muted);
            margin: 0 0 var(--space-6);
        }

        /* ── Hero button ── */
        .hero-btn {
            display: inline-flex;
            align-items: center;
            padding: var(--space-3) var(--space-8);
            background: var(--color-black);
            color: #fff;
            font-weight: var(--font-medium);
            font-size: var(--text-base);
            border-radius: var(--radius-md);
            text-decoration: none;
            transition: background var(--transition-fast);
        }


        /* ── Color swatches ── */
        .swatch-row {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            margin-bottom: var(--space-4);
        }

        .swatch-label {
            font-size: var(--text-sm);
            color: var(--color-text);
            font-weight: var(--font-medium);
            width: 90px;
            flex-shrink: 0;
        }

        .swatch-states {
            display: flex;
            gap: var(--space-2);
        }

        .swatch-box {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            border: 1px solid rgba(0, 0, 0, 0.06);
        }

        .swatch-state-label {
            font-size: 0.65rem;
            color: var(--color-muted);
            text-align: center;
            margin-top: var(--space-1);
        }

        .swatch-group {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* ── Spacing scale ── */
        .spacing-row {
            display: flex;
            align-items: center;
            gap: var(--space-4);
            margin-bottom: var(--space-3);
        }

        .spacing-name {
            font-size: var(--text-sm);
            font-family: ui-monospace, monospace;
            color: var(--color-muted);
            width: 80px;
            flex-shrink: 0;
        }

        .spacing-bar {
            background: var(--color-primary);
            height: 24px;
            border-radius: var(--radius-sm);
            opacity: 0.7;
        }

        .spacing-value {
            font-size: var(--text-sm);
            color: var(--color-muted);
        }

        /* ── Demo box helper ── */
        .box {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: var(--space-3) var(--space-4);
            font-size: var(--text-sm);
            color: var(--color-muted);
            text-align: center;
        }

        .box-filled {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: #fff;
        }

        .box-filled-2 {
            background: var(--color-secondary);
            border-color: var(--color-secondary);
            color: #fff;
        }

        .box-sm {
            padding: var(--space-2);
        }

        /* ── inline code ── */
        code {
            font-family: ui-monospace, monospace;
            font-size: 0.85em;
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-sm);
            padding: 0.1em 0.4em;
        }

        pre code {
            background: none;
            border: none;
            padding: 0;
            font-size: inherit;
        }

        @media (max-width: 767px) {
            aside.docs-nav {
                display: none;
            }
        }
    </style>
</head>

<body>


    <!-- ============================================================
     HERO
     ============================================================ -->

    <section style="height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; border-bottom: 1px solid var(--color-border);">
        <div>
            <h1 style="font-size: 3.5rem; font-weight: var(--font-bold); margin: 0 0 var(--space-4); line-height: 1.1;">
                unc.css
            </h1>
            <p style="font-size: var(--text-lg); color: var(--color-muted); margin: 0 0 var(--space-8); max-width: 34rem; line-height: 1.6;">
                A utility CSS library designed for simplicity, zero tooling, and easy extension.
            </p>
            <a href="#docs" class="hero-btn">Docs</a>
        </div>
    </section>


    <!-- ============================================================
     DOCS
     ============================================================ -->

    <div id="docs" class="flex">

        <!-- ── Sticky sidebar ── -->
        <aside class="docs-nav" style="width: 210px; min-width: 210px; position: sticky; top: 0; height: 100vh; overflow-y: auto; border-right: 1px solid var(--color-border); padding: var(--space-6) var(--space-2);">
            <h2 style="margin-top: 0px;">☕ unc.css</h2>
            <a href="https://github.com/westonwalker/unccss" target="_blank" style="display:flex; align-items:center; gap: var(--space-2); font-size: var(--text-xs); color: var(--color-muted); text-decoration: none; padding: var(--space-1) var(--space-3); margin-bottom: var(--space-2);">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577v-2.165c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0 1 12 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.63-5.37-12-12-12z" />
                </svg>
                Source code
            </a>
            <div class="nav-group">Getting Started</div>
            <a href="#install">Installation</a>

            <div class="nav-group">Tokens</div>
            <a href="#tokens-colors">Colors</a>
            <a href="#tokens-spacing">Spacing</a>
            <a href="#tokens-type">Typography</a>
            <a href="#tokens-radius">Radius</a>
            <a href="#tokens-shadows">Shadows</a>

            <div class="nav-group">Layout</div>
            <a href="#display">Display</a>
            <a href="#position">Position</a>
            <a href="#overflow">Overflow</a>

            <div class="nav-group">Flexbox</div>
            <a href="#flex-direction">Direction</a>
            <a href="#flex-justify">Justify</a>
            <a href="#flex-align">Align</a>
            <a href="#flex-grow">Grow &amp; Shrink</a>

            <div class="nav-group">Grid</div>
            <a href="#grid-cols">Columns</a>
            <a href="#grid-span">Spanning</a>
            <a href="#gap">Gap</a>

            <div class="nav-group">Spacing</div>
            <a href="#padding">Padding</a>
            <a href="#margin">Margin</a>

            <div class="nav-group">Width &amp; Height</div>
            <a href="#width">Width</a>
            <a href="#max-width">Max Width</a>

            <div class="nav-group">Typography</div>
            <a href="#text-size">Size</a>
            <a href="#font-weight">Weight</a>
            <a href="#text-align">Alignment</a>
            <a href="#text-style">Style &amp; Transform</a>
            <a href="#leading">Line Height</a>

            <div class="nav-group">Colors</div>
            <a href="#text-color">Text</a>
            <a href="#bg-color">Background</a>
            <a href="#border-color">Border Color</a>

            <div class="nav-group">Borders</div>
            <a href="#borders">Borders</a>
            <a href="#radius">Radius</a>

            <div class="nav-group">Effects</div>
            <a href="#shadows">Shadows</a>
            <a href="#opacity">Opacity</a>
            <a href="#transitions">Transitions</a>
            <a href="#cursor">Cursor</a>

            <div class="nav-group">States</div>
            <a href="#hover">Hover</a>
            <a href="#focus">Focus</a>
            <a href="#active">Active</a>

            <div class="nav-group">Responsive</div>
            <a href="#responsive">Breakpoints</a>

            <div class="nav-group">Extension</div>
            <a href="#extending">Extending</a>

        </aside>


        <!-- ── Main content ── -->
        <main style="flex: 1; min-width: 0; padding: 0 var(--space-10); max-width: 820px;">


            <!-- ══════════════════════════════════════════
             INSTALLATION
             ══════════════════════════════════════════ -->

            <?php section_heading('install', 'Installation') ?>
            <p class="section-desc">No build step, no tooling. Download 2 files from <a href="https://github.com/westonwalker/unccss" target="_blank">github.com/westonwalker/unccss</a> and add them as <code>&lt;link&gt;</code> tags.</p>

            <?php snippet('<link rel="stylesheet" href="unc.css">
<link rel="stylesheet" href="unc-extend.css">') ?>

            <p style="color: var(--color-muted); font-size: var(--text-sm);">Load <code>unc-extend.css</code> after <code>unc.css</code> so your overrides take effect.</p>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TOKENS — COLORS
             ══════════════════════════════════════════ -->

            <?php section_heading('tokens-colors', 'Colors', 'Semantic color tokens with built-in state variants. Override any token in unc-extend.css to retheme the entire library.') ?>

            <?php
            $colors = [
                'primary'    => ['#3b82f6', '#2563eb', '#1d4ed8', '#1e40af'],
                'secondary'  => ['#8b5cf6', '#7c3aed', '#6d28d9', '#5b21b6'],
                'muted'      => ['#6b7280', '#4b5563', '#374151', '#1f2937'],
                'surface'    => ['#f9fafb', '#f3f4f6', '#e5e7eb', '#d1d5db'],
                'background' => ['#ffffff', '#f9fafb', '#f3f4f6', '#e5e7eb'],
                'success'    => ['#22c55e', '#16a34a', '#15803d', '#166534'],
                'danger'     => ['#ef4444', '#dc2626', '#b91c1c', '#991b1b'],
                'warning'    => ['#eab308', '#ca8a04', '#a16207', '#854d0e'],
                'white'      => ['#ffffff', '#ffffff', '#ffffff', '#ffffff'],
                'black'      => ['#000000', '#000000', '#000000', '#000000'],
            ];
            $states = ['base', 'hover', 'focus', 'active'];
            ?>

            <div class="demo-block">
                <div class="demo-preview">
                    <?php foreach ($colors as $name => [$base, $hover, $focus, $active]): ?>
                        <div class="swatch-row">
                            <span class="swatch-label"><?= $name ?></span>
                            <div class="swatch-states">
                                <?php foreach ([[$base, 'base'], [$hover, 'hover'], [$focus, 'focus'], [$active, 'active']] as [$hex, $state]): ?>
                                    <div class="swatch-group">
                                        <div class="swatch-box" style="background: <?= $hex ?>"></div>
                                        <div class="swatch-state-label"><?= $state ?></div>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
                <pre class="demo-code"><code>/* In :root — unc.css */
--color-primary:        #3b82f6;
--color-primary-hover:  #2563eb;
--color-primary-focus:  #1d4ed8;
--color-primary-active: #1e40af;

/* Override an existing color in unc-extend.css */
:root {
  --color-primary:        #e11d48;
  --color-primary-hover:  #be123c;
  --color-primary-focus:  #9f1239;
  --color-primary-active: #881337;
}

/* Add a custom color in unc-extend.css */
:root {
  --color-brand:        #f97316;
  --color-brand-hover:  #ea6c0a;
  --color-brand-focus:  #c2540a;
  --color-brand-active: #9a3e06;
}

.bg-brand   { background-color: var(--color-brand); }
.text-brand { color: var(--color-brand); }

.bg-brand-hover:hover     { background-color: var(--color-brand-hover); }
.bg-brand-focus:focus     { background-color: var(--color-brand-focus); }
.bg-brand-active:active   { background-color: var(--color-brand-active); }</code></pre>
            </div>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TOKENS — SPACING
             ══════════════════════════════════════════ -->

            <?php section_heading('tokens-spacing', 'Spacing', 'A 0–10 spacing scale used across margin, padding, and gap utilities.') ?>

            <div class="demo-block">
                <div class="demo-preview">
                    <?php
                    $steps = [
                        0 => '0',
                        1 => '0.25rem',
                        2 => '0.5rem',
                        3 => '0.75rem',
                        4 => '1rem',
                        5 => '1.25rem',
                        6 => '1.5rem',
                        7 => '1.75rem',
                        8 => '2rem',
                        9 => '2.25rem',
                        10 => '2.5rem',
                    ];
                    foreach ($steps as $n => $val):
                        $width = $n === 0 ? 4 : $n * 20;
                    ?>
                        <div class="spacing-row">
                            <span class="spacing-name">--space-<?= $n ?></span>
                            <div class="spacing-bar" style="width: <?= $width ?>px;"></div>
                            <span class="spacing-value"><?= $val ?></span>
                        </div>
                    <?php endforeach ?>
                </div>
                <pre class="demo-code"><code>--space-0:  0;
--space-1:  0.25rem;   /*  4px */
--space-2:  0.5rem;    /*  8px */
--space-4:  1rem;      /* 16px */
--space-8:  2rem;      /* 32px */
--space-10: 2.5rem;    /* 40px */</code></pre>
            </div>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TOKENS — TYPOGRAPHY
             ══════════════════════════════════════════ -->

            <?php section_heading('tokens-type', 'Typography Tokens') ?>

            <div class="demo-block">
                <div class="demo-preview" style="display: flex; gap: var(--space-10);">
                    <div>
                        <p style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.07em; color: var(--color-muted); margin: 0 0 var(--space-3);">Font Sizes</p>
                        <?php foreach (['xs' => '0.75rem', 'sm' => '0.875rem', 'base' => '1rem', 'lg' => '1.125rem', 'xl' => '1.25rem', '2xl' => '1.5rem', '3xl' => '1.875rem', '4xl' => '2.25rem', '5xl' => '3rem', '6xl' => '3.75rem', '7xl' => '4.5rem'] as $name => $val): ?>
                            <div style="display: flex; align-items: baseline; gap: var(--space-3); margin-bottom: var(--space-2);">
                                <code style="width: 60px; flex-shrink: 0;"><?= $name ?></code>
                                <span style="font-size: <?= $val ?>; color: var(--color-text);">The quick brown fox</span>
                            </div>
                        <?php endforeach ?>
                    </div>
                    <div>
                        <p style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.07em; color: var(--color-muted); margin: 0 0 var(--space-3);">Font Weights</p>
                        <?php foreach (['normal' => 400, 'medium' => 500, 'semibold' => 600, 'bold' => 700, 'black' => 900] as $name => $val): ?>
                            <div style="display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-2);">
                                <code style="width: 80px; flex-shrink: 0;"><?= $name ?></code>
                                <span style="font-weight: <?= $val ?>; font-size: var(--text-lg);">Grumpy wizards</span>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
                <pre class="demo-code"><code>--text-xs:   0.75rem;    --font-normal:   400;
--text-sm:   0.875rem;   --font-medium:   500;
--text-base: 1rem;       --font-semibold: 600;
--text-lg:   1.125rem;   --font-bold:     700;
--text-xl:   1.25rem;
--text-2xl:  1.5rem;
--text-3xl:  1.875rem;
--text-4xl:  2.25rem;
--text-5xl:  3rem;
--text-6xl:  3.75rem;
--text-7xl:  4.5rem;</code></pre>
            </div>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TOKENS — RADIUS
             ══════════════════════════════════════════ -->

            <?php section_heading('tokens-radius', 'Radius') ?>

            <div class="demo-block">
                <div class="demo-preview">
                    <div style="display: flex; gap: var(--space-6); align-items: center;">
                        <?php foreach (['sm' => '0.125rem', 'md' => '0.375rem', 'lg' => '0.5rem', 'full' => '9999px'] as $name => $val): ?>
                            <div style="display: flex; flex-direction: column; align-items: center; gap: var(--space-2);">
                                <div style="width: 56px; height: 56px; background: var(--color-primary); opacity: 0.8; border-radius: <?= $val ?>;"></div>
                                <code><?= $name ?></code>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
                <pre class="demo-code"><code>--radius-sm:   0.125rem;
--radius-md:   0.375rem;
--radius-lg:   0.5rem;
--radius-full: 9999px;</code></pre>
            </div>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TOKENS — SHADOWS
             ══════════════════════════════════════════ -->

            <?php section_heading('tokens-shadows', 'Shadows') ?>

            <div class="demo-block">
                <div class="demo-preview">
                    <div style="display: flex; gap: var(--space-8); align-items: center;">
                        <?php
                        $token_shadows = [
                            'sm' => '0 1px 2px 0 rgb(0 0 0 / 0.05)',
                            'md' => '0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)',
                            'lg' => '0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)',
                            'xl' => '0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)',
                        ];
                        foreach ($token_shadows as $name => $val): ?>
                            <div style="display: flex; flex-direction: column; align-items: center; gap: var(--space-2);">
                                <div style="width: 64px; height: 64px; background: #fff; border-radius: var(--radius-md); box-shadow: <?= $val ?>;"></div>
                                <code><?= $name ?></code>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
                <pre class="demo-code"><code>--shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
--shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
--shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
--shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);</code></pre>
            </div>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             DISPLAY
             ══════════════════════════════════════════ -->

            <?php section_heading('display', 'Display') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-3);">
  <div><span class="box" style="display:inline-block; width:auto;">.block</span> — takes full width</div>
  <div>
    <span class="box" style="display:inline-block; width:auto; margin-right: 8px;">.inline-block</span>
    <span class="box" style="display:inline-block; width:auto;">.inline-block</span>
    — sits side by side
  </div>
  <div style="display: flex; gap: 8px;">
    <div class="box flex-1">.flex child 1</div>
    <div class="box flex-1">.flex child 2</div>
    <div class="box flex-1">.flex child 3</div>
  </div>
  <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
    <div class="box">.grid child 1</div>
    <div class="box">.grid child 2</div>
    <div class="box">.grid child 3</div>
  </div>
</div>',
                '<div class="block">...</div>
<span class="inline-block">...</span>
<div class="flex">...</div>
<div class="grid">...</div>
<div class="hidden">not rendered</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             POSITION
             ══════════════════════════════════════════ -->

            <?php section_heading('position', 'Position') ?>

            <?php demo(
                '<div class="relative box" style="height: 80px;">
  .relative — parent
  <div class="absolute box box-filled" style="top: 8px; right: 8px; width: auto; padding: 4px 10px; font-size: 0.75rem;">
    .absolute
  </div>
</div>',
                '<div class="relative">
  <div class="absolute top-0 right-0">pinned top-right</div>
</div>'
            ) ?>

            <p class="section-desc">Available: <code>.static</code> <code>.relative</code> <code>.absolute</code> <code>.fixed</code> <code>.sticky</code></p>
            <p class="section-desc">Inset helpers: <code>.inset-0</code> <code>.top-0</code> <code>.right-0</code> <code>.bottom-0</code> <code>.left-0</code></p>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             OVERFLOW
             ══════════════════════════════════════════ -->

            <?php section_heading('overflow', 'Overflow') ?>

            <?php demo(
                '<div class="overflow-hidden box" style="height: 60px; width: 200px;">
  This content is clipped when it overflows the container boundary and won\'t expand it.
</div>',
                '<div class="overflow-hidden">...</div>
<div class="overflow-auto">...</div>
<div class="overflow-x-auto">...</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             FLEX — DIRECTION
             ══════════════════════════════════════════ -->

            <?php section_heading('flex-direction', 'Flex Direction') ?>

            <?php demo(
                '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-6);">
  <div>
    <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 8px;">.flex .flex-row</p>
    <div class="flex flex-row gap-2">
      <div class="box box-sm flex-1">1</div>
      <div class="box box-sm flex-1">2</div>
      <div class="box box-sm flex-1">3</div>
    </div>
  </div>
  <div>
    <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 8px;">.flex .flex-col</p>
    <div class="flex flex-col gap-2">
      <div class="box box-sm">1</div>
      <div class="box box-sm">2</div>
      <div class="box box-sm">3</div>
    </div>
  </div>
</div>',
                '<div class="flex flex-row gap-4">...</div>
<div class="flex flex-col gap-2">...</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             FLEX — JUSTIFY
             ══════════════════════════════════════════ -->

            <?php section_heading('flex-justify', 'Flex Justify') ?>

            <?php
            $justifies = ['justify-start', 'justify-center', 'justify-end', 'justify-between'];
            $preview = '<div style="display: flex; flex-direction: column; gap: var(--space-3);">';
            foreach ($justifies as $cls) {
                $preview .= '<div>';
                $preview .= '<p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 4px;">.' . $cls . '</p>';
                $preview .= '<div class="flex ' . $cls . ' gap-2 box" style="padding: 8px;">';
                $preview .= '<div class="box box-filled box-sm" style="min-width:40px;">A</div>';
                $preview .= '<div class="box box-filled box-sm" style="min-width:40px;">B</div>';
                $preview .= '<div class="box box-filled box-sm" style="min-width:40px;">C</div>';
                $preview .= '</div></div>';
            }
            $preview .= '</div>';
            demo(
                $preview,
                '<div class="flex justify-start gap-2">...</div>
<div class="flex justify-center gap-2">...</div>
<div class="flex justify-end gap-2">...</div>
<div class="flex justify-between">...</div>
<div class="flex justify-around">...</div>
<div class="flex justify-evenly">...</div>'
            );
            ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             FLEX — ALIGN
             ══════════════════════════════════════════ -->

            <?php section_heading('flex-align', 'Flex Align') ?>

            <?php
            $aligns = ['items-start', 'items-center', 'items-end', 'items-stretch'];
            $preview = '<div style="display: flex; gap: var(--space-4);">';
            foreach ($aligns as $cls) {
                $preview .= '<div style="flex:1;">';
                $preview .= '<p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 4px;">.' . $cls . '</p>';
                $preview .= '<div class="flex ' . $cls . ' gap-1 box" style="height: 80px; padding: 6px; align-content: flex-start;">';
                $preview .= '<div class="box box-filled box-sm" style="width:28px;">A</div>';
                $preview .= '<div class="box box-filled box-sm" style="width:28px; height:40px;">B</div>';
                $preview .= '<div class="box box-filled box-sm" style="width:28px;">C</div>';
                $preview .= '</div></div>';
            }
            $preview .= '</div>';
            demo(
                $preview,
                '<div class="flex items-start">...</div>
<div class="flex items-center">...</div>
<div class="flex items-end">...</div>
<div class="flex items-stretch">...</div>'
            );
            ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             FLEX — GROW & SHRINK
             ══════════════════════════════════════════ -->

            <?php section_heading('flex-grow', 'Flex Grow &amp; Shrink') ?>

            <?php demo(
                '<div class="flex gap-2">
  <div class="box flex-none" style="min-width: 80px;">.flex-none</div>
  <div class="box flex-1">.flex-1 — grows to fill</div>
  <div class="box flex-none" style="min-width: 80px;">.flex-none</div>
</div>',
                '<div class="flex gap-2">
  <div class="flex-none">fixed width</div>
  <div class="flex-1">grows to fill remaining space</div>
  <div class="flex-none">fixed width</div>
</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             GRID — COLUMNS
             ══════════════════════════════════════════ -->

            <?php section_heading('grid-cols', 'Grid Columns') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-4);">
  <div>
    <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 6px;">.grid .grid-cols-2</p>
    <div class="grid grid-cols-2 gap-2">
      <div class="box">1</div><div class="box">2</div>
    </div>
  </div>
  <div>
    <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 6px;">.grid .grid-cols-3</p>
    <div class="grid grid-cols-3 gap-2">
      <div class="box">1</div><div class="box">2</div><div class="box">3</div>
    </div>
  </div>
  <div>
    <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 6px;">.grid .grid-cols-4</p>
    <div class="grid grid-cols-4 gap-2">
      <div class="box">1</div><div class="box">2</div><div class="box">3</div><div class="box">4</div>
    </div>
  </div>
</div>',
                '<div class="grid grid-cols-2 gap-4">...</div>
<div class="grid grid-cols-3 gap-4">...</div>
<div class="grid grid-cols-4 gap-4">...</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             GRID — SPANNING
             ══════════════════════════════════════════ -->

            <?php section_heading('grid-span', 'Column Spanning') ?>

            <?php demo(
                '<div class="grid grid-cols-4 gap-2">
  <div class="box col-span-2">.col-span-2</div>
  <div class="box">1</div>
  <div class="box">1</div>
  <div class="box col-span-full">.col-span-full</div>
  <div class="box">1</div>
  <div class="box col-span-3">.col-span-3</div>
</div>',
                '<div class="grid grid-cols-4 gap-4">
  <div class="col-span-2">spans 2</div>
  <div>1</div>
  <div>1</div>
  <div class="col-span-full">full width</div>
</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             GAP
             ══════════════════════════════════════════ -->

            <?php section_heading('gap', 'Gap') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-4);">
  ' . implode('', array_map(
                    fn($n) =>
                    '<div>
        <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 4px;">.gap-' . $n . '</p>
        <div class="flex gap-' . $n . '">
          <div class="box box-sm flex-1">A</div>
          <div class="box box-sm flex-1">B</div>
          <div class="box box-sm flex-1">C</div>
        </div>
      </div>',
                    [1, 2, 4, 6, 8]
                )) . '
</div>',
                '<div class="flex gap-2">...</div>
<div class="flex gap-4">...</div>
<div class="grid grid-cols-3 gap-6">...</div>
<div class="grid grid-cols-2 gap-x-4 gap-y-2">...</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             PADDING
             ══════════════════════════════════════════ -->

            <?php section_heading('padding', 'Padding') ?>

            <?php demo(
                '<div style="display: flex; gap: var(--space-4); flex-wrap: wrap; align-items: flex-start;">
  ' . implode('', array_map(
                    fn($n) =>
                    '<div>
        <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 4px;">.p-' . $n . '</p>
        <div class="p-' . $n . ' box" style="display:inline-block; width:auto;">
          <div style="background: var(--color-primary); opacity:0.5; width: 20px; height: 20px; border-radius: 2px;"></div>
        </div>
      </div>',
                    [1, 2, 3, 4, 6, 8]
                )) . '
</div>',
                '<div class="p-4">padding all sides</div>
<div class="px-6 py-3">horizontal + vertical</div>
<div class="pt-4 pb-2">top + bottom individually</div>
<div class="pl-4">left only</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             MARGIN
             ══════════════════════════════════════════ -->

            <?php section_heading('margin', 'Margin') ?>

            <?php demo(
                '<div class="box" style="display: inline-block;">
  <div class="box box-filled mx-auto" style="width: 120px; text-align:center;">.mx-auto</div>
</div>
<div style="margin-top: var(--space-4);">
  <div class="box box-sm mb-1" style="display:inline-block; width:auto;">.mb-1</div>
  <div class="box box-sm mb-4" style="display:inline-block; width:auto;">.mb-4</div>
  <div class="box box-sm" style="display:inline-block; width:auto;">next</div>
</div>',
                '<div class="mx-auto max-w-md">centered block</div>
<div class="mt-4 mb-8">vertical margin</div>
<div class="ml-auto">push right</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             WIDTH
             ══════════════════════════════════════════ -->

            <?php section_heading('width', 'Width') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-2);">
  ' . implode('', array_map(function ($item) {
                    [$cls, $style, $label] = $item;
                    return '<div>
        <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 3px;">.' . $cls . '</p>
        <div class="box ' . $cls . '" style="' . $style . ' padding: 6px 12px; text-align:left;">' . $label . '</div>
      </div>';
                }, [
                    ['w-full', '', '100% of parent'],
                    ['w-auto', '', 'shrinks to content'],
                ])) . '
</div>',
                '<div class="w-full">...</div>
<div class="w-auto">...</div>
<div class="w-fit">...</div>
<div class="w-screen">...</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             MAX-WIDTH
             ══════════════════════════════════════════ -->

            <?php section_heading('max-width', 'Max Width') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-2);">
  ' . implode('', array_map(function ($item) {
                    [$cls, $val] = $item;
                    return '<div style="display: flex; align-items: center; gap: var(--space-3);">
        <code style="width: 90px; flex-shrink:0;">' . $cls . '</code>
        <div class="box ' . $cls . ' w-full" style="padding: 4px 10px; font-size: var(--text-xs);">' . $val . '</div>
      </div>';
                }, [
                    ['max-w-xs',  '20rem / 320px'],
                    ['max-w-sm',  '24rem / 384px'],
                    ['max-w-md',  '28rem / 448px'],
                    ['max-w-lg',  '32rem / 512px'],
                    ['max-w-xl',  '36rem / 576px'],
                    ['max-w-2xl', '42rem / 672px'],
                    ['max-w-4xl', '56rem / 896px'],
                ])) . '
</div>',
                '<div class="max-w-md mx-auto">centered, max 28rem wide</div>
<div class="container">max 80rem, auto margins, padded</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TYPOGRAPHY — SIZE
             ══════════════════════════════════════════ -->

            <?php section_heading('text-size', 'Text Size') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-3);">
  ' . implode('', array_map(
                    function ($item) {
                        [$cls] = $item;
                        return '<div style="display: flex; align-items: baseline; gap: var(--space-4);">
        <code style="width: 70px; flex-shrink: 0; font-size: var(--text-xs);">' . $cls . '</code>
        <span class="' . $cls . '">The quick brown fox jumps</span>
      </div>';
                    },
                    [['text-xs', ''], ['text-sm', ''], ['text-base', ''], ['text-lg', ''], ['text-xl', ''], ['text-2xl', ''], ['text-3xl', ''], ['text-4xl', ''], ['text-5xl', ''], ['text-6xl', ''], ['text-7xl', '']]
                )) . '
</div>',
                '<p class="text-xs">Extra small</p>
<p class="text-sm">Small</p>
<p class="text-base">Base (default)</p>
<p class="text-lg">Large</p>
<p class="text-xl">X-Large</p>
<p class="text-2xl">2X-Large</p>
<p class="text-3xl">3X-Large</p>
<p class="text-4xl">4X-Large</p>
<p class="text-5xl">5X-Large</p>
<p class="text-6xl">6X-Large</p>
<p class="text-7xl">7X-Large</p>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TYPOGRAPHY — WEIGHT
             ══════════════════════════════════════════ -->

            <?php section_heading('font-weight', 'Font Weight') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-2);">
  ' . implode('', array_map(
                    function ($item) {
                        [$cls] = $item;
                        return '<div style="display: flex; align-items: center; gap: var(--space-4);">
        <code style="width: 100px; flex-shrink:0; font-size: var(--text-xs);">' . $cls . '</code>
        <span class="' . $cls . ' text-lg">Grumpy wizards make toxic brew</span>
      </div>';
                    },
                    [['font-normal'], ['font-medium'], ['font-semibold'], ['font-bold'], ['font-black']]
                )) . '
</div>',
                '<p class="font-normal">Normal 400</p>
<p class="font-medium">Medium 500</p>
<p class="font-semibold">Semibold 600</p>
<p class="font-bold">Bold 700</p>
<p class="font-black">Black 900</p>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TYPOGRAPHY — ALIGNMENT
             ══════════════════════════════════════════ -->

            <?php section_heading('text-align', 'Text Alignment') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-3);">
  ' . implode('', array_map(
                    fn($cls) =>
                    '<div class="box ' . $cls . '">' . $cls . ' — The quick brown fox jumps over the lazy dog.</div>',
                    ['text-left', 'text-center', 'text-right']
                )) . '
</div>',
                '<p class="text-left">Left aligned</p>
<p class="text-center">Centered</p>
<p class="text-right">Right aligned</p>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TYPOGRAPHY — STYLE & TRANSFORM
             ══════════════════════════════════════════ -->

            <?php section_heading('text-style', 'Style &amp; Transform') ?>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-2);">
  <div style="display:flex; gap:var(--space-4); align-items:center;"><code style="width:110px;font-size:var(--text-xs);">.italic</code> <span class="italic">Italic text</span></div>
  <div style="display:flex; gap:var(--space-4); align-items:center;"><code style="width:110px;font-size:var(--text-xs);">.uppercase</code> <span class="uppercase">uppercase text</span></div>
  <div style="display:flex; gap:var(--space-4); align-items:center;"><code style="width:110px;font-size:var(--text-xs);">.capitalize</code> <span class="capitalize">capitalized text</span></div>
  <div style="display:flex; gap:var(--space-4); align-items:center;"><code style="width:110px;font-size:var(--text-xs);">.underline</code> <span class="underline">Underlined text</span></div>
  <div style="display:flex; gap:var(--space-4); align-items:center;"><code style="width:110px;font-size:var(--text-xs);">.line-through</code> <span class="line-through">Strikethrough text</span></div>
  <div style="display:flex; gap:var(--space-4); align-items:center;"><code style="width:110px;font-size:var(--text-xs);">.truncate</code> <span class="truncate" style="max-width:160px;">This text will be truncated when too long</span></div>
</div>',
                '<p class="italic">Italic</p>
<p class="uppercase">uppercase</p>
<p class="capitalize">capitalize every word</p>
<p class="underline">underlined</p>
<p class="line-through">strikethrough</p>
<p class="truncate">truncated with ellipsis...</p>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TYPOGRAPHY — LINE HEIGHT
             ══════════════════════════════════════════ -->

            <?php section_heading('leading', 'Line Height') ?>

            <?php demo(
                '<div style="display: flex; gap: var(--space-6);">
  ' . implode('', array_map(
                    fn($cls) =>
                    '<div style="flex:1;">
        <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 4px;">.' . $cls . '</p>
        <p class="' . $cls . ' box" style="font-size: var(--text-sm);">The quick brown fox jumps over the lazy dog near the riverbank.</p>
      </div>',
                    ['leading-tight', 'leading-normal', 'leading-relaxed', 'leading-loose']
                )) . '
</div>',
                '<p class="leading-tight">tight 1.25</p>
<p class="leading-normal">normal 1.5</p>
<p class="leading-relaxed">relaxed 1.625</p>
<p class="leading-loose">loose 2</p>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TEXT COLOR
             ══════════════════════════════════════════ -->

            <?php section_heading('text-color', 'Text Color') ?>

            <?php demo(
                '<div style="display: flex; flex-wrap: wrap; gap: var(--space-4);">
  ' . implode('', array_map(
                    fn($cls) =>
                    '<span class="' . $cls . ' font-medium">' . $cls . '</span>',
                    ['text-primary', 'text-secondary', 'text-muted', 'text-success', 'text-danger', 'text-warning']
                )) . '
  <span class="text-black font-medium">text-black</span>
</div>',
                '<p class="text-primary">Primary text</p>
<p class="text-secondary">Secondary text</p>
<p class="text-muted">Muted text</p>
<p class="text-success">Success text</p>
<p class="text-danger">Error message</p>
<p class="text-warning">Warning message</p>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             BACKGROUND COLOR
             ══════════════════════════════════════════ -->

            <?php section_heading('bg-color', 'Background Color') ?>

            <?php demo(
                '<div style="display: flex; flex-wrap: wrap; gap: var(--space-3);">
  ' . implode('', array_map(
                    function ($item) {
                        [$cls, $text] = $item;
                        return '<div class="' . $cls . ' rounded-md px-4 py-2 text-sm font-medium border" style="color:' . $text . ';">' . $cls . '</div>';
                    },
                    [
                        ['bg-primary', '#fff'],
                        ['bg-secondary', '#fff'],
                        ['bg-muted', '#fff'],
                        ['bg-surface', 'var(--color-text)'],
                        ['bg-success', '#fff'],
                        ['bg-danger', '#fff'],
                        ['bg-warning', '#fff'],
                    ]
                )) . '
</div>',
                '<div class="bg-primary text-white">...</div>
<div class="bg-surface">...</div>
<div class="bg-success text-white">...</div>
<div class="bg-danger text-white">...</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             BORDER COLOR
             ══════════════════════════════════════════ -->

            <?php section_heading('border-color', 'Border Color') ?>

            <?php demo(
                '<div style="display: flex; flex-wrap: wrap; gap: var(--space-3);">
  ' . implode('', array_map(
                    fn($cls) =>
                    '<div class="border-2 border-solid border-' . $cls . ' rounded-md px-4 py-2 text-sm font-medium text-' . $cls . '">' . $cls . '</div>',
                    ['primary', 'secondary', 'success', 'danger', 'warning', 'muted']
                )) . '
</div>',
                '<div class="border border-primary">...</div>
<div class="border border-danger">...</div>
<div class="border-2 border-success">...</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             BORDERS
             ══════════════════════════════════════════ -->

            <?php section_heading('borders', 'Borders') ?>

            <?php demo(
                '<div style="display: flex; flex-wrap: wrap; gap: var(--space-4);">
  ' . implode('', array_map(
                    function ($item) {
                        [$cls, $label] = $item;
                        return '<div class="' . $cls . ' rounded-md p-4 text-sm text-muted" style="min-width:90px; text-align:center;">' . $label . '</div>';
                    },
                    [
                        ['border',         '.border'],
                        ['border-t',       '.border-t'],
                        ['border-b',       '.border-b'],
                        ['border-l',       '.border-l'],
                        ['border border-dashed',  '.dashed'],
                        ['border border-dotted',  '.dotted'],
                        ['border border-2', '.border-2'],
                        ['border border-4', '.border-4'],
                    ]
                )) . '
</div>',
                '<div class="border">all sides</div>
<div class="border-t">top only</div>
<div class="border border-dashed">dashed</div>
<div class="border border-2 border-primary">thick + colored</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             BORDER RADIUS
             ══════════════════════════════════════════ -->

            <?php section_heading('radius', 'Border Radius') ?>

            <?php demo(
                '<div style="display: flex; flex-wrap: wrap; gap: var(--space-4); align-items: center;">
  ' . implode('', array_map(
                    fn($cls) =>
                    '<div class="box box-filled ' . $cls . '" style="width:64px; height:64px; padding:0; display:flex; align-items:center; justify-content:center; font-size: var(--text-xs);">
        .' . $cls . '
      </div>',
                    ['rounded-none', 'rounded-sm', 'rounded', 'rounded-md', 'rounded-lg', 'rounded-full']
                )) . '
</div>',
                '<div class="rounded-sm">slightly rounded</div>
<div class="rounded-md">medium rounded</div>
<div class="rounded-lg">large rounded</div>
<div class="rounded-full">pill / circle</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             SHADOWS
             ══════════════════════════════════════════ -->

            <?php section_heading('shadows', 'Shadows') ?>

            <?php demo(
                '<div style="display: flex; gap: var(--space-8); padding: var(--space-4) 0; align-items: center;">
  ' . implode('', array_map(
                    fn($cls) =>
                    '<div>
        <div class="' . $cls . ' rounded-md bg-white p-6" style="text-align:center; min-width:80px;">
          <span style="font-size: var(--text-xs); color: var(--color-muted);">.' . $cls . '</span>
        </div>
      </div>',
                    ['shadow-none', 'shadow-sm', 'shadow', 'shadow-md', 'shadow-lg', 'shadow-xl']
                )) . '
</div>',
                '<div class="shadow-sm rounded-md p-4">subtle shadow</div>
<div class="shadow-md rounded-md p-4">medium shadow</div>
<div class="shadow-lg rounded-md p-4">large shadow</div>
<div class="shadow-xl rounded-md p-4">extra large shadow</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             OPACITY
             ══════════════════════════════════════════ -->

            <?php section_heading('opacity', 'Opacity') ?>

            <?php demo(
                '<div style="display: flex; gap: var(--space-3); align-items: center;">
  ' . implode('', array_map(
                    function ($item) {
                        [$cls, $label] = $item;
                        return '<div style="display:flex; flex-direction:column; align-items:center; gap: var(--space-2);">
        <div class="bg-primary rounded-md ' . $cls . '" style="width:56px; height:56px;"></div>
        <span style="font-size: var(--text-xs); color: var(--color-muted);">' . $label . '</span>
      </div>';
                    },
                    [
                        ['opacity-100', '100'],
                        ['opacity-75', '75'],
                        ['opacity-50', '50'],
                        ['opacity-25', '25'],
                        ['opacity-0', '0']
                    ]
                )) . '
</div>',
                '<div class="opacity-100">fully visible</div>
<div class="opacity-75">75%</div>
<div class="opacity-50">50%</div>
<div class="opacity-25">25%</div>
<div class="opacity-0">invisible</div>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             TRANSITIONS
             ══════════════════════════════════════════ -->

            <?php section_heading('transitions', 'Transitions') ?>
            <p class="section-desc">Smooth state changes. Combine with hover/focus/active variants.</p>

            <?php demo(
                '<div style="display: flex; gap: var(--space-4); flex-wrap: wrap;">
  <button class="bg-primary text-white px-4 py-2 rounded-md cursor-pointer transition-colors bg-primary-hover" style="border:none;">
    Hover me (.transition-colors)
  </button>
  <button class="bg-surface border text-muted px-4 py-2 rounded-md cursor-pointer shadow-none shadow-md-hover transition" style="border:none;">
    Hover me (.transition)
  </button>
</div>',
                '<button class="bg-primary bg-primary-hover transition-colors">
  Smooth color change
</button>

<div class="shadow-sm shadow-md-hover transition">
  Smooth shadow change on hover
</div>'
            ) ?>

            <p class="section-desc">Available: <code>.transition</code> <code>.transition-fast</code> <code>.transition-slow</code> <code>.transition-colors</code> <code>.transition-opacity</code> <code>.transition-transform</code></p>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             CURSOR
             ══════════════════════════════════════════ -->

            <?php section_heading('cursor', 'Cursor') ?>

            <?php demo(
                '<div style="display: flex; flex-wrap: wrap; gap: var(--space-3);">
  ' . implode('', array_map(
                    fn($cls) =>
                    '<div class="box box-sm ' . $cls . '" style="min-width:120px;">.' . $cls . '</div>',
                    ['cursor-pointer', 'cursor-default', 'cursor-not-allowed', 'cursor-wait', 'cursor-text', 'cursor-grab']
                )) . '
</div>',
                '<button class="cursor-pointer">clickable</button>
<span class="cursor-not-allowed opacity-50">disabled</span>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             HOVER VARIANTS
             ══════════════════════════════════════════ -->

            <?php section_heading('hover', 'Hover Variants') ?>
            <p class="section-desc">Apply styles only on hover using the <code>-hover</code> suffix. Each color has a dedicated <code>--color-*-hover</code> variable so the shade is independently customizable.</p>

            <?php demo(
                '<div style="display: flex; flex-wrap: wrap; gap: var(--space-4);">
  <button class="bg-primary bg-primary-hover text-white px-5 py-2 rounded-md cursor-pointer transition-colors font-medium" style="border:none;">
    bg-primary-hover
  </button>
  <button class="bg-surface bg-surface-hover border px-5 py-2 rounded-md cursor-pointer transition-colors font-medium" style="border-color: var(--color-border);">
    bg-surface-hover
  </button>
  <div class="border border-primary-hover rounded-md px-5 py-2 cursor-pointer transition-colors text-muted text-sm" style="border-color: var(--color-border);">
    border-primary-hover
  </div>
  <span class="text-muted text-primary-hover cursor-pointer transition-colors font-medium">
    text-primary-hover
  </span>
</div>',
                '<!-- Background changes on hover -->
<button class="bg-primary bg-primary-hover transition-colors">Button</button>

<!-- Border highlights on hover -->
<div class="border border-primary-hover transition-colors">Card</div>

<!-- Text color changes on hover -->
<a class="text-muted text-primary-hover transition-colors">Link</a>

<!-- Shadow lifts on hover -->
<div class="shadow-sm shadow-md-hover transition">Card</div>

<!-- Opacity dims on hover -->
<img class="opacity-100 opacity-75-hover transition-opacity">'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             FOCUS VARIANTS
             ══════════════════════════════════════════ -->

            <?php section_heading('focus', 'Focus Variants') ?>
            <p class="section-desc">Apply styles on keyboard focus using the <code>-focus</code> suffix. Essential for accessible form inputs.</p>

            <?php demo(
                '<div style="display: flex; flex-direction: column; gap: var(--space-3); max-width: 320px;">
  <input type="text" placeholder="border-primary-focus"
    class="border rounded-md px-3 py-2 outline-none-focus border-primary-focus transition-colors w-full"
    style="font-size: var(--text-sm);">
  <input type="text" placeholder="border-danger-focus + ring-danger-focus"
    class="border rounded-md px-3 py-2 border-danger-focus ring-danger-focus w-full"
    style="font-size: var(--text-sm);">
</div>',
                '<input class="border outline-none-focus border-primary-focus transition-colors">

<input class="border border-danger-focus ring-danger-focus">

<!-- ring-focus adds a 2px outline using --color-primary-focus -->
<button class="ring-focus">Keyboard accessible button</button>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             ACTIVE VARIANTS
             ══════════════════════════════════════════ -->

            <?php section_heading('active', 'Active Variants') ?>
            <p class="section-desc">Apply styles while an element is being pressed using the <code>-active</code> suffix.</p>

            <?php demo(
                '<div style="display: flex; gap: var(--space-4);">
  <button class="bg-primary bg-primary-hover bg-primary-active text-white px-5 py-2 rounded-md cursor-pointer transition-colors font-medium" style="border:none;">
    Press me
  </button>
  <button class="bg-surface bg-surface-hover bg-surface-active border px-5 py-2 rounded-md cursor-pointer transition-colors font-medium" style="border-color: var(--color-border);">
    Press me
  </button>
</div>',
                '<!-- Full interactive state stack -->
<button class="
  bg-primary
  bg-primary-hover
  bg-primary-active
  text-white
  transition-colors
">
  Button
</button>'
            ) ?>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             RESPONSIVE
             ══════════════════════════════════════════ -->

            <?php section_heading('responsive', 'Responsive Variants') ?>
            <p class="section-desc">Breakpoint variants use a <code>-{breakpoint}</code> suffix and are mobile-first (min-width). Consistent with all other variant naming.</p>

            <div class="demo-block">
                <div class="demo-preview">
                    <div style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div>
                            <p style="font-size: var(--text-xs); color: var(--color-muted); margin: 0 0 6px;">Breakpoints</p>
                            <div style="display: flex; gap: var(--space-3); flex-wrap: wrap;">
                                <?php foreach ([['sm', '640px'], ['md', '768px'], ['lg', '1024px']] as [$bp, $val]): ?>
                                    <div class="border rounded-md px-4 py-2 text-sm">
                                        <code>-<?= $bp ?></code>
                                        <span class="text-muted ml-2"><?= $val ?>+</span>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    </div>
                </div>
                <pre class="demo-code"><code><!-- Stack on mobile, side by side at md -->
<div class="flex flex-col flex-row-md gap-4">
  <div>Column 1</div>
  <div>Column 2</div>
</div>

<!-- Hide on mobile, show at lg -->
<nav class="hidden flex-lg">...</nav>

<!-- 1 col on mobile, 2 at sm, 3 at md -->
<div class="grid grid-cols-1 grid-cols-2-sm grid-cols-3-md gap-4">
  ...
</div>

<!-- Larger text on bigger screens -->
<h1 class="text-xl text-2xl-md"></code></pre>
            </div>

            <hr class="section-divider">


            <!-- ══════════════════════════════════════════
             EXTENDING
             ══════════════════════════════════════════ -->

            <?php section_heading('extending', 'Extending') ?>
            <p class="section-desc">Customize tokens or add new utilities in <code>unc-extend.css</code> — loaded after <code>unc.css</code> so everything cascades correctly.</p>

            <?php snippet('/* unc-extend.css */

/* Override design tokens to retheme the whole library */
:root {
  --color-primary:        #e11d48;
  --color-primary-hover:  #be123c;
  --color-primary-focus:  #9f1239;
  --color-primary-active: #881337;
}

/* Add custom component classes built on top of tokens */
.btn {
  display: inline-flex;
  align-items: center;
  gap: var(--space-2);
  padding: var(--space-2) var(--space-5);
  background: var(--color-primary);
  color: #fff;
  font-weight: var(--font-medium);
  border-radius: var(--radius-md);
  border: none;
  cursor: pointer;
  transition: background var(--transition-fast);
}

.btn:hover  { background: var(--color-primary-hover); }
.btn:active { background: var(--color-primary-active); }

.btn-outline {
  background: transparent;
  color: var(--color-primary);
  border: 1px solid var(--color-primary);
}

.btn-outline:hover {
  background: var(--color-primary);
  color: #fff;
}') ?>

        </main>
    </div>

</body>

</html>