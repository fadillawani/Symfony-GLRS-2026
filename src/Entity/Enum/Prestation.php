<?php
namespace App\Entity\Enum;
enum Prestation: string
{
    case CONSULTATION = 'CONSULTATION';
    case CONTROLE = 'CONTROLE';
    case URGENCE = 'URGENCE';
}
