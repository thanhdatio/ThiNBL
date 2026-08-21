<?php
// Đổi localhost thành db (tên container MySQL) để web và database trong Docker nói chuyện được với nhau
define("host_name", "db");
define("db_user", "root");
define("db_password", "root1772005");
define("db_name", "tracnghiemonline");
define("app_path", "");
// Thêm cổng 8888 vào đường dẫn
define("login_path", "http://localhost:8888/auth/signin");
define("brand_name", "eVidifi");
define("brand_full_name", "Công ty TNHH MTV Quản lý và Khai thác đường ô tô cao tốc Hà Nội - Hải Phòng");

$GLOBALS['google_oauth_admin_emails'] = [
	'truongnam0304@gmail.com',
];

function isGoogleOAuthAdminEmail($email)
{
	$email = strtolower(trim($email));
	$allowedEmails = $GLOBALS['google_oauth_admin_emails'] ?? [];
	$allowedEmails = array_map('strtolower', $allowedEmails);
	return in_array($email, $allowedEmails, true);
}

function getGoogleOAuthDefaultRole($email)
{
	return isGoogleOAuthAdminEmail($email) ? 1 : 11;
}