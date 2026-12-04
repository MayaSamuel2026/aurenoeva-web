<?php
declare(strict_types=1);
require dirname(__DIR__) . '/_form_common.php';

if (!aur_revenue_event([
    'event_id'=>'recommendation:qualification',
    'event_type'=>'RECOMMENDATION_SHOWN',
    'subject_key'=>'QUALIFICATION',
    'metadata'=>['surface'=>'qualification','result_count'=>1]
])) {
    fwrite(STDERR, "direct revenue event failed\n");
    exit(1);
}

if (!aur_enquiry_ledger_append([
    'event'=>'REQUIREMENT_CAPTURED',
    'reference'=>'AUR-GATE-REVENUE',
    'requirement_contract_id'=>'AUR-REQ-GATE-REVENUE',
    'core'=>['bound'=>true]
])) {
    fwrite(STDERR, "ledger append failed\n");
    exit(1);
}

$path=getenv('AURENOEVA_ENQUIRY_LEDGER_DIR').'/requirements-'.gmdate('Y-m').'.jsonl';
$rows=array_map(fn($line)=>json_decode($line,true,512,JSON_THROW_ON_ERROR),file($path,FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES));
$events=array_column($rows,'event');
$revenue=array_values(array_filter($events,fn($e)=>$e['event']==='REVENUE_EVENT'));
if(count($rows)!==3 || count($revenue)!==2 ||
    $revenue[0]['revenue_event']['event_type']!=='RECOMMENDATION_SHOWN' ||
    $revenue[1]['revenue_event']['event_type']!=='ENQUIRY_SUBMITTED') {
    throw new RuntimeException('local_revenue_ledger_contract_failed');
}
echo "PASS Aurenoeva local revenue ledger\n";
