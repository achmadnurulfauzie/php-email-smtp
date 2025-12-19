<?php

// =========================
// ENVIRONMENT LOADER UTILITY
// =========================
// Purpose: Load and retrieve environment variables from .env file
// without requiring Composer or external dependencies

class EnvLoader {
    private static array $variables = [];
    private static bool $loaded = false;

    /**
     * Load environment variables from .env file
     * 
     * @param string $filePath Path to the .env file
     * @return void
     */
    public static function load(string $filePath): void {
        if (self::$loaded || !file_exists($filePath)) {
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Skip comments
            if (strpos($line, '#') === 0) {
                continue;
            }

            // Parse KEY=VALUE format
            if (strpos($line, '=') !== false) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                if (in_array($value[0] ?? null, ['"', "'"])) {
                    $value = substr($value, 1, -1);
                }
                
                self::$variables[$key] = $value;
            }
        }

        self::$loaded = true;
    }

    /**
     * Retrieve environment variable value
     * 
     * @param string $key Environment variable key
     * @param mixed $default Default value if key not found
     * @return mixed Environment variable value or default
     */
    public static function get(string $key, mixed $default = null): mixed {
        return self::$variables[$key] ?? $default;
    }

    /**
     * Check if environment variable exists
     * 
     * @param string $key Environment variable key
     * @return bool True if variable exists
     */
    public static function has(string $key): bool {
        return isset(self::$variables[$key]);
    }

    /**
     * Set environment variable (runtime)
     * 
     * @param string $key Environment variable key
     * @param mixed $value Value to set
     * @return void
     */
    public static function set(string $key, mixed $value): void {
        self::$variables[$key] = $value;
    }

    /**
     * Get all loaded environment variables
     * 
     * @return array All environment variables
     */
    public static function getAll(): array {
        return self::$variables;
    }
}