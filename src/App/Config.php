<?php namespace Pauldro\Minicli\v2\App;
// Minicli Config
use Minicli\Config as MinicliConfig;


class Config extends MinicliConfig {
    public function __set(string $name, string $value): void
    {
        if ($name == 'debug') {
            $value = strtolower($value) == 'true';
        }
        $this->config[$name] = $value;
    }
}