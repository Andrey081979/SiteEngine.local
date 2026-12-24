<?php 

class Mail extends AbstractMail {

    public function __constract() {
        parent::__constract(new View(Config::DIR_EMAILS), Config::ADM_EMAIL);
        $this->setFromName(Config::ADM_NAME);
    }

}

?>