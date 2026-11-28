# 03. Modelo de datos

La tabla `users` es la del starter kit y no se modifica. Todo lo del dominio vive en tablas nuevas.

## Diagrama de relaciones

```
users 1 ── 1 roomie_profiles ── * neighborhood_roomie_profile * ── 1 neighborhoods
                  │  └── room_neighborhood_id ─────────────────────── neighborhoods
                  ├── * interests (from_profile_id / to_profile_id)
                  └── * reports   (reporter_profile_id / reported_profile_id)
```

## Tablas

### `neighborhoods`
Catálogo de colonias de SLP y zona conurbada. Se llena con seeder (`06-DATOS-SEMILLA.md`).

| Columna | Tipo | Notas |
|---|---|---|
| id | id | |
| name | string, único | "Tequisquiapan" |
| rent_min | unsignedInteger | Renta mensual de referencia por cuarto, en MXN. Ilustrativa. |
| rent_max | unsignedInteger | |
| reference | string, nullable | Texto de apoyo, por ejemplo "Cerca de la zona industrial". |
| timestamps | | |

### `roomie_profiles`
Un perfil por usuario.

| Columna | Tipo | Notas |
|---|---|---|
| id | id | |
| user_id | foreignId → users, único, cascadeOnDelete | |
| type | string | Enum `ProfileType`. |
| age | unsignedTinyInteger | 18 a 99. |
| gender | string | Enum `Gender`. |
| occupation | string | Enum `Occupation`. |
| occupation_detail | string(80), nullable | "Maestría en la UASLP", "Operador en planta automotriz". |
| bio | text, nullable | Máximo 500 caracteres. |
| phone | string(10) | 10 dígitos, sin lada de país. **Privado.** |
| schedule | string | Enum `Schedule`. |
| cleanliness | unsignedTinyInteger | 1 (relajado) a 5 (muy ordenado). |
| parties | unsignedTinyInteger | 1 (nunca reuniones en casa) a 5 (reuniones seguido). |
| guests | unsignedTinyInteger | 1 (casi nunca visitas) a 5 (visitas muy seguido). |
| works_from_home | boolean | |
| has_pets | boolean | |
| accepts_pets | boolean | |
| smokes | boolean | |
| accepts_smokers | boolean | |
| roommate_gender_preference | string | Enum `GenderPreference`. |
| move_in_date | date | Para quien busca: cuándo quiere mudarse. Para quien ofrece: disponible desde. |
| budget_min | unsignedInteger, nullable | Solo `seeking_room` y `seeking_partner`. |
| budget_max | unsignedInteger, nullable | Solo `seeking_room` y `seeking_partner`. |
| room_neighborhood_id | foreignId → neighborhoods, nullable, nullOnDelete | Solo `offering_room`. |
| room_rent | unsignedInteger, nullable | Solo `offering_room`. Renta mensual del cuarto. |
| room_furnished | boolean, nullable | Solo `offering_room`. |
| room_private_bathroom | boolean, nullable | Solo `offering_room`. |
| room_description | text, nullable | Solo `offering_room`. Máximo 500 caracteres. |
| is_active | boolean, default true | Los inactivos no aparecen en ningún lado. |
| timestamps | | |

No existe columna de dirección. Solo se guarda la colonia.

### `neighborhood_roomie_profile`
Colonias aceptables para quien busca. Vacío significa "cualquier colonia".

| Columna | Tipo | Notas |
|---|---|---|
| neighborhood_id | foreignId → neighborhoods, cascadeOnDelete | |
| roomie_profile_id | foreignId → roomie_profiles, cascadeOnDelete | |
| | único (neighborhood_id, roomie_profile_id) | |

### `interests`
Un "Me interesa" de un perfil hacia otro. El match es la existencia de ambos sentidos.

| Columna | Tipo | Notas |
|---|---|---|
| id | id | |
| from_profile_id | foreignId → roomie_profiles, cascadeOnDelete | |
| to_profile_id | foreignId → roomie_profiles, cascadeOnDelete | |
| timestamps | | |
| | único (from_profile_id, to_profile_id) | |

### `reports`

| Columna | Tipo | Notas |
|---|---|---|
| id | id | |
| reporter_profile_id | foreignId → roomie_profiles, cascadeOnDelete | |
| reported_profile_id | foreignId → roomie_profiles, cascadeOnDelete | |
| reason | string | Enum `ReportReason`. |
| details | text, nullable | Máximo 500 caracteres. |
| timestamps | | |
| | único (reporter_profile_id, reported_profile_id) | Usar `firstOrCreate`. |

## Enums (`app/Enums`)

Todos son PHP backed enums de tipo string con un método `label(): string` en español. Agrega también un método estático `options(): array` que devuelva `[['value' => ..., 'label' => ...], ...]` para pasarlo a los selects del frontend.

### `ProfileType`
| Valor | Etiqueta |
|---|---|
| `seeking_room` | Busco cuarto |
| `offering_room` | Tengo cuarto |
| `seeking_partner` | Busco con quién rentar |

### `Gender`
| Valor | Etiqueta |
|---|---|
| `female` | Mujer |
| `male` | Hombre |
| `non_binary` | No binario |

### `GenderPreference`
| Valor | Etiqueta |
|---|---|
| `any` | Me da igual |
| `female` | Solo mujeres |
| `male` | Solo hombres |

### `Occupation`
| Valor | Etiqueta |
|---|---|
| `student` | Estudiante |
| `plant_worker` | Trabajo en planta o industria |
| `professional` | Profesionista |
| `health_worker` | Trabajo en salud |
| `self_employed` | Trabajo por mi cuenta |
| `other` | Otro |

### `Schedule`
| Valor | Etiqueta | Descripción para el formulario |
|---|---|---|
| `day` | De día | Salgo en la mañana y regreso en la tarde o noche. |
| `night` | De noche | Trabajo o estudio de noche y duermo de día. |
| `rotating` | Turnos rotativos | Mi horario cambia por semanas o por rol. |
| `mixed` | Variable | No tengo un horario fijo. |

### `ReportReason`
| Valor | Etiqueta |
|---|---|
| `fake_profile` | Parece un perfil falso |
| `scam` | Posible fraude |
| `inappropriate` | Contenido inapropiado |
| `other` | Otro motivo |

## Modelos (`app/Models`)

### `RoomieProfile`
- `casts`: enums para `type`, `gender`, `occupation`, `schedule`, `roommate_gender_preference`; booleanos; `move_in_date` como `date`.
- Relaciones:
  - `user(): BelongsTo`
  - `roomNeighborhood(): BelongsTo` (Neighborhood, `room_neighborhood_id`)
  - `preferredNeighborhoods(): BelongsToMany` (Neighborhood, tabla `neighborhood_roomie_profile`)
  - `sentInterests(): HasMany` (Interest, `from_profile_id`)
  - `receivedInterests(): HasMany` (Interest, `to_profile_id`)
- Métodos útiles:
  - `hasRoom(): bool` → `type === ProfileType::OfferingRoom`
  - `isMutualMatchWith(RoomieProfile $other): bool`
  - `whatsappUrl(string $message): string` → `https://wa.me/52{phone}?text=` + mensaje codificado con `rawurlencode`.
- `$hidden`: `phone`. Así, aunque alguien serialice el modelo por error, el teléfono no sale.

### `User` (del starter kit)
- Agregar `roomieProfile(): HasOne`.

### `Neighborhood`, `Interest`, `Report`
Modelos simples con sus relaciones `BelongsTo` correspondientes.

## Validación del perfil (Form Requests)

Antes de validar (`prepareForValidation`), quitar espacios, guiones y paréntesis de `phone`.

| Campo | Regla |
|---|---|
| type | required, enum ProfileType |
| age | required, integer, entre 18 y 99 |
| gender | required, enum Gender |
| occupation | required, enum Occupation |
| occupation_detail | nullable, string, max 80 |
| bio | nullable, string, max 500 |
| phone | required, regex `/^\d{10}$/` |
| schedule | required, enum Schedule |
| cleanliness, parties, guests | required, integer, entre 1 y 5 |
| works_from_home, has_pets, accepts_pets, smokes, accepts_smokers | required, boolean |
| roommate_gender_preference | required, enum GenderPreference |
| move_in_date | required, date, after_or_equal:today |
| budget_min | `exclude_if:type,offering_room`, required, integer, min 500, max 50000 |
| budget_max | `exclude_if:type,offering_room`, required, integer, gte:budget_min, max 50000 |
| neighborhood_ids | `exclude_if:type,offering_room`, nullable, array |
| neighborhood_ids.* | integer, exists:neighborhoods,id |
| room_neighborhood_id | `exclude_unless:type,offering_room`, required, exists:neighborhoods,id |
| room_rent | `exclude_unless:type,offering_room`, required, integer, min 500, max 50000 |
| room_furnished, room_private_bathroom | `exclude_unless:type,offering_room`, required, boolean |
| room_description | `exclude_unless:type,offering_room`, nullable, string, max 500 |

Al guardar, poner en `null` los campos que no corresponden al tipo (si alguien cambia de "Busco cuarto" a "Tengo cuarto", se limpian presupuesto y colonias preferidas, y viceversa).

Mensajes de error en español: configura `APP_LOCALE=es` y agrega las traducciones de validación en `lang/es/validation.php` (con los atributos en español en la sección `attributes`), o define `messages()` y `attributes()` en los Form Requests. Lo que sea más rápido.

## Tipos de TypeScript (`resources/js/types/roomie.ts`)

```ts
export interface Option<T extends string = string> {
  value: T;
  label: string;
}

export type ProfileType = 'seeking_room' | 'offering_room' | 'seeking_partner';
export type CriterionKind = 'strength' | 'neutral' | 'difference';

export interface CriterionResult {
  key: string;      // 'schedule', 'cleanliness', ...
  label: string;    // 'Horario'
  weight: number;   // 20
  factor: number;   // 0..1
  points: number;   // weight * factor
  kind: CriterionKind;
  sentence: string; // frase en español para la explicación
}

export interface ProfileCard {
  id: number;
  first_name: string;
  initials: string;
  age: number;
  type: Option<ProfileType>;
  occupation: string;          // etiqueta + detalle, ya formateado
  neighborhoods: string[];     // colonia del cuarto o colonias preferidas
  money_label: string;         // "Renta: $4,200" o "Presupuesto: $3,500 a $5,000"
  score: number;               // 0..100
  score_label: string;         // "Muy compatibles"
  highlights: string[];        // máximo 3 frases cortas de coincidencias
}

export interface ProfileDetail extends ProfileCard {
  bio: string | null;
  schedule: string;
  lifestyle: { label: string; value: string }[];
  room: null | {
    neighborhood: string;
    rent_label: string;
    furnished: boolean;
    private_bathroom: boolean;
    description: string | null;
  };
  move_in_label: string;       // "Disponible desde el 1 de diciembre"
  breakdown: CriterionResult[];
  explanation: string;
  already_interested: boolean;
}

export interface MatchItem {
  id: number;
  first_name: string;
  initials: string;
  age: number;
  occupation: string;
  score: number;
  whatsapp_url: string;        // solo existe en matches mutuos
}
```

`first_name` es la primera palabra de `users.name`. Nunca se envía el nombre completo, el correo ni el teléfono en `ProfileCard` ni en `ProfileDetail`.
