<?php


namespace Controller;
defined('ROOTPATH') or exit('Access Denied!');


use \Core\Controller;
setSecurityHeaders();
// authorizeUser(['admin']);
class LogoutController
{

	use Controller;
	public function index()
	{
		if (!empty($_SESSION['USER'])) {
			$userId = $_SESSION['USER']['id'] ?? null;
			$username = $_SESSION['USER']['username'] ?? null;
			$this->logLogout($userId, $username);
		}
		if (!empty($_SESSION['USER']))
			unset($_SESSION['USER']);


		redirect('home');
	}
	private function logLogout($userId, $username = null)
	{
		$description = $username ? "User '{$username}' logged out" : "User logged in";
		logUserActivity($userId, 'logout', $description);
	}

}

