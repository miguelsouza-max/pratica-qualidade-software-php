<?php

class Media
{

    public function calcularMedia($notas)
    {

        if (empty($notas)) {
            throw new InvalidArgumentException("Lista de notas não pode ser vazia.");
        }

        $soma = 0;

        foreach ($notas as $nota) {
            $soma += $nota;
        }

        return $soma / count($notas);
    }
}
