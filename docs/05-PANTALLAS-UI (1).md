# 04. Algoritmo de compatibilidad

Este documento es la fuente de verdad del cálculo. Todo vive en `app/Services/Compatibility/`. Ningún controlador ni componente calcula compatibilidad por su cuenta.

El cálculo tiene dos partes:

1. **Filtros obligatorios**: si un par de perfiles no pasa alguno, no se ven entre sí (ni en el feed ni por URL).
2. **Puntaje ponderado**: de 0 a 100, suma de criterios con peso.

El puntaje es **simétrico**: `score(A, B) === score(B, A)`. Lo que cambia según quién mira son solo las frases de la explicación.

## 1. Filtros obligatorios

`passesHardFilters(RoomieProfile $a, RoomieProfile $b): bool` devuelve `true` solo si se cumplen todos:

### 1.1 Distintos y activos
`$a->id !== $b->id`, y ambos con `is_active = true`.

### 1.2 Tipos compatibles

| | seeking_room | offering_room | seeking_partner |
|---|---|---|---|
| **seeking_room** | no | sí | no |
| **offering_room** | sí | no | sí |
| **seeking_partner** | no | sí | sí |

### 1.3 Presupuesto
- Si uno de los dos tiene cuarto (`offering_room`): `room_rent <= budget_max * 1.10` del otro. Se permite hasta 10% arriba del máximo.
- Si ninguno tiene cuarto: los rangos se traslapan: `a.budget_min <= b.budget_max && b.budget_min <= a.budget_max`.

### 1.4 Colonia
- Si uno tiene cuarto: la colonia del cuarto está en las colonias preferidas del otro, **o** el otro no tiene colonias preferidas (significa "cualquiera").
- Si ninguno tiene cuarto: comparten al menos una colonia preferida, **o** alguno de los dos no tiene colonias preferidas.

### 1.5 Mascotas
Falla si `a.has_pets && !b.accepts_pets`, o si `b.has_pets && !a.accepts_pets`.

### 1.6 Tabaco
Falla si `a.smokes && !b.accepts_smokers`, o si `b.smokes && !a.accepts_smokers`.

### 1.7 Preferencia de género
Falla si `a.roommate_gender_preference !== any` y `b.gender` no coincide con esa preferencia, o lo mismo en sentido inverso. (`female` exige `gender = female`; `male` exige `gender = male`.)

## 2. Puntaje ponderado

Cada criterio produce un **factor** entre 0 y 1. Los puntos del criterio son `peso × factor`. El puntaje final es la suma, redondeada con `round()` de PHP a entero.

| Clave | Etiqueta | Peso |
|---|---|---|
| `schedule` | Horario | 20 |
| `cleanliness` | Orden y limpieza | 20 |
| `budget` | Presupuesto | 15 |
| `parties` | Reuniones en casa | 15 |
| `guests` | Visitas | 10 |
| `move_in` | Fecha de mudanza | 10 |
| `home_office` | Trabajo desde casa | 5 |
| `age` | Edad | 5 |
| | **Total** | **100** |

Guarda los pesos como constante en `CompatibilityService` para poder ajustarlos en un solo lugar.

### 2.1 Horario (`schedule`)

| Par | Factor | Razón |
|---|---|---|
| day + day | 1.0 | Mismo ritmo. |
| night + night | 1.0 | Mismo ritmo. |
| day + night | 0.9 | Se complementan: casi no coinciden en casa. |
| mixed + mixed | 0.8 | |
| rotating + rotating | 0.7 | Pueden coincidir o no, según el rol. |
| mixed + cualquier otro | 0.7 | |
| rotating + cualquier otro | 0.6 | |

El orden del par no importa. Evalúa en este orden: coincidencia exacta en la tabla, luego `mixed`, luego `rotating`.

### 2.2 Escalas 1 a 5 (`cleanliness`, `parties`, `guests`)
`factor = 1 - |a - b| / 4`

| Diferencia | Factor |
|---|---|
| 0 | 1.0 |
| 1 | 0.75 |
| 2 | 0.5 |
| 3 | 0.25 |
| 4 | 0.0 |

### 2.3 Presupuesto (`budget`)

Si uno tiene cuarto (el otro es quien busca):

| Condición | Factor |
|---|---|
| `room_rent <= (budget_min + budget_max) / 2` | 1.0 |
| `room_rent <= budget_max` | 0.8 |
| `room_rent <= budget_max * 1.10` | 0.4 |

Si ninguno tiene cuarto:

```
overlap   = min(a.budget_max, b.budget_max) - max(a.budget_min, b.budget_min)
min_width = min(a.budget_max - a.budget_min, b.budget_max - b.budget_min)
ratio     = min_width == 0 ? 1 : min(1, overlap / min_width)
factor    = 0.4 + 0.6 * ratio
```

### 2.4 Fecha de mudanza (`move_in`)
Diferencia absoluta en días entre `move_in_date` de ambos:

| Días | Factor |
|---|---|
| ≤ 15 | 1.0 |
| ≤ 30 | 0.7 |
| ≤ 60 | 0.4 |
| > 60 | 0.1 |

### 2.5 Trabajo desde casa (`home_office`)
Igual → 1.0. Distinto → 0.6.

### 2.6 Edad (`age`)

| Diferencia en años | Factor |
|---|---|
| ≤ 3 | 1.0 |
| ≤ 7 | 0.7 |
| ≤ 12 | 0.4 |
| > 12 | 0.2 |

## 3. Clasificación y etiquetas

### Tipo de cada criterio (para la UI)
- `strength` si `factor >= 0.85`
- `difference` si `factor <= 0.5`
- `neutral` en otro caso

### Etiqueta del puntaje

| Puntaje | Etiqueta |
|---|---|
| 85 a 100 | Muy compatibles |
| 70 a 84 | Compatibles |
| 50 a 69 | Podría funcionar |
| 0 a 49 | Poco compatibles |

## 4. Frases para la explicación

`MatchExplainer` arma la explicación desde el punto de vista de quien mira (`$viewer`) hacia el otro perfil (`$other`). `{name}` es el primer nombre del otro perfil. Las frases evitan adjetivos con género para no tener que concordar.

| Criterio | strength | neutral | difference |
|---|---|---|---|
| schedule | day + day o night + night: "Los dos tienen horario {de día\|de noche}." Day + night: "Sus horarios se complementan: casi no coinciden en casa." | "Sus horarios no siempre coinciden; conviene platicarlo." | (no ocurre, el mínimo es 0.6) |
| cleanliness | "Le dan la misma importancia al orden." | "Le dan una importancia parecida al orden." | "{name} le da {más\|menos} importancia al orden que tú." |
| budget | Ver tabla de presupuesto abajo. | | |
| parties | "Piensan igual sobre las reuniones en casa." | "Tienen una idea parecida sobre las reuniones en casa." | "{name} hace reuniones en casa {más\|menos} seguido que tú." |
| guests | "Reciben visitas con la misma frecuencia." | "Reciben visitas con una frecuencia parecida." | "{name} recibe visitas {más\|menos} seguido que tú." |
| move_in | "Sus fechas de mudanza coinciden." | "Sus fechas de mudanza están a unas semanas de distancia." | "Sus fechas de mudanza están separadas por más de un mes." |
| home_office | Ambos sí: "Los dos trabajan desde casa." Ambos no: "Ninguno de los dos trabaja desde casa." | "{name} trabaja desde casa y tú no." o "Tú trabajas desde casa y {name} no." | (no ocurre) |
| age | "Tienen edades cercanas." | "Hay algunos años de diferencia entre ustedes." | "Hay una diferencia de edad grande." |

Para escalas 1 a 5, "más" se usa cuando el valor del otro es mayor que el del viewer.

### Frases de presupuesto según perspectiva

| Situación | strength | neutral | difference |
|---|---|---|---|
| El viewer busca y el otro tiene cuarto | "La renta queda dentro de tu presupuesto." | "La renta está en la parte alta de tu presupuesto." | "La renta está un poco arriba de tu presupuesto." |
| El viewer tiene cuarto y el otro busca | "Tu renta queda dentro del presupuesto de {name}." | "Tu renta está en la parte alta del presupuesto de {name}." | "Tu renta está un poco arriba del presupuesto de {name}." |
| Ninguno tiene cuarto | "Sus presupuestos coinciden." | "Sus presupuestos coinciden en parte." | "Sus presupuestos apenas se cruzan." |

### Frases cortas para las tarjetas (`highlights`)
Máximo tres, tomadas de los criterios `strength` con más puntos:

| Criterio | Frase corta |
|---|---|
| schedule | Horarios compatibles |
| cleanliness | Mismo nivel de orden |
| budget | Dentro del presupuesto (o "Presupuestos parecidos" si ninguno tiene cuarto) |
| parties | Igual con las reuniones |
| guests | Igual con las visitas |
| move_in | Fechas de mudanza cercanas |
| home_office | Mismo esquema de trabajo |
| age | Edades cercanas |

### Armado del texto de explicación

1. Toma hasta tres criterios `strength`, ordenados por puntos de mayor a menor, y escribe sus frases.
2. Si hay criterios `difference`, agrega "A tomar en cuenta:" seguido de sus frases.
3. Si no hay ninguna `difference`, agrega la frase del criterio `neutral` con menos puntos, si existe.
4. Une todo con espacios.

## 5. Estructura de clases

```php
namespace App\Services\Compatibility;

final class CriterionResult
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly int $weight,
        public readonly float $factor,
        public readonly string $kind,      // strength | neutral | difference
        public readonly string $sentence,  // frase desde la perspectiva del viewer
        public readonly string $highlight, // frase corta para tarjetas
    ) {}

    public function points(): float
    {
        return $this->weight * $this->factor;
    }
}

final class CompatibilityResult
{
    /** @param CriterionResult[] $criteria */
    public function __construct(
        public readonly int $score,
        public readonly string $label,
        public readonly array $criteria,
    ) {}

    /** @return string[] máximo 3 */
    public function highlights(): array { /* strengths por puntos desc */ }

    public function explanation(): string { /* sección 4 */ }
}

final class CompatibilityService
{
    public const WEIGHTS = [
        'schedule' => 20, 'cleanliness' => 20, 'budget' => 15, 'parties' => 15,
        'guests' => 10, 'move_in' => 10, 'home_office' => 5, 'age' => 5,
    ];

    public function passesHardFilters(RoomieProfile $a, RoomieProfile $b): bool;

    /** $viewer define la perspectiva de las frases; el número no cambia. */
    public function evaluate(RoomieProfile $viewer, RoomieProfile $other): CompatibilityResult;
}
```

Las funciones de cada factor deben ser métodos privados puros (reciben valores, devuelven `float`) para poder probarlos sin base de datos.

## 6. Ejemplos verificados

Estos perfiles existen en los datos semilla (`06-DATOS-SEMILLA.md`) y en las pruebas.

| Campo | Mariana (viewer) | Andrea | Daniela |
|---|---|---|---|
| type | seeking_room | offering_room | offering_room |
| age | 24 | 27 | 30 |
| gender / preferencia | female / female | female / female | female / any |
| schedule | day | day | night |
| cleanliness | 4 | 5 | 2 |
| parties | 2 | 2 | 3 |
| guests | 2 | 4 | 2 |
| works_from_home | no | sí | no |
| has_pets / accepts_pets | no / sí | sí (un gato) / sí | no / sí |
| smokes / accepts_smokers | no / no | no / no | no / no |
| move_in_date | 2026-12-15 | 2026-12-01 | 2027-01-10 |
| presupuesto | 3,500 a 5,000 | | |
| cuarto | | Tequisquiapan, $4,200 | Centro Histórico, $3,800 |
| colonias preferidas | Tequisquiapan, Jardín, Centro Histórico, Del Valle | | |

### Mariana y Andrea → 88 (Muy compatibles)

| Criterio | Factor | Puntos | Tipo |
|---|---|---|---|
| schedule (day + day) | 1.0 | 20 | strength |
| cleanliness (4 vs 5) | 0.75 | 15 | neutral |
| budget (4,200 ≤ 4,250) | 1.0 | 15 | strength |
| parties (2 vs 2) | 1.0 | 15 | strength |
| guests (2 vs 4) | 0.5 | 5 | difference |
| move_in (14 días) | 1.0 | 10 | strength |
| home_office (no vs sí) | 0.6 | 3 | neutral |
| age (3 años) | 1.0 | 5 | strength |
| **Total** | | **88** | |

Explicación esperada desde Mariana: "Los dos tienen horario de día. La renta queda dentro de tu presupuesto. Piensan igual sobre las reuniones en casa. A tomar en cuenta: Andrea recibe visitas más seguido que tú."

(Budget y parties empatan con 15 puntos. Ante un empate se conserva el orden de la tabla de pesos, por eso presupuesto va antes que reuniones. `usort` es estable desde PHP 8, así que basta con ordenar la lista ya en el orden de la tabla.)

### Mariana y Daniela → 80 (Compatibles)

| Criterio | Factor | Puntos | Tipo |
|---|---|---|---|
| schedule (day + night) | 0.9 | 18 | strength |
| cleanliness (4 vs 2) | 0.5 | 10 | difference |
| budget (3,800 ≤ 4,250) | 1.0 | 15 | strength |
| parties (2 vs 3) | 0.75 | 11.25 | neutral |
| guests (2 vs 2) | 1.0 | 10 | strength |
| move_in (26 días) | 0.7 | 7 | neutral |
| home_office (no vs no) | 1.0 | 5 | strength |
| age (6 años) | 0.7 | 3.5 | neutral |
| **Total** | | **79.75 → 80** | |

### Sofía no aparece
Sofía tiene cuarto en Jardín por $4,000 pero `smokes = true`, y Mariana tiene `accepts_smokers = false`. Falla el filtro 1.6.

## 7. Casos de prueba (Pest, `tests/Unit/CompatibilityServiceTest.php`)

Crea los perfiles en memoria con `RoomieProfile::make([...])` y asigna relaciones con `setRelation()` para no depender de la base de datos cuando sea posible.

1. Mariana vs Andrea: pasa filtros y el puntaje es 88 con etiqueta "Muy compatibles".
2. Mariana vs Daniela: puntaje 80 con etiqueta "Compatibles".
3. Simetría: `evaluate(a, b)->score === evaluate(b, a)->score` para ambos pares anteriores.
4. Tipos: dos `seeking_room` no pasan; dos `offering_room` no pasan; dos `seeking_partner` sí pasan.
5. Presupuesto con cuarto: máximo 5,000; renta 5,600 no pasa; renta 5,400 pasa con factor 0.4.
6. Presupuesto sin cuarto: 3,000 a 5,000 vs 4,000 a 6,000 → factor 0.7. 3,000 a 4,000 vs 4,500 a 6,000 → no pasa.
7. Colonia: cuarto en Lomas 4ª Sección y preferidas solo Centro Histórico → no pasa. Sin colonias preferidas → pasa.
8. Mascotas: A con mascota y B que no acepta → no pasa, en ambos sentidos.
9. Tabaco: Mariana vs Sofía → no pasa.
10. Género: preferencia `female` contra `gender = male` → no pasa; contra `non_binary` → no pasa; `any` → pasa.
11. Etiquetas: 85 → "Muy compatibles", 84 → "Compatibles", 50 → "Podría funcionar", 49 → "Poco compatibles".
12. Explicación de Mariana vs Andrea igual al texto esperado de la sección 6.
