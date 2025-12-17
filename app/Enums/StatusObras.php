<?php

    namespace App\Enums;

    enum StatusObras: string
    {
        case PENDENTE = 'pendente';
        case INICIADO = 'iniciado';
        case PARALIZADA = 'paralizada';
        case FINALIZADO = 'finalizado';
    }