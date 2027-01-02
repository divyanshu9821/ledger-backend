<?php
declare(strict_types=1);

use infra\mssql\SqlServer;
use infra\Sms;
use modules\auth\AuthRepository;
use modules\auth\AuthService;
use modules\clients\ClientRepository;
use modules\clients\ClientService;
use modules\transactions\TransactionMapper;
use modules\transactions\TransactionRepository;
use modules\transactions\TransactionService;
use modules\users\UserRepository;

header('Content-Type: application/json; charset=utf-8');

$pdo = SqlServer::connect(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_NAME') ?: 'clientLedger',
    getenv('DB_USER') ?: 'sa',
    getenv('DB_PASS') ?: 'sql@2012'
);

$userRepo = new UserRepository($pdo);
$authRepo = new AuthRepository($pdo);
$clientRepo = new ClientRepository($pdo);
$txRepo = new TransactionRepository($pdo);

$authService = new AuthService($userRepo, $authRepo, new Sms());
$clientService = new ClientService($clientRepo);
$txService = new TransactionService($txRepo);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$rawBody = file_get_contents('php://input') ?: '';
$body = $rawBody !== '' ? (json_decode($rawBody, true) ?? []) : [];
try {
    // POST /SendOtp?mobileNo=...
    if ($method === 'POST' && $path === '/SendOtp') {
        $mobileNo = (string) ($_GET['mobileNo'] ?? $body['mobileNo'] ?? '');
        $authService->initiateOtp($mobileNo);
        echo json_encode(['ok' => true]);
        exit;
    }

    // POST /OTPValidation -> expects { Data: { UserId, ManageClient, ManageTransaction } }
    if ($method === 'POST' && $path === '/OTPValidation') {
        $mobileNo = (string) ($body['MobileNo'] ?? '');
        $otp = (string) ($body['Otp'] ?? '');
        $user = $authService->validateOtpAndReturnUserModel($mobileNo, $otp);
        echo json_encode([
            'Data' => [
                'UserId' => $user['id'],
                'ManageClient' => $user['canManageClients'],
                'ManageTransaction' => $user['canManageTransactions'],
            ],
        ]);
        exit;
    }

    // GET /GetPartyListByUserId?userId=...
    if ($method === 'GET' && $path === '/GetPartyListByUserId') {
        $rows = $clientService->list(500, 0);
        $data = array_map(static fn(array $c): array => [
            'PartyId' => $c['id'],
            'Name' => $c['name'],
            'PhoneNo' => $c['phoneNumber'],
            'Address' => $c['address'],
            'City' => $c['city'],
            'State' => $c['state'],
            'StateId' => '',
            'PanNo' => $c['pan'],
            'AdhaarNo' => $c['aadhar'],
            'PartyType' => $c['canReceiveAnonymous'] ? 'ANON' : 'STD',
            'GstNo' => $c['gst'],
            'Balance' => 0,
            'ActiveFlag' => 'A',
        ], $rows);
        echo json_encode(['Data' => $data]);
        exit;
    }

    // POST /InsertParty (ActionType: 'I' = create, 'E' = update)
    if ($method === 'POST' && $path === '/InsertParty') {
        $action = (string) ($body['ActionType'] ?? 'I');
        $actorId = (int) ($body['UserId'] ?? 0);
        $mapped = [
            'name' => $body['Name'] ?? '',
            'phoneNumber' => $body['PhoneNo'] ?? '',
            'address' => $body['Address'] ?? '',
            'city' => $body['City'] ?? '',
            'state' => $body['StateId'] ?? $body['State'] ?? '',
            'pan' => $body['PanNo'] ?? null,
            'aadhar' => $body['AdhaarNo'] ?? null,
            'gst' => $body['GstNo'] ?? null,
            'canReceiveAnonymous' => ($body['PartyType'] ?? '') === 'ANON',
        ];
        if ($action === 'E') {
            $clientId = (int) ($body['PartyId'] ?? 0);
            $res = $clientService->update($clientId, $mapped);
        } else {
            $res = $clientService->create($actorId, $mapped);
        }
        echo json_encode(['Data' => $res]);
        exit;
    }

    // GET /GetStateList
    if ($method === 'GET' && $path === '/GetStateList') {
        echo json_encode(['Data' => []]);
        exit;
    }

    // POST /InsertPayment
    if ($method === 'POST' && $path === '/InsertPayment') {
        $actorId = (int) ($body['UserId'] ?? 0);
        $payeeId = (int) ($body['PartyId'] ?? 0);
        $payerId = isset($body['PayerId']) && $body['PayerId'] !== '' ? (int) $body['PayerId'] : null;
        $amount = (float) ($body['Payment'] ?? 0);
        $pct = (float) ($body['Percentage'] ?? 0);

        $tx = $txRepo->insert($actorId, $payerId, $payeeId, $amount, $pct);
        echo json_encode(['Data' => $tx]);
        exit;
    }

    // GET /PartyLedger?partyId=...&fromDate=...&toDate=...
    if ($method === 'GET' && $path === '/PartyLedger') {
        $partyId = (int) ($_GET['partyId'] ?? 0);
        $rows = $txRepo->statementByClientId($partyId);
        $data = array_map(static function (array $r) use ($partyId): array {
            $dto = TransactionMapper::toDto($r);
            $isSent = ($dto['direction'] ?? '') === 'sent';
            return [
                'PartyId' => $partyId,
                'Name' => '',
                'PayerId' => $dto['payerId'],
                'Dated' => $dto['createdAt'],
                'RefId' => $dto['id'],
                'Remarks' => '',
                'Balance' => 0,
                'AmtCredit' => $isSent ? 0 : $dto['netPayable'],
                'AmtDebit' => $isSent ? $dto['netPayable'] : 0,
                'Percentage' => $dto['deductionPercentage'],
                'DeductionAmt' => $dto['deductionAmount'],
                'NetAmt' => $dto['netPayable'],
            ];
        }, $rows);
        echo json_encode(['Data' => $data]);
        exit;
    }

    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
