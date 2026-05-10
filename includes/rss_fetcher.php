<?php
/**
 * includes/rss_fetcher.php
 * Veille DDoS — Portfolio Manuella Tsoumou
 */

$RSS_SOURCES = [
  ['nom' => 'CERT-FR — Alertes ANSSI',         'url' => 'https://www.cert.ssi.gouv.fr/feed/',                         'tag' => 'cert'],
  ['nom' => 'The Hacker News',                  'url' => 'https://feeds.feedburner.com/TheHackersNews',                'tag' => 'actu'],
  ['nom' => 'Krebs on Security',                'url' => 'https://krebsonsecurity.com/feed/',                          'tag' => 'actu'],
  ['nom' => 'Bleeping Computer',                'url' => 'https://www.bleepingcomputer.com/feed/',                     'tag' => 'actu'],
  ['nom' => 'Cloudflare Blog',                  'url' => 'https://blog.cloudflare.com/rss/',                           'tag' => 'defense'],
  ['nom' => 'AWS Security Blog',                'url' => 'https://aws.amazon.com/blogs/security/feed/',                'tag' => 'defense'],
  ['nom' => 'Microsoft Security Blog',          'url' => 'https://www.microsoft.com/en-us/security/blog/feed/',        'tag' => 'defense'],
  ['nom' => 'Red Hat Security',                 'url' => 'https://www.redhat.com/en/rss/blog/channel/security',        'tag' => 'defense'],
  ['nom' => 'OWASP Blog',                       'url' => 'https://owasp.org/feed.xml',                                'tag' => 'research'],
  ['nom' => 'arXiv — Cybersécurité',            'url' => 'https://arxiv.org/rss/cs.CR',                               'tag' => 'research'],
  ['nom' => 'Dev.to — Security',                'url' => 'https://dev.to/feed/tag/security',                          'tag' => 'actu'],
  ['nom' => 'GitHub Blog',                      'url' => 'https://github.blog/feed/',                                 'tag' => 'tools'],
  ['nom' => 'Le Monde Informatique — Sécurité', 'url' => 'https://www.lemondeinformatique.fr/flux-rss/thematique/securite/rss.xml', 'tag' => 'actu'],
  ['nom' => 'Dark Reading',                     'url' => 'https://www.darkreading.com/rss.xml',                       'tag' => 'actu'],
];

define('RSS_DDOS_KEYWORDS', [
  'ddos', 'denial of service', 'déni de service', 'botnet',
  'cyberattaque', 'cyber attack', 'cyberattack', 'syn flood',
  'udp flood', 'http flood', 'amplification dns', 'cloudflare',
  'mitigation', 'protection réseau', 'network attack', 'traffic flood',
  'rate limiting', 'waf', 'web application firewall', 'reverse proxy',
  'load balancer', 'haute disponibilité', 'high availability',
  'cdn security', 'firewall', 'ids', 'ips', 'intrusion detection',
  'network security', 'bandwidth attack', 'volumetric attack',
  'layer 7', 'aws shield', 'azure ddos', 'google cloud armor',
  'snort', 'suricata', 'fail2ban', 'threat intelligence',
  'cyber resilience', 'incident response', 'ransomware', 'malware',
  'vulnerability', 'exploit', 'zero-day', 'cybersecurity', 'security breach',
]);

define('RSS_SPAM_KEYWORDS', [
  'offre emploi', "offre d'emploi", 'recrutement', 'recrute',
  'cdi', 'cdd', 'postuler', 'poste de', 'promo', 'discount',
]);

define('RSS_CACHE_DURATION', 43200);
define('RSS_CACHE_DIR',      __DIR__ . '/../cache/');
define('RSS_MAX_RECENTS',    12);
define('RSS_YEAR_MIN',       2025);

function rss_is_spam(string $t, string $r): bool {
  $t = mb_strtolower(strip_tags($t));
  $r = mb_strtolower(strip_tags($r));
  foreach (RSS_SPAM_KEYWORDS as $kw) { if (str_contains($t, $kw) || str_contains($r, $kw)) return true; }
  return false;
}

function rss_is_ddos_relevant(string $t, string $r): bool {
  $t = mb_strtolower(strip_tags($t));
  $r = mb_strtolower(strip_tags($r));
  foreach (RSS_DDOS_KEYWORDS as $kw) { if (str_contains($t, $kw) || str_contains($r, $kw)) return true; }
  return false;
}

function rss_curl_get(string $url): string|false {
  if (!function_exists('curl_init')) return false;
  $ch = curl_init();
  curl_setopt_array($ch, [
    CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 10,
    CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; PortfolioRSS/1.0)',
    CURLOPT_SSL_VERIFYPEER => false,
  ]);
  $result = curl_exec($ch); $error = curl_error($ch); curl_close($ch);
  if ($error) { error_log("cURL: $error"); return false; }
  return $result;
}

function rss_parse_feed(string $xml, string $nom, string $tag): array {
  $articles = [];
  $xml = preg_replace('/(<\/?)(\w+):([^>]*>)/', '$1$2_$3', $xml);
  libxml_use_internal_errors(true);
  $x = simplexml_load_string($xml);
  if ($x === false) return [];

  $items = isset($x->channel->item) ? [[$x->channel->item, 'rss']] : (isset($x->entry) ? [[$x->entry, 'atom']] : []);

  foreach ($items as [$list, $fmt]) {
    foreach ($list as $item) {
      if ($fmt === 'rss') {
        $titre  = html_entity_decode((string)$item->title, ENT_QUOTES|ENT_HTML5, 'UTF-8');
        $lien   = (string)$item->link;
        $ts     = strtotime((string)$item->pubDate) ?: time();
        $resume = strip_tags(html_entity_decode((string)$item->description, ENT_QUOTES|ENT_HTML5, 'UTF-8'));
      } else {
        $titre  = html_entity_decode((string)$item->title, ENT_QUOTES|ENT_HTML5, 'UTF-8');
        $lien   = (string)($item->link->attributes()['href'] ?? $item->link);
        $ts     = strtotime((string)($item->published ?? $item->updated ?? '')) ?: time();
        $resume = strip_tags(html_entity_decode((string)($item->summary ?? $item->content ?? ''), ENT_QUOTES|ENT_HTML5, 'UTF-8'));
      }
      $titre  = strip_tags($titre);
      $resume = mb_substr($resume, 0, 300) . (mb_strlen($resume) > 300 ? '…' : '');
      if (empty($titre) || empty($lien) || mb_strlen($titre) < 15) continue;
      if ((int)date('Y', $ts) < RSS_YEAR_MIN) continue;
      if (rss_is_spam($titre, $resume)) continue;
      if (!rss_is_ddos_relevant($titre, $resume)) continue;
      $articles[] = ['titre' => $titre, 'lien' => $lien, 'date' => date('d/m/Y', $ts), 'timestamp' => $ts, 'resume' => $resume, 'source' => $nom, 'tag' => $tag];
    }
  }
  return $articles;
}

function get_veille_articles(): array {
  global $RSS_SOURCES;
  $cache_file = RSS_CACHE_DIR . 'rss_ddos_cache.json';

  if (file_exists($cache_file) && (time() - filemtime($cache_file)) < RSS_CACHE_DURATION) {
    $cached = json_decode(file_get_contents($cache_file), true);
    if ($cached !== null) return $cached;
  }

  $tous = [];
  foreach ($RSS_SOURCES as $src) {
    $xml = rss_curl_get($src['url']);
    if ($xml === false) continue;
    $tous = array_merge($tous, rss_parse_feed($xml, $src['nom'], $src['tag']));
  }

  $liens = [];
  $tous  = array_filter($tous, function($a) use (&$liens) {
    if (in_array($a['lien'], $liens)) return false;
    $liens[] = $a['lien']; return true;
  });
  usort($tous, fn($a,$b) => $b['timestamp'] - $a['timestamp']);
  $tous = array_values($tous);

  if (empty($tous)) {
    if (file_exists($cache_file)) { $c = json_decode(file_get_contents($cache_file), true); if ($c) return $c; }
    return ['recents' => [], 'archives' => [], 'total' => 0, 'derniere_maj' => 'Mode hors ligne'];
  }

  $result = [
    'recents'      => array_slice($tous, 0, RSS_MAX_RECENTS),
    'archives'     => array_slice($tous, RSS_MAX_RECENTS),
    'total'        => count($tous),
    'derniere_maj' => date('d/m/Y à H:i'),
  ];

  if (!is_dir(RSS_CACHE_DIR)) mkdir(RSS_CACHE_DIR, 0755, true);
  file_put_contents($cache_file, json_encode($result, JSON_UNESCAPED_UNICODE));
  return $result;
}