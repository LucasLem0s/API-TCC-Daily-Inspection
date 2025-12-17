<?php

    namespace App\Enums;

    enum StatusFuncionarios: string
    {
        case ATIVO = 'ativo';
        case INATIVO = 'inativo';
        case FERIAS = 'ferias';
    }