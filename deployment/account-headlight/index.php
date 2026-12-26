<?php
declare(strict_types=1);
define('DUDE_PAGE_EXTRA_CSS', '/assets/css/headlight-r1.css?v=20261010-r1');
require dirname(__DIR__, 2) . '/private/dudelytics-app/page.php';
$user = dude_require_user();
$profileLanguage = dude_page_language();
$english = $profileLanguage !== 'de';
$spanish = $profileLanguage === 'es';
$french = $profileLanguage === 'fr' && dude_i18n_fr_account_released($user);
$korean = $profileLanguage === 'ko' && dude_i18n_ko_account_released($user);
$portuguese = in_array($profileLanguage, ['pt-br','pt-BR','pt'], true);
if (session_status() === PHP_SESSION_ACTIVE) session_write_close();

function hl_escape(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function hl_route(string $path): ?string {
    $aliases = ['es/archivo/'=>'es/archive/', 'es/acerca/'=>'es/about/', 'pt-br/arquivo/'=>'pt-br/archive/', 'pt-br/sobre/'=>'pt-br/about/', 'fr/archives/'=>'fr/archive/', 'fr/a-propos/'=>'fr/about/'];
    $path = $aliases[$path] ?? $path;
    $path = str_replace(['es/ediciones/', 'pt-br/edicoes/'], ['es/editions/', 'pt-br/editions/'], $path);
    if (in_array($path, ['', 'archiv/', 'ueber/', 'en/privacy/'], true)) return $path;
    if (preg_match('~^(?:en|es|pt-br|fr|ko)/(?:archive/|about/)?$~D', $path)) return $path;
    if (preg_match('~^(?:ausgaben|(?:en|es|pt-br|fr|ko)/editions)/[0-9]{4}-[0-9]{2}-[0-9]{2}/$~D', $path)) return $path;
    return null;
}
function hl_link(string $href): ?array {
    if (str_starts_with($href, '#')) return [$href, false];
    $u = parse_url($href);
    if ($u === false || isset($u['user']) || isset($u['pass'])) return null;
    $host = strtolower((string)($u['host'] ?? ''));
    $path = (string)($u['path'] ?? '');
    if ($host === 'dudelytics.github.io' || $host === 'headlight.dudelytics.com' || ($host === '' && (str_starts_with($path, '/krypto-headlight/') || str_starts_with($path, '/')))) {
        if ($host === 'dudelytics.github.io' && !str_starts_with($path, '/krypto-headlight/')) return null;
        $rel = str_starts_with($path, '/krypto-headlight/') ? substr($path, strlen('/krypto-headlight/')) : ltrim($path, '/');
        if (($route = hl_route($rel)) !== null) return [dude_page_href('/headlight/' . ('?page=' . rawurlencode($route))) . (isset($u['fragment']) ? '#' . rawurlencode($u['fragment']) : ''), false];
        if (($u['scheme'] ?? '') === 'https') return [$href, true];
        return null;
    }
    if (($u['scheme'] ?? '') === 'https' && $host !== '') return [$href, true];
    return null;
}
function hl_image(DOMElement $node): string {
    $src = $node->getAttribute('src');
    if (str_starts_with($src, '/assets/images/')) $src = 'https://headlight.dudelytics.com'.$src;
    $u = parse_url($src);
    if ($u === false || ($u['scheme'] ?? '') !== 'https' || strtolower((string)($u['host'] ?? '')) !== 'headlight.dudelytics.com') return '';
    if (isset($u['user']) || isset($u['pass']) || isset($u['port']) || isset($u['query']) || isset($u['fragment'])) return '';
    if (!preg_match('~^/assets/images/(?:headlight-masthead(?:-en)?\.webp|[0-9]{4}-[0-9]{2}-[0-9]{2}/[a-zA-Z0-9_-]+\.(?:svg|png|webp|jpe?g))$~D', (string)($u['path'] ?? ''))) return '';
    $local = dude_page_href('/headlight/?image='.rawurlencode((string)$u['path']));
    $dimensions = '';
    foreach (['width','height'] as $dimension) {
        $value = $node->getAttribute($dimension);
        if (preg_match('/^[1-9][0-9]{0,3}$/D', $value) && (int)$value <= 6000) $dimensions .= ' '.$dimension.'="'.$value.'"';
    }
    return '<img src="'.hl_escape($local).'" alt="'.hl_escape($node->getAttribute('alt')).'"'.$dimensions.' loading="lazy" decoding="async" style="display:block;width:100%;height:auto">';
}
function hl_node(DOMNode $node): string {
    if ($node instanceof DOMText) return htmlspecialchars($node->textContent, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    if (!($node instanceof DOMElement)) return '';
    $tag = strtolower($node->tagName);
    if ($tag === 'img') return hl_image($node);
    if (in_array($tag, ['script','style','iframe','object','embed','form','input','button','svg','math','img','link','meta'], true)) return '';
    $body = ''; foreach ($node->childNodes as $child) $body .= hl_node($child);
    if (!in_array($tag, ['article','section','div','p','h1','h2','h3','h4','h5','h6','ul','ol','li','dl','dt','dd','strong','em','b','i','blockquote','pre','code','a','table','thead','tbody','tr','th','td','caption','br','hr','time','span','details','summary','figure','figcaption','small','nav'], true)) return $body;
    $attrs = '';
    if (in_array($node->getAttribute('lang'), ['de','en','es','es-419','pt-br','pt-BR','fr','fr-FR','ko','ko-KR'], true)) $attrs .= ' lang="'.hl_escape($node->getAttribute('lang')).'"';
    if ($tag === 'nav' && in_array('language-switch', preg_split('/\s+/', $node->getAttribute('class')), true)) $attrs .= ' class="hl-tabs" aria-label="Language / Sprache"';
    if ($node->getAttribute('aria-current') === 'page') $attrs .= ' aria-current="page"';
    if ($tag === 'th' && in_array($node->getAttribute('scope'), ['col','row','colgroup','rowgroup'], true)) $attrs .= ' scope="'.hl_escape($node->getAttribute('scope')).'"';
    if ($tag === 'caption') $attrs .= ' style="text-align:left;font-size:14px;line-height:1.5;padding-bottom:10px"';
    // Only fixed reader styles, never import CSS from remote HTML.
    $classes = preg_split('/\s+/', trim($node->getAttribute('class')));
    if ($tag === 'nav' && in_array('headlight-toc', $classes, true)) $attrs .= ' class="headlight-toc" aria-label="'.hl_escape($node->getAttribute('aria-label')).'"';
    if ($tag === 'ol' && in_array('toc', $classes, true)) $attrs .= ' class="hl-toc-list"';
    if ($tag === 'figure' && (in_array('hl-chart', $classes, true) || in_array('editorial-photo', $classes, true))) {
        $allowed = array_intersect(['hl-chart','hl-chart-centered','hl-chart-flow','hl-chart-right','hl-chart-left','hl-chart-pair','native-figure','editorial-photo','photo-left','photo-portrait'], $classes);
        $attrs .= ' class="'.hl_escape(implode(' ', $allowed)).'"';
    } elseif ($tag === 'figure') {
        $style = 'margin:28px 0;clear:both';
        if (in_array('foto', $classes, true)) {
            $style = 'float:right;width:30%;max-width:225px;margin:4px 0 16px 22px;break-inside:avoid';
            if (in_array('ezb', $classes, true)) $style = 'float:left;width:24%;max-width:175px;margin:4px 22px 16px 0;break-inside:avoid';
            if (in_array('wallstreet', $classes, true)) $style = 'float:right;width:36%;max-width:265px;margin:4px 0 16px 22px;break-inside:avoid';
            $attrs .= ' class="hl-photo"';
        }
        $attrs .= ' style="'.$style.'"';
    }
    if ($tag === 'p' && in_array('hl-copy', $classes, true)) $attrs .= ' class="hl-copy"';
    if ($tag === 'p' && in_array('hl-source-note', $classes, true)) $attrs .= ' class="hl-source-note"';
    // Preserve only the fixed markup classes used by the compact reader layout.
    $readerClasses = [
        'div' => ['hl52','hl-flow-section','figure-series','figure-title','chart-pair','chart-pane','chart-label','plot-crop'],
        'details' => ['hl-source-details'],
        'span' => ['hl-source-inline'],
        'a' => ['hl-enlarge'],
    ];
    if (isset($readerClasses[$tag]) && !in_array('source-notes', $classes, true)) {
        $allowed = array_intersect($readerClasses[$tag], $classes);
        if ($allowed) $attrs .= ' class="'.hl_escape(implode(' ', $allowed)).'"';
    }
    if ($tag === 'p' && in_array('sources50', $classes, true)) $attrs .= ' style="font-size:14px;line-height:1.45"';
    if ($tag === 'small') $attrs .= ' style="display:block;font-size:12px"';
    if ($tag === 'figcaption') $attrs .= ' style="font-size:14px;line-height:1.5;margin-top:8px"';
    if ($tag === 'div' && in_array('source-notes', preg_split('/\s+/', $node->getAttribute('class')), true)) $attrs .= ' class="source-notes" style="font-size:14px;line-height:1.55;margin-top:40px;padding-top:16px;border-top:1px solid #C7BDB4"';
    if ($node->hasAttribute('id') && preg_match('/^[a-zA-Z][a-zA-Z0-9_-]{0,100}$/D', $node->getAttribute('id'))) $attrs .= ' id="'.htmlspecialchars($node->getAttribute('id'), ENT_QUOTES, 'UTF-8').'"';
    if ($tag === 'a') {
        $link = hl_link($node->getAttribute('href'));
        if ($link === null) return $body;
        $attrs .= ' href="'.htmlspecialchars($link[0], ENT_QUOTES, 'UTF-8').'"';
        if ($link[1]) $attrs .= ' target="_blank" rel="noopener noreferrer"';
    }
    return '<'.$tag.$attrs.'>'.(in_array($tag,['br','hr'],true) ? '' : $body.'</'.$tag.'>');
}
function hl_html(string $raw): string {
    $previous = libxml_use_internal_errors(true);
    try {
        $dom = new DOMDocument();
        if (!$dom->loadHTML('<?xml encoding="UTF-8">'.$raw, LIBXML_NONET)) throw new RuntimeException('HTML konnte nicht gelesen werden.');
        $main = $dom->getElementsByTagName('main')->item(0);
        if (!$main) throw new RuntimeException('Headlight-Inhalt fehlt.');
        $html='';
        foreach ($dom->getElementsByTagName('nav') as $nav) {
            if (in_array('language-switch', preg_split('/\s+/', $nav->getAttribute('class')), true)) { $html .= hl_node($nav); break; }
        }
        foreach ($main->childNodes as $child) $html .= hl_node($child);
        if (trim(strip_tags($html)) === '') throw new RuntimeException('Headlight-Inhalt ist leer.');
        return $html;
    } finally { libxml_clear_errors(); libxml_use_internal_errors($previous); }
}
function hl_fetch(string $path): string {
    if (hl_route($path) === null) throw new RuntimeException('Unzulässiger Berichtspfad.');
    $legacy = 'https://dudelytics.github.io/krypto-headlight/'.$path;
    $canonical = 'https://headlight.dudelytics.com/'.$path;
    $url = $canonical;
    for ($attempt=0; $attempt<2; $attempt++) {
        $ch = curl_init($url); $data='';
        curl_setopt_array($ch,[CURLOPT_CONNECTTIMEOUT=>12,CURLOPT_TIMEOUT=>20,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'Dudelytics-Headlight-Reader/3.0',CURLOPT_WRITEFUNCTION=>static function($c,string $chunk) use (&$data): int { if (strlen($data)+strlen($chunk)>2000000) return 0; $data.=$chunk; return strlen($chunk); }]);
        $ok=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$next=(string)curl_getinfo($ch,CURLINFO_REDIRECT_URL);curl_close($ch);
        if ($ok!==false && $status===200) return hl_html($data);
        if ($url===$legacy && $ok!==false && in_array($status,[301,302,303,307,308],true) && $next===$canonical) { $url=$canonical; continue; }
        throw new RuntimeException('Headlight ist derzeit nicht erreichbar.');
    }
    throw new RuntimeException('Headlight ist derzeit nicht erreichbar.');
}

// Serve only public Headlight artwork through the authenticated same-origin reader.
// One cache entry per published asset; never one file per page view.
if (isset($_GET['image'])) {
    $asset = is_string($_GET['image']) ? $_GET['image'] : '';
    if (!preg_match('~^/assets/images/(?:headlight-masthead(?:-en)?\.webp|[0-9]{4}-[0-9]{2}-[0-9]{2}/[a-zA-Z0-9_-]+\.(?:svg|png|webp|jpe?g))$~D', $asset)) {
        http_response_code(404); exit;
    }
    $ext = strtolower(pathinfo($asset, PATHINFO_EXTENSION));
    $types = ['webp'=>'image/webp','png'=>'image/png','svg'=>'image/svg+xml','jpg'=>'image/jpeg','jpeg'=>'image/jpeg'];
    $dir = dirname(__DIR__,2).'/private/dudelytics-app/headlight-image-cache-r1';
    $file = $dir.'/'.hash('sha256',$asset).'.'.$ext;
    $bytes = is_file($file) && time()-(int)filemtime($file)<3600 ? @file_get_contents($file) : false;
    if ($bytes === false && function_exists('curl_init')) {
        $ch = curl_init('https://headlight.dudelytics.com'.$asset); $data = '';
        curl_setopt_array($ch,[CURLOPT_CONNECTTIMEOUT=>8,CURLOPT_TIMEOUT=>15,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'Dudelytics-Headlight-Artwork/1.0',CURLOPT_WRITEFUNCTION=>static function($c,string $chunk) use (&$data): int { if (strlen($data)+strlen($chunk)>2000000) return 0; $data.=$chunk; return strlen($chunk); }]);
        $ok=curl_exec($ch); $code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE); $type=strtolower(trim(explode(';',(string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE))[0])); curl_close($ch);
        if ($ok!==false && $code===200 && $type===$types[$ext] && $data!=='') {
            $bytes = $data;
            if (!is_dir($dir)) @mkdir($dir,0700,true);
            if (is_dir($dir) && is_writable($dir)) {
                $tmp=@tempnam($dir,'.img-');
                if ($tmp!==false) { if (@file_put_contents($tmp,$bytes)!==false) { @chmod($tmp,0600); @rename($tmp,$file); } if (is_file($tmp)) @unlink($tmp); }
            }
        }
    }
    if ($bytes===false && is_file($file)) $bytes=@file_get_contents($file);
    if ($bytes===false || $bytes==='') { http_response_code(502); exit; }
    header('Content-Type: '.$types[$ext]);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=300');
    echo $bytes; exit;
}

$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : ($korean ? 'ko/' : ($french ? 'fr/' : ($spanish ? 'es/' : ($portuguese ? 'pt-br/' : ($english ? 'en/' : '')))));
$page = hl_route($page);
if ($page === null) http_response_code(404);
$readerLang = 'de';
foreach (['en','es','pt-br','fr','ko'] as $lang) {
    if ($page !== null && str_starts_with($page, $lang.'/')) { $readerLang = $lang; break; }
}
$readerEnglish = $readerLang === 'en';
$readerKo = $readerLang === 'ko';
$readerFr = $readerLang === 'fr';
$readerEs = $readerLang === 'es';
$readerPt = $readerLang === 'pt-br';
$readerHome = $readerLang === 'de' ? '' : $readerLang.'/';
$readerArchive = $readerLang === 'de' ? 'archiv/' : $readerLang.'/archive/';
$readerAbout = $readerLang === 'de' ? 'ueber/' : $readerLang.'/about/';
$hlHref = static fn(string $path): string => hl_escape(dude_page_href('/headlight/?page='.rawurlencode($path)));
$readerLabels = [
    'de'=>['Aktuell','Archiv','Über den Bericht','Berichtsseite abgerufen:','Ausgaben und Archiv bleiben im Account. Quellen und GitHub-Kommentare öffnen in einem neuen Tab.','Der Abruf ist momentan gestört. Angezeigt wird die zuletzt gespeicherte Fassung.','Diese Ausgabe ist nicht verfügbar.','Ältere Übersetzung'],
    'en'=>['Latest','Archive','About','Report page retrieved:','Editions and archives stay in your account. Sources and GitHub discussions open in a new tab.','Retrieval is temporarily unavailable. Showing the last saved version.','This edition is unavailable.','Earlier translation'],
    'es'=>['Actualidad','Archivo','Acerca del informe','Informe consultado:','Las ediciones y el archivo se mantienen en tu cuenta. Las fuentes y las conversaciones de GitHub se abren en otra pestaña.','No se puede actualizar el informe. Se muestra la última versión guardada.','Esta edición no está disponible.','Traducción anterior'],
    'pt-br'=>['Atual','Arquivo','Sobre o relatório','Relatório consultado:','As edições e o arquivo permanecem na sua conta. Fontes externas e discussões no GitHub abrem em uma nova aba.','Não foi possível atualizar o relatório. A última versão salva está sendo exibida.','Esta edição não está disponível.','Tradução anterior'],
    'fr'=>['Dernier numéro','Archives','À propos','Rapport consulté :','Les éditions et archives restent dans votre compte. Les sources et discussions GitHub s’ouvrent dans un nouvel onglet.','Le rapport ne peut pas être actualisé. La dernière version enregistrée est affichée.','Cette édition est indisponible.','Traduction précédente'],
    'ko'=>['최신호','지난 호','보고서 소개','보고서 조회:','발행호와 지난 호는 계정 안에서 열립니다. 외부 출처와 GitHub 토론은 새 탭에서 열립니다.','보고서를 업데이트할 수 없어 마지막으로 저장된 버전을 표시합니다.','이 발행호를 이용할 수 없습니다.','이전 번역본'],
][$readerLang];
$html=''; $error=''; $stale=false; $fetchedAt=null;
// Keep the already published 19 December translations under their historic paths.
$legacyTitles = ['es'=>'Del pánico cripto a la gestión de riesgos', 'pt-br'=>'Do pânico cripto à gestão de riscos', 'fr'=>'De la panique crypto à la gestion des risques', 'ko'=>'암호화폐 시장의 공포에서 리스크 관리로'];
$legacyPage = isset($legacyTitles[$readerLang]) ? $readerLang.'/editions/2026-12-19/' : null;
$legacyEdition = $page !== null && $page === $legacyPage;
if ($page === null) $error=$readerLabels[6];
elseif ($legacyEdition) {
    $file = $readerPt ? __DIR__.'/pt-br-2026-12-19.html' : dirname(__DIR__,2).'/private/dudelytics-i18n/translations/'.$readerLang.'/headlight-2026-12-19.html';
    $edition=@file_get_contents($file);
    if ($edition===false || trim($edition)==='') $error=$readerLabels[6]; else $html=$edition;
}
else {
    $cacheDir=dirname(__DIR__,2).'/private/dudelytics-app/headlight-cache-r11';
    $cachePath=$cacheDir.'/'.hash('sha256',$page).'.json';
    $cached = is_file($cachePath) ? json_decode((string)@file_get_contents($cachePath),true) : null;
    if (!is_array($cached) || !is_string($cached['html'] ?? null) || !is_int($cached['at'] ?? null)) $cached=null;
    if ($cached && time()-$cached['at']<60) { $html=$cached['html']; $fetchedAt=$cached['at']; }
    else {
        try {
            if (!function_exists('curl_init') || !class_exists('DOMDocument')) throw new RuntimeException('Der Headlight-Reader benötigt cURL und DOM.');
            $html=hl_fetch($page);$fetchedAt=time();
            if (!is_dir($cacheDir)) @mkdir($cacheDir,0700,true);
            if (is_dir($cacheDir) && is_writable($cacheDir)) {
                $temp=@tempnam($cacheDir,'.hl-');
                if ($temp !== false) { if (@file_put_contents($temp,json_encode(['html'=>$html,'at'=>$fetchedAt],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR))!==false) { @chmod($temp,0600); @rename($temp,$cachePath); } if (is_file($temp)) @unlink($temp); }
            }
        } catch (Throwable $e) {
            if ($cached) { $html=$cached['html'];$fetchedAt=$cached['at'];$stale=true; }
            else $error=$readerLabels[6];
        }
    }
}
if($readerKo) dude_page_start('Crypto-Headlight','주간 시장 브리핑 · 계정에서 바로 읽기'); else dude_page_start($readerFr ? 'Crypto-Headlight' : ($readerEs ? 'Crypto-Headlight' : ($readerPt ? 'Crypto-Headlight' : ($readerEnglish ? 'Crypto-Headlight' : 'Krypto-Headlight'))), $readerFr ? 'Le point hebdomadaire · directement dans votre compte' : ($readerEs ? 'El panorama semanal · directamente en tu cuenta' : ($readerPt ? 'O panorama semanal · diretamente na sua conta' : ($readerEnglish ? 'The weekly briefing · directly in your account' : 'Die Wochenlage · direkt im Account'))));
?>
<style>
#hl-account .hl-reader{color-scheme:light;background:#fff;color:#211e1c}
#hl-account .hl-reader :where(article,section,div,p,h1,h2,h3,h4,h5,h6,ul,ol,li,dl,dt,dd,strong,em,b,i,blockquote,pre,code,table,thead,tbody,tr,th,td,caption,time,span,details,summary,figure,figcaption,small){color:inherit}
#hl-account .hl-reader :is(table,th,td,pre,code,blockquote){background:#f8f6f3}
#hl-account .hl-reader a{color:#963d23}
#hl-account .hl-reader a[aria-current="page"]{background:#963d23;color:white}
#hl-account .hl-reader :is(h2,h3,h4,table,hr){clear:both}
#hl-account .hl-reader p.hl-copy{margin:0 0 1.05em;line-height:1.62}
#hl-account .hl-photo figcaption{overflow-wrap:anywhere}
#hl-account .hl-tabs{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
#hl-account .hl-tabs a{white-space:nowrap;word-break:normal;overflow-wrap:normal}
#hl-account .hl-reader > nav.hl-tabs[aria-label="Language / Sprache"] ~ nav.hl-tabs[aria-label="Language / Sprache"]{display:none}
#hl-account .headlight-toc{background:#f8f6f3;border:1px solid #d5c9bc;border-radius:10px;padding:1em;margin:1.2em 0}
#hl-account .headlight-toc p{margin:0 0 .45em}
#hl-account .hl-toc-list{columns:2;column-gap:2em;padding-left:1.5em;margin:0;font-size:.95em}
#hl-account .hl-toc-list li{break-inside:avoid;margin-bottom:.35em}
@media(max-width:699px){#hl-account .hl-toc-list{columns:1}}
@media(min-width:700px){#hl-account .hl-reader p.hl-copy{text-align:justify;text-align-last:start;-webkit-hyphens:auto;hyphens:auto;hyphenate-limit-chars:7 3 3}}
@media(max-width:699px){#hl-account .hl-reader .hl-photo{float:none!important;margin:1.1em auto!important;width:60%!important;max-width:190px!important}}

/* Compact, responsive illustrations and unobtrusive references. */
#hl-account .hl-reader .hl52{container-type:inline-size}
#hl-account .hl-reader .hl52 figure.hl-chart{box-sizing:border-box;clear:both;width:100%;max-width:720px;margin:1.15em auto 1.4em;break-inside:avoid}
#hl-account .hl-reader .hl52 figure.hl-chart-pair{max-width:900px}
#hl-account .hl-reader .hl52 figure.hl-chart img{display:block;width:100%;max-width:100%;height:auto;border-radius:8px}
#hl-account .hl-reader .hl52 figure.hl-chart figcaption{font-size:13px;line-height:1.5;margin-top:6px;overflow-wrap:anywhere}
#hl-account .hl-reader .hl52 figure.hl-chart .hl-enlarge{font-size:13px;line-height:1.5;display:inline-block;margin-left:.4em;font-weight:650;white-space:normal}
#hl-account .hl-reader .hl52 .native-figure{padding:12px;background:#171410;color:#fff4e7;border-radius:10px}
#hl-account .hl-reader .hl52 .native-figure .figure-series{font:700 11px/1.5 Arial,sans-serif;letter-spacing:.08em;color:#ff974b;margin:0 0 5px}
#hl-account .hl-reader .hl52 .native-figure .figure-title{font:700 19px/1.25 Arial,sans-serif;color:#fff4e7;margin:0 0 10px}
#hl-account .hl-reader .hl52 .native-figure figcaption{color:#e8d9c8}
#hl-account .hl-reader .hl52 .native-figure figcaption a{color:#ffc596}
#hl-account .hl-reader .hl52 .chart-pair{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
#hl-account .hl-reader .hl52 .chart-pane{min-width:0;background:#faf9f3;color:#2b2520;border-radius:6px;padding:8px}
#hl-account .hl-reader .hl52 .chart-pane .chart-label{font:700 15px/1.3 Arial,sans-serif;color:#2b2520;margin:0 0 6px}
#hl-account .hl-reader .hl52 .chart-pane .hl-enlarge{color:#8f351f;margin:6px 0 0}
#hl-account .hl-reader .hl52 .plot-crop{aspect-ratio:auto;overflow:visible}
#hl-account .hl-reader .hl52 .plot-crop img{width:100%;height:auto}
#hl-account .hl-reader .hl52 .hl-flow-section{display:flow-root;clear:both}
#hl-account .hl-reader .hl52 figure.editorial-photo{box-sizing:border-box;clear:none;float:right;width:28%;max-width:225px;margin:.25em 0 1em 1.15em;padding:7px;background:#faf6ed;border:1px solid #dfd4c6;border-radius:9px;break-inside:avoid}
#hl-account .hl-reader .hl52 figure.editorial-photo.photo-left{float:left;margin:.25em 1.15em 1em 0}
#hl-account .hl-reader .hl52 figure.editorial-photo.photo-portrait{width:23%;max-width:175px}
#hl-account .hl-reader .hl52 figure.editorial-photo img{width:100%;height:auto;border-radius:6px}
#hl-account .hl-reader .hl52 figure.editorial-photo figcaption{font-size:11.5px;line-height:1.4;margin:5px 2px 2px;overflow-wrap:anywhere}
#hl-account .hl-reader .hl52 .hl-source-inline{font-size:.77em;line-height:1.5;white-space:normal;color:inherit}
#hl-account .hl-reader .hl52 details.hl-source-details{clear:both;margin:.8em 0 1.2em;max-width:100%;font-size:13px;line-height:1.55;border:1px solid #ded5ca;border-radius:7px;padding:.5em .8em;background:#faf8f4}
#hl-account .hl-reader .hl52 details.hl-source-details summary{cursor:pointer;color:#8f351f;font-weight:650}
#hl-account .hl-reader .hl52 details.hl-source-details :is(p,ul){font-size:13px;line-height:1.55;margin:.6em 0;max-width:none}
#hl-account .hl-reader .hl52 details.hl-source-details ul{padding-left:1.15em}
#hl-account .hl-reader .hl52 details.hl-source-details li{margin:.25em 0}
@container (min-width:880px){
 #hl-account .hl-reader .hl52 figure.hl-chart-flow{float:right;clear:none;width:55%;max-width:565px;margin:.2em 0 1em 1.2em}
 #hl-account .hl-reader .hl52 figure.hl-chart-flow.hl-chart-left{float:left;margin:.2em 1.2em 1em 0}
 #hl-account .hl-reader .hl52 .hl-flow-section>p.hl-copy{max-width:none;text-align:start}
}
@container (max-width:720px){
 #hl-account .hl-reader .hl52 .chart-pair{grid-template-columns:1fr}
 #hl-account .hl-reader .hl52 figure.hl-chart-pair{max-width:570px}
}
@container (max-width:560px){
 #hl-account .hl-reader .hl52 figure.editorial-photo,#hl-account .hl-reader .hl52 figure.editorial-photo.photo-left,#hl-account .hl-reader .hl52 figure.editorial-photo.photo-portrait{float:none;width:66%;max-width:210px;margin:.65em auto 1em}
 #hl-account .hl-reader .hl52 figure.editorial-photo.photo-portrait{max-width:160px}
 #hl-account .hl-reader .hl52 .native-figure{padding:9px}
}
@media print{
 #hl-account .hl-reader .hl52 figure.hl-chart-flow,#hl-account .hl-reader .hl52 figure.editorial-photo{float:none;clear:both;margin:1em auto}
 #hl-account .hl-reader .hl52 .native-figure{background:white;color:#111;border:1px solid #bbb}
 #hl-account .hl-reader .hl52 .native-figure :is(.figure-series,.figure-title,figcaption,figcaption a){color:#111}
}
</style>
<div id="hl-account" lang="<?= $readerKo ? 'ko-KR' : ($readerFr ? 'fr' : ($readerEs ? 'es-419' : ($readerPt ? 'pt-BR' : ($readerEnglish ? 'en' : 'de')))) ?>">
<div class="hl-masthead" style="margin:0 0 24px;background:#070605"><img src="<?= hl_escape(dude_page_href('/headlight/?image='.rawurlencode('/assets/images/headlight-masthead'.(($readerLang !== 'de')?'-en':'').'.webp'))) ?>" width="2172" height="724" alt="<?= $readerKo?'Dudelytics Crypto-Headlight – 생산적 암호화폐 시장 주간 브리핑':($readerFr?'Dudelytics Crypto-Headlight – le point hebdomadaire du marché crypto productif':($readerEs?'Dudelytics Crypto-Headlight – panorama semanal del mercado cripto productivo':($readerPt?'Dudelytics Crypto-Headlight – panorama semanal do mercado cripto produtivo':($readerEnglish?'Dudelytics Crypto-Headlight – The weekly briefing on the productive crypto market':'Dudelytics Krypto-Headlight – Die Wochenlage des produktiven Kryptomarkts')))) ?>" fetchpriority="high" decoding="async" style="display:block;width:100%;height:auto"></div>
<div data-i18n-skip="true">
<nav class="hl-tabs" aria-label="Headlight">
<a href="<?= $hlHref($readerHome) ?>"<?= $page===$readerHome?' aria-current="page"':'' ?>><?= hl_escape($readerLabels[0]) ?></a>
<a href="<?= $hlHref($readerArchive) ?>"<?= $page===$readerArchive?' aria-current="page"':'' ?>><?= hl_escape($readerLabels[1]) ?></a>
<a href="<?= $hlHref($readerAbout) ?>"<?= $page===$readerAbout?' aria-current="page"':'' ?>><?= hl_escape($readerLabels[2]) ?></a>
</nav>
<?php if ($stale): ?><div class="auth-alert bad" role="status"><?= hl_escape($readerLabels[5]) ?></div><?php endif; ?>
<?php if ($error!==''): ?><div class="auth-alert bad" role="alert"><?= hl_escape($error) ?></div><?php else: ?>
<div class="hl-reader" data-i18n-skip="true">
<?php if ($legacyEdition): ?>
<nav class="hl-tabs" aria-label="Language / Sprache">
<?php foreach (['de','en','es','pt-br','fr','ko'] as $l): $target=($l==='de'?'ausgaben/':$l.'/editions/').'2026-12-19/'; ?>
<a href="<?= $hlHref($target) ?>" lang="<?= hl_escape($l) ?>"<?= $l===$readerLang?' aria-current="page"':'' ?>><?= hl_escape(strtoupper($l)) ?></a>
<?php endforeach; ?>
</nav>
<?php endif; ?>
<?= $html ?>
<?php if ($page===$readerArchive && $legacyPage!==null && !str_contains($html,rawurlencode($legacyPage))): ?>
<p><a href="<?= $hlHref($legacyPage) ?>">19.12.2026 · <?= hl_escape($legacyTitles[$readerLang]) ?></a> (<?= hl_escape($readerLabels[7]) ?>)</p>
<?php endif; ?>
</div>
<?php endif; ?>
<?php if ($fetchedAt): ?><p class="help"><?= hl_escape($readerLabels[3]) ?> <?= hl_escape(gmdate('d.m.Y H:i',$fetchedAt)) ?> UTC.</p><?php endif; ?>
<p class="help"><?= hl_escape($readerLabels[4]) ?></p>
</div>
</div>
<?php dude_page_end(); ?>
