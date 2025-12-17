<?php

    namespace App\Enums;

    enum PrioridadeSolicitacoes: string
    {
        case BAIXA = 'baixa';
        case MEDIA = 'media';
        case ALTA = 'alta';
        case URGENTE = 'urgente';
    }