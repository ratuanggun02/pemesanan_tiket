<?php
class Validator
{
    private array $errors = [];

    public function required(string $field, $value, string $label): self
    {
        if (trim((string) $value) === '') {
            $this->errors[$field] = "{$label} wajib diisi.";
        }
        return $this;
    }

    public function email(string $field, $value, string $label): self
    {
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label} tidak valid.";
        }
        return $this;
    }

    public function numeric(string $field, $value, string $label): self
    {
        if ($value !== '' && !is_numeric($value)) {
            $this->errors[$field] = "{$label} harus berupa angka.";
        }
        return $this;
    }

    public function min(string $field, $value, int $min, string $label): self
    {
        if (strlen((string) $value) < $min) {
            $this->errors[$field] = "{$label} minimal {$min} karakter.";
        }
        return $this;
    }

    public function digits(string $field, $value, int $len, string $label): self
    {
        if ($value !== '' && (!ctype_digit((string) $value) || strlen((string) $value) !== $len)) {
            $this->errors[$field] = "{$label} harus berupa {$len} digit angka.";
        }
        return $this;
    }

    public function fails(): bool
    {
        return count($this->errors) > 0;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public static function validateUpload(array $file, int $maxSizeKB = 2048): array
    {
        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        $errors = [];

        if ($file['error'] !== UPLOAD_ERR_OK && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Terjadi kesalahan saat upload file.';
        }
        if ($file['error'] === UPLOAD_ERR_OK) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowed, true)) {
                $errors[] = 'Format file harus JPG atau PNG.';
            }
            if ($file['size'] > $maxSizeKB * 1024) {
                $errors[] = "Ukuran file maksimal {$maxSizeKB}KB.";
            }
        }
        return $errors;
    }
}
