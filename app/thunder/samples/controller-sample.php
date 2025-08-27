<?php 


namespace Controller;
defined('ROOTPATH') OR exit('Access Denied!');


// authorizeUser(['admin']);
use \Core\Controller;
class {CLASSNAME}Controller
{
	use Controller;

	public function index()
	{
		
		$data = [
			'title' => APP_NAME.' | Home',
		];
		// call the view() method to display the view file
		
		view('{classname}', $data);
    }
	

}

