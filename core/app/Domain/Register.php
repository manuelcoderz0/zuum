<?php

namespace App\Domain;

class Register{

	public $tld;
	public $alias;
	public $domain;
	public $request;
	public $command;
	public $singleSearch = false;

	public function __construct($alias){		
		$this->alias = $alias;
	}

	public function run(){
		$getFile =  $this->getApiMethods($this->alias);

		$object = new $getFile($this->domain);
		$command = $this->command;

		$object->request = $this->request;
		$object->domain = $this->domain;
		$object->singleSearch = $this->singleSearch;

		if($this->tld){
			$object->tld = $this->tld;	
		}

		return $object->$command();
	}

	protected function getApiMethods($alias){

		$methods = [
			'Namecheap'=> Registers\Namecheap::class,
			'Resell'=> Registers\Resell::class,
			'Namesilo'=> Registers\Namesilo::class,
			'Custom'=> Registers\Custom::class,
			'Connect'=> Registers\Connect::class,
			'CoCCA'=> Registers\CoCCA::class
		];

		return $methods[$alias];
	}


}

