<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Recursively substitutes {{variable}} placeholders inside NicheBlueprint JSON templates.
 */
final readonly class BlueprintVariableResolver
{
    /**
     * Resolve all string placeholders inside a nested template array.
     *
     * @param  array<string, mixed>  $template
     * @param  array<string, string>  $variables
     * @return array<string, mixed>
     */
    public function resolveArray(array $template, array $variables): array
    {
        $resolved = [];

        foreach ($template as $key => $value) {
            if (is_array($value)) {
                $resolved[$key] = $this->resolveArray($value, $variables);

                continue;
            }

            if (is_string($value)) {
                $resolved[$key] = $this->resolveString($value, $variables);

                continue;
            }

            $resolved[$key] = $value;
        }

        return $resolved;
    }

    /**
     * @param  array<string, string>  $variables
     */
    public function resolveString(string $text, array $variables): string
    {
        $search = [];
        $replace = [];

        foreach ($variables as $key => $val) {
            $search[] = '{{'.$key.'}}';
            $replace[] = $val;
        }

        return str_replace($search, $replace, $text);
    }
}
