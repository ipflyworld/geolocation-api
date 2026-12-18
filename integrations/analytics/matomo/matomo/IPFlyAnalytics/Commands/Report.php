<?php
namespace Piwik\Plugins\IPFlyAnalytics\Commands;

use Piwik\Common;
use Piwik\Db;
use Piwik\Plugin\ConsoleCommand;
use Symfony\Component\Console\Output\OutputInterface;

class Report extends ConsoleCommand
{
    protected function configure()
    {
        $this->setName('ipfly:report');
        $this->setDescription('Read the most visited IP addresses for a UTC day and report network signals as JSON.');
        $this->addRequiredArgument('site', 'Matomo site ID');
        $this->addRequiredArgument('day', 'UTC day in YYYY-MM-DD format');
        $this->addRequiredValueOption('limit', null, 'Maximum address groups to examine (1 to 500)', '25');
    }

    protected function doExecute(): int
    {
        $input = $this->getInput();
        $site = filter_var($input->getArgument('site'), FILTER_VALIDATE_INT);
        $limit = filter_var($input->getOption('limit'), FILTER_VALIDATE_INT);
        $day = $input->getArgument('day');
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $day, new \DateTimeZone('UTC'));
        $key = trim((string)getenv('IPFLY_TOKEN'));
        if (!$date || $date->format('Y-m-d') !== $day || $site < 1 || $limit < 1 || $limit > 500 || !$key || !function_exists('curl_init')) {
            $this->getOutput()->writeln('<error>Check site ID, UTC date, limit, PHP cURL and IPFLY_TOKEN.</error>');
            return 1;
        }
        $table = Common::prefixTable('log_visit');
        $rows = Db::fetchAll(
            "SELECT location_ip, COUNT(*) AS visits FROM $table
             WHERE idsite = ? AND visit_last_action_time >= ? AND visit_last_action_time < ?
             GROUP BY location_ip ORDER BY visits DESC, location_ip LIMIT $limit",
            [$site, $day.' 00:00:00', $date->modify('+1 day')->format('Y-m-d H:i:s')]
        );
        $report = ['site'=>$site, 'utc_day'=>$day, 'limit'=>$limit, 'skipped_groups'=>0, 'rows'=>[]];
        foreach ($rows as $row) {
            $packed = (string)$row['location_ip'];
            if (strlen($packed) === 16 && substr($packed,0,12) === str_repeat("\0",10)."\xff\xff") {
                $packed = substr($packed,12);
            }
            $ip = in_array(strlen($packed),[4,16],true) ? inet_ntop($packed) : false;
            if (!$ip || !filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_GLOBAL_RANGE)
                || (strlen($packed) === 4 && ord($packed[0]) >= 224) || ord($packed[0]) === 255) {
                ++$report['skipped_groups'];
                continue;
            }
            if ($report['rows']) usleep(250000);
            $data = $this->lookup($ip,$key);
            if (!$data) {
                $this->getOutput()->writeln('<error>Report stopped. Check IPFly access, quota and connectivity.</error>');
                return 1;
            }
            $report['rows'][] = self::summarize($data,(int)$row['visits']);
        }
        $this->getOutput()->writeln(json_encode($report,JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE),OutputInterface::OUTPUT_RAW);
        return 0;
    }

    private const GEO = ['country_code2','country_name','state_prov','city'];
    private const NETWORK = ['asn.asn','asn.name','asn.domain','asn.type','company.name','company.domain','company.type'];
    private const FLAGS = ['is_proxy','is_vpn','is_tor','is_datacenter','is_icloud_relay','is_anonymous','is_threat','is_known_abuser','is_known_attacker'];

    protected function lookup(string $ip,string $key): ?array
    {
        $fields = array_merge(self::GEO,self::NETWORK,array_map(static fn($flag)=>'security.'.$flag,self::FLAGS));
        $query = http_build_query(['token'=>$key,'ip'=>$ip,'include'=>'security','fields'=>implode(',',$fields)]);
        $ch = curl_init('https://ipfly.world/api?'.$query);
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>2,CURLOPT_TIMEOUT=>5,CURLOPT_FOLLOWLOCATION=>false]);
        $body = curl_exec($ch);
        if (!is_string($body) || curl_getinfo($ch,CURLINFO_HTTP_CODE) !== 200 || strlen($body)>65536) return null;
        $data = json_decode($body,true);
        return is_array($data) && !isset($data['error']) ? $data : null;
    }

    public static function summarize(array $data,int $visits): array
    {
        $entry = ['visits'=>$visits];
        foreach (self::GEO as $field) {
            $entry[$field] = is_string($data[$field] ?? null) ? $data[$field] : null;
        }
        foreach (self::NETWORK as $field) {
            [$group,$name] = explode('.',$field);
            $value = $data[$group][$name] ?? null;
            $entry[$group][$name] = is_scalar($value) ? (string)$value : null;
        }
        foreach (self::FLAGS as $flag) {
            $value = $data['security'][$flag] ?? null;
            $entry['security'][$flag] = is_bool($value) ? $value : null;
        }
        return $entry;
    }
}
