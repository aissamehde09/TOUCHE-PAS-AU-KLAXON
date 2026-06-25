<?php
declare(strict_types=1);
namespace App\Core;
use DateTimeImmutable;

/** Centralise les validations métier des formulaires. */
final class Validator
{
    /**
     * @param array<string,mixed> $data
     * @return array<string,string>
     */
    public static function trip(array $data): array
    {
        $errors = [];
        $departureAgency = filter_var($data['agence_depart_id'] ?? null, FILTER_VALIDATE_INT);
        $arrivalAgency = filter_var($data['agence_arrivee_id'] ?? null, FILTER_VALIDATE_INT);
        $total = filter_var($data['places_totales'] ?? null, FILTER_VALIDATE_INT);
        $available = filter_var($data['places_disponibles'] ?? null, FILTER_VALIDATE_INT);
        $departure = self::date((string) ($data['date_depart'] ?? ''));
        $arrival = self::date((string) ($data['date_arrivee'] ?? ''));
        if ($departureAgency === false || $arrivalAgency === false) { $errors['agences'] = 'Sélectionnez des agences valides.'; }
        elseif ($departureAgency === $arrivalAgency) { $errors['agences'] = 'Les agences de départ et d’arrivée doivent être différentes.'; }
        if ($departure === null || $arrival === null) { $errors['dates'] = 'Renseignez des dates et heures valides.'; }
        elseif ($arrival <= $departure) { $errors['dates'] = 'L’arrivée doit être postérieure au départ.'; }
        if ($total === false || $total < 1 || $total > 99) { $errors['places_totales'] = 'Le total doit être compris entre 1 et 99.'; }
        if ($available === false || $available < 0 || ($total !== false && $available > $total)) { $errors['places_disponibles'] = 'Les places disponibles doivent être comprises entre 0 et le total.'; }
        return $errors;
    }

    /**
     * @param array<string,mixed> $data
     * @return array<string,string>
     */
    public static function agency(array $data): array
    {
        $city = trim((string) ($data['ville'] ?? ''));
        return $city === '' || mb_strlen($city) > 100 ? ['ville' => 'La ville est obligatoire et limitée à 100 caractères.'] : [];
    }

    /** Convertit une date HTML locale en objet strict. */
    private static function date(string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
        return $date !== false && $date->format('Y-m-d\TH:i') === $value ? $date : null;
    }
}
