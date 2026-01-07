<?php
namespace App\Entity\Enum;
enum StatutDemande: string
{
    case EN_ATTENTE = 'EN_ATTENTE';
    case VALIDEE = 'VALIDEE';
    case REFUSEE = 'REFUSEE';
}
