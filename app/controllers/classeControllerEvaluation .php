<?php

class ControllerEvaluation
{
    public function connexion(): void
    {
        require_once dirname(__DIR__) . '/views/connexion.html.php';
    }

    public function enregistrerNote(): void
    {
       

        require_once dirname(__DIR__) . '/views/saisieNote.html.php';
    }
}