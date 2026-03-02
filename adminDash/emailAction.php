<?php
require_once(__DIR__ . '/vendor/autoload.php');
$email = $_GET['email'];
echo $email;
$config = SendinBlue\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', $apiKey = "YOUR_API_KEY_HERE");
$apiInstance = new SendinBlue\Client\Api\TransactionalEmailsApi(
    new GuzzleHttp\Client(),
    $config
);
$sendSmtpEmail = new \SendinBlue\Client\Model\SendSmtpEmail();
$sendSmtpEmail['subject'] = 'Notice';
$sendSmtpEmail['htmlContent'] = '<html><body><h1>This is final test</h1></body></html>';
$sendSmtpEmail['sender'] = array('name' => 'Chatrapur Primary School', 'email' => 'baust.cse.200201008@gmail.com');
$sendSmtpEmail['to'] = array(
    array('email' => $email, 'name' => 'Teacher')
);
try {
    $result = $apiInstance->sendTransacEmail($sendSmtpEmail);
    print_r($result);
    echo "EMAIL SENT";
} catch (Exception $e) {
    echo 'Exception when calling TransactionalEmailsApi->sendTransacEmail: ', $e->getMessage(), PHP_EOL;
}
