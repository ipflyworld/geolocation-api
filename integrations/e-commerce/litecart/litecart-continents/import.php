<?php
// Only run from a private folder. The default mode is read-only.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$apply = in_array('--apply',$argv,true);
$country = '';
foreach (array_slice($argv,1) as $opt) {
    if ($opt === '--apply') continue;
    if (!preg_match('/^--country=([A-Z]{2})$/D',$opt,$m)) die("Expected --country=CA or --apply\n");
    $country = $m[1];
}
$prefix = getenv('LITECART_PREFIX');
if ($prefix === false) $prefix = 'lc_';
if (!preg_match('/^[a-zA-Z0-9_]*$/D',$prefix)) die("Invalid table prefix\n");
$dsn = (string)getenv('LITECART_DSN');
if (!str_starts_with($dsn,'mysql:') || !str_contains($dsn,'dbname=')) {
    fwrite(STDERR,"Set LITECART_DSN to a MySQL PDO DSN with dbname, LITECART_USER and LITECART_PASSWORD.\n");
    exit(1);
}
$added = ['geo_zones'=>0,'zones_to_geo_zones'=>0,'zones'=>0];
$seen = $missing = 0;
try {
    $db = new PDO($dsn,getenv('LITECART_USER'),getenv('LITECART_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $countries = array_fill_keys($db->query("SELECT iso_code_2 FROM {$prefix}countries")->fetchAll(PDO::FETCH_COLUMN),true);
    if ($country !== '' && !isset($countries[$country])) throw new RuntimeException('Unknown country');
    $continents = 'continents' === 'continents';
    $groups = [];
    if ($continents) {
        foreach ($db->query("SELECT id,code FROM {$prefix}geo_zones") as $entry) {
            if (!str_starts_with($entry['code'],'IPFLY-')) continue;
            if (isset($groups[$entry['code']])) throw new RuntimeException('Ambiguous group');
            $groups[$entry['code']] = (int)$entry['id'];
        }
        $find = $db->prepare("SELECT id FROM {$prefix}zones_to_geo_zones WHERE geo_zone_id=? AND country_code=? AND zone_code='' AND city=''");
        if ($apply) {
            $create = $db->prepare("INSERT INTO {$prefix}geo_zones (code,name,description,date_created,date_updated) VALUES (?,?,'IPFly continent',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)");
            $link = $db->prepare("INSERT INTO {$prefix}zones_to_geo_zones (geo_zone_id,country_code,zone_code,city,date_created,date_updated) VALUES (?,?,'','',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)");
        }
    } else {
        $find = $db->prepare("SELECT id FROM {$prefix}zones WHERE country_code=? AND (code=? OR name=?)");
        if ($apply) $insert = $db->prepare("INSERT INTO {$prefix}zones (country_code,code,name,date_created,date_updated) VALUES (?,?,?,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)");
    }
    $file = fopen(__DIR__.'/continents.csv','r');
    $fields = fgetcsv($file,0,',','"','');
    $plannedCodes = $plannedNames = [];
    while (($line = fgetcsv($file,0,',','"','')) !== false) {
        $row = array_combine($fields,$line);
        $cc = $row['country_code'];
        if ($country !== '' && $country !== $cc) continue;
        if (!isset($countries[$cc])) { ++$missing; continue; }
        if ($continents) {
            $code = 'IPFLY-'.$row['continent_code'];
            if (!isset($groups[$code])) {
                $id = 0;
                if ($apply) {
                    $create->execute([$code,'IPFly '.$row['continent']]);
                    $id = (int)$db->lastInsertId();
                    if (!$id) throw new RuntimeException('No ID');
                }
                $groups[$code] = $id;
                ++$added['geo_zones'];
            }
            $id = $groups[$code];
            if ($id) {
                $find->execute([$id,$cc]);
                if ($find->fetchColumn() !== false) { ++$seen; continue; }
            }
            if ($apply) $link->execute([$id,$cc]);
            ++$added['zones_to_geo_zones'];
        } else {
            $values = [$cc,$row['code'],$row['name']];
            $nameKey = strtolower($row['name']);
            if (isset($plannedCodes[$cc][$row['code']]) || isset($plannedNames[$cc][$nameKey])) {
                ++$seen;
                continue;
            }
            $find->execute($values);
            if ($find->fetchColumn() !== false) { ++$seen; continue; }
            $plannedCodes[$cc][$row['code']] = $plannedNames[$cc][$nameKey] = true;
            if ($apply) $insert->execute($values);
            ++$added['zones'];
        }
    }
    echo json_encode(['mode'=>$apply?'inserted':'preview','new_rows'=>$added,'existing'=>$seen,'missing_country_rows'=>$missing],JSON_PRETTY_PRINT).PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR,"Import stopped. Check the CSV, schema, connection and permissions. ".($apply?'Earlier inserts may remain. Run a preview before retrying.':'No writes requested.')."\n");
    exit(1);
}
