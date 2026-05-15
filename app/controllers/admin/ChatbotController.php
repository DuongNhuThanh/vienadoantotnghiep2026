<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/chatbot.php';

class ChatbotController
{
    public $db;
    public $chatbot;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->chatbot = new Chatbot($this->db);
    }

    public function xuLyCauHoi($cauHoi){
        $kq = $this->chatbot->xuLyCauHoi($cauHoi);
        return $kq;
    }
}
?>
