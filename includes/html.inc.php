<?php
$filePrefix = substr(basename(__FILE__), 0, -8);
$pageTitle = 'HTML5 / CSS3';
$pageSlogan = 'Das Fundament';
$pageLogo = 'images/html-css-logos.png';
$extensionImage = 'images/html-erweiterungen.webp';
$extensions = array(
  'HTML' => array(
    'jdbhtml' => array(
      'name' => 'HTML Extension Pack',
      'autor' => 'JAderBass',
      'desc' => 'Extension Pack für die JAderBass web\'n\'more HTML/CSS-Kurse',
      'url' => 'https://marketplace.visualstudio.com/items?itemName=jaderbass.jdb-html-extension-pack',
      'list-icon' => 'images/jdb-html-icon.png'
    )
  ),
);
$includedExtensions = array(
  'HTML' => array(
    'act' => array(
      'name' => 'Auto Close Tag',
      'autor' => 'Jun Han',
      'desc' => 'Bewirkt, dass bei der Eingabe eines Tags das dazugehörige schließende Tag gleich mit angegeben wird',
      'url' => 'https://marketplace.visualstudio.com/items?itemName=formulahendry.auto-close-tag',
      'list-icon' => 'images/act-logo.png'
    ),
    'ap' => array(
      'name' => 'Autoprefixer',
      'autor' => 'mrmlnc',
      'desc' => 'Fügt automatisch die eingestellten Vendor-Prefixe für CSS-Regeln hinzu',
      'url' => 'https://marketplace.visualstudio.com/items?itemName=mrmlnc.vscode-autoprefixer',
      'list-icon' => 'images/ap-logo.png'
    ),
    'bc' => array(
      'name' => 'Better Comments',
      'autor' => 'Aaron Bond',
      'desc' => 'Macht verschiedenfarbige Kommentare möglich',
      'url' => 'https://marketplace.visualstudio.com/items?itemName=aaron-bond.better-comments',
      'list-icon' => 'images/bc-icon.png'
    ),
    'hl' => array(
      'name' => 'HTML End Tag Labels',
      'autor' => 'Ante Primorac',
      'desc' => 'Blendet an End-Tags die ID- und Klassenbezeichnungen ein, um den Code übersichtlicher zu gestalten',
      'url' => 'https://marketplace.visualstudio.com/items?itemName=anteprimorac.html-end-tag-labels',
      'list-icon' => 'images/hl-logo.png'
    )
  ),
);
$snippets = array(
  'HTML / CSS' => 'jdb-html.code-snippets'
);
// Medien-ZIP-Dateien im Kursverzeichnis automatisch auflisten.
$exercizeFiles = getExercizeFiles($filePrefix);
$mediaFiles = getCourseFiles($filePrefix, 'zip');
$courseFiles = '<p>Das Kursmaterial bitte von GitHub herunterladen (grüner Button <kbd class="text-bg-success">&lt;&gt; Code</kbd> <code>&minus;&gt; Download ZIP</code>)!</p>
  <ol class="mb-5">
    <li><div class="flex-content"><span>HTML</span> <a href="https://github.com/jaderbass/course-html-template.git" target="_blank">https://github.com/jaderbass/course-html-template.git</a></div></li>
    <li><div class="flex-content"><span>Flexbox</span> <a href="https://github.com/jaderbass/course-flexbox-template.git" target="_blank">https://github.com/jaderbass/course-flexbox-template.git</a></div></li>
    <li><div class="flex-content"><span>Grid</span> <a href="https://github.com/jaderbass/course-grid-template.git" target="_blank">https://github.com/jaderbass/course-grid-template.git</a></div></li>
    <li><div class="flex-content"><span>Sass</span> <a href="https://github.com/jaderbass/course-sass-template.git" target="_blank">https://github.com/jaderbass/course-sass-template.git</a></div></li>
    <li><div class="flex-content"><span>Bootstrap</span> <a href="https://github.com/jaderbass/course-bootstrap-template.git" target="_blank">https://github.com/jaderbass/course-bootstrap-template.git</a></div></li>
  </ol>';

include_once 'template.inc.php';
