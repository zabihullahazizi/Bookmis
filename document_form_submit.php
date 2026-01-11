<?php 
if(isset($_GET["action"]) && $_GET["action"] === "insertData") {
    
    header('Content-Type: application/json; charset=utf-8');

    if (!isset($_GET['action']) || $_GET['action'] !== 'insertData') {
        echo json_encode(['status' => 'error', 'message' => 'درخواست نامعتبر']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['status' => 'error', 'message' => 'متد نامعتبر']);
        exit;
    }

    $requiredFields = [
    'receiver_administration_id',
    'receiver_department_id',
    'sender_administration_id',
    'sender_department_id',
    'maktoob_number',
    'file_id'
    ];

    foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode([
            'status' => 'error',
            'message' => "فیلد {$field} الزامی است"
        ]);
        exit;
        }
    }

    if (!isset($_FILES['document_link']) || $_FILES['document_link']['error'] !== 0) {
        echo json_encode(['status' => 'error', 'message' => 'فایل PDF انتخاب نشده است']);
        exit;
    }  
    
    $allowedTypes = ['application/pdf'];
    if (!in_array($_FILES['document_link']['type'], $allowedTypes)) {
        echo json_encode(['status' => 'error', 'message' => 'فرمت فایل باید PDF باشد']);
        exit;
    }

    $uploadDir = 'uploads/documents/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . '_' . basename($_FILES['document_link']['name']);
    $filePath = $uploadDir . $fileName;

    if (!move_uploaded_file($_FILES['document_link']['tmp_name'], $filePath)) {
        echo json_encode(['status' => 'error', 'message' => 'خطا در آپلود فایل']);
        exit;
    }

    $data = [
    ':receiver_administration_id' => $_POST['receiver_administration_id'],
    ':receiver_department_id'     => $_POST['receiver_department_id'],
    ':sender_administration_id'   => $_POST['sender_administration_id'],
    ':sender_department_id'       => $_POST['sender_department_id'],
    ':document_type'              => $_POST['document_type'] ?? null,
    ':maktoob_type'               => $_POST['maktoob_type'] ?? null,
    ':maktoob_number'             => $_POST['maktoob_number'],
    ':rasidat_number'             => $_POST['rasidat_number'] ?? null,
    ':maktoob_proirity'           => $_POST['maktoob_proirity'] ?? null,
    ':send_date'                  => $_POST['send_date'] ?? null,
    ':receive_date'               => $_POST['receive_date'] ?? null,
    ':document_title'             => $_POST['document_title'] ?? null,
    ':is_inside'                  => $_POST['is_inside'] ?? null,
    ':signatory_name'             => $_POST['signatory_name'] ?? null,
    ':signatory_position'         => $_POST['signatory_position'] ?? null,
    ':file_id'                    => $_POST['file_id'],
    ':document_link'              => $fileName
    ];

    require_once './controllers/documentController.php';
    $documentController = new DocumentController();

}
