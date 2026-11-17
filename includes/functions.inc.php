<?php
function getMainNavItems()
{

    return array(
        'HTML5 / CSS3' => 'html',
        'PHP' => array(
            'PHP' => 'php',
            'Laravel' => 'laravel',
        ),
        'JavaScript' => array(
            'JavaScript' => 'js',
            'AJAX' => 'ajax',
            'jQuery' => 'jquery',
            'TypeScript' => 'ts',
            'React' => 'react',
        ),
        'XML' => 'xml',
        'Tools' => 'tools',
        'Tipps & Hilfe' => 'help'
    );
}

/**
 * Liest die Kursdateien aus dem Downloadverzeichnis ein.
 *
 * Eine optionale Dateiendung filtert die Ausgabe (z. B. "zip").
 * Verzeichnisse werden nicht als Downloads aufgenommen.
 *
 * @param string $courseName Kurzbezeichnung des Kurses, z. B. "html".
 * @param string|null $extension Optionaler Dateityp ohne Punkt.
 * @return array<string, list<array{file:string,fileSize:string,changeTime:string}>>|false
 */
function getCourseFiles(string $courseName, ?string $extension = null): array|false
{
    $currentPath = "downloads/$courseName";

    if (!is_dir($currentPath)) {
        return false;
    }

    $files = scandir($currentPath);
    if ($files === false) {
        return false;
    }

    $fileArray = [$currentPath => []];
    foreach ($files as $file) {
        $fullPath = "$currentPath/$file";

        if ($file === '.' || $file === '..' || !is_file($fullPath)) {
            continue;
        }

        if ($extension !== null && strcasecmp(pathinfo($file, PATHINFO_EXTENSION), $extension) !== 0) {
            continue;
        }

        $bytes = filesize($fullPath);
        $modified = filemtime($fullPath);
        if ($bytes === false || $modified === false) {
            continue;
        }

        if ($bytes >= 1000000000) {
            $fileSize = number_format($bytes / 1024 / 1024 / 1024, 2, ',', '.') . ' GiB';
        } elseif ($bytes >= 1000000) {
            $fileSize = number_format($bytes / 1024 / 1024, 2, ',', '.') . ' MiB';
        } elseif ($bytes >= 1000) {
            $fileSize = number_format($bytes / 1024, 2, ',', '.') . ' KiB';
        } else {
            $fileSize = number_format($bytes, 2, ',', '.') . ' B';
        }

        $fileArray[$currentPath][] = [
            'file' => $file,
            'fileSize' => $fileSize,
            'changeTime' => date('d.m.Y H:i:s', $modified)
        ];
    }

    return $fileArray[$currentPath] !== [] ? $fileArray : false;
}

function loadSnippetsFile($file)
{
    if (file_exists($file)) {
        $fileContent = file_get_contents($file);
    } else {
        return false;
    }

    $search = array(
        '>',
        '<'
    );
    $replace = array(
        '&gt;',
        '&lt;'
    );
    return str_replace($search, $replace, $fileContent);
}

function printCopyToClipboardButton($code, $idLang, $codeLang)
{
    ob_start();
?>

    <div class="bd-code-snippet">
        <div class="bd-clipboard">
            <button type="button" class="btn-clipboard">
                <svg class="bi">
                    <use xlink:href="#clipboard"></use>
                </svg>
            </button>
        </div>
        <div class="highlight">
            <pre class="language-<?= $codeLang; ?>"><code id="<?=  $idLang; ?>" class="language-<?= $codeLang ?>"><?= $code ?></code></pre>
        </div>
    </div>

<?php
    return ob_get_clean();
}
