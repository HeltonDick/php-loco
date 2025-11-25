<?php
// Code for CPF validation and formatting
class Cpf
{
    private string $value;

    public function __construct(string $value)
    {
        $cleanCpf = preg_replace('/\D/', '', $value);

        if (!$this->isValid($cleanCpf)) {
            throw new InvalidArgumentException("CPF inválido.");
        }

        $this->value = $cleanCpf;
    }

    public function getValue(): string
    {
        return $this->format();
    }

    private function isValid(string $cpf): bool
    {
        // Tamanho inválido
        if (strlen($cpf) !== 11) return false;

        // Evita CPFs como 00000000000, 11111111111, etc.
        if (preg_match('/(\d)\1{10}/', $cpf)) return false;

        // Validação dos dígitos verificadores
        for ($t = 9; $t < 11; $t++) {
            $sum = 0;
            for ($c = 0; $c < $t; $c++) {
                $sum += $cpf[$c] * (($t + 1) - $c);
            }
            $digit = ((10 * $sum) % 11) % 10;
            if ($cpf[$t] != $digit) return false;
        }

        return true;
    }

    private function format(): string
    {
        return substr($this->value, 0, 3) . '.' .
               substr($this->value, 3, 3) . '.' .
               substr($this->value, 6, 3) . '-' .
               substr($this->value, 9, 2);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }
}

