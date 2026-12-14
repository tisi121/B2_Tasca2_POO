<?php

/**
 * Centralitza les validacions dels formularis i de les rutes.
 */
class Validator
{
    /**
     * Retalla el nom i retorna un missatge quan no compleix les regles.
     */
    public function validateName($value): array
    {
        if (!is_string($value)) {
            return [
                'value' => '',
                'input' => '',
                'error' => 'El nom de la tasca no és vàlid.',
            ];
        }

        $nom = trim($value);

        if ($nom === '') {
            return [
                'value' => $nom,
                'input' => $value,
                'error' => 'El nom de la tasca és obligatori.',
            ];
        }

        if (mb_strlen($nom, 'UTF-8') > 255) {
            return [
                'value' => $nom,
                'input' => $value,
                'error' => 'El nom no pot tenir més de 255 caràcters.',
            ];
        }

        return [
            'value' => $nom,
            'input' => $value,
            'error' => null,
        ];
    }

    /**
     * Retorna l'identificador positiu o null si el paràmetre no és vàlid.
     */
    public function validateId($value): ?int
    {
        if (!is_string($value) && !is_int($value)) {
            return null;
        }

        $id = filter_var($value, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            return null;
        }

        return $id;
    }
}