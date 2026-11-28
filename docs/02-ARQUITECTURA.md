# 02. Arquitectura

## Stack

| Capa | Tecnología | Nota |
|---|---|---|
| Backend | Laravel | Creado con `laravel new` y el starter kit de React. |
| Frontend | React + TypeScript vía Inertia | Páginas en `resources/js/pages`. Sin API REST separada. |
| UI | Tailwind + shadcn/ui | Componentes ya incluidos en `resources/js/components/ui`. |
| Auth | La del starter kit | Registro, login, recuperación de contraseña y ajustes de cuenta ya funcionan. |
| Base de datos | SQLite | Archivo `database/database.sqlite`. |
| Pruebas | Pest | Prioridad: el servicio de compatibilidad. |

Revisa las versiones exactas en `composer.json` y `package.json` antes de usar APIs específicas.

### Por qué este stack

Una sola persona, 12 horas. Inertia evita construir y mantener una API y la autenticación del lado del frontend; el starter kit entrega login, registro y layouts listos; SQLite no requiere servidor de base de datos.

## Estructura de carpetas (archivos nuevos)

```
app/
  Enums/
    ProfileType.php
    Gender.php
    GenderPreference.php
    Occupation.php
    Schedule.php
    ReportReason.php
  Http/
    Controllers/
      RoomieProfileController.php   # create, store, edit, update
      ExploreController.php         # feed ordenado por compatibilidad
      ProfileViewController.php     # detalle de un perfil con desglose
      InterestController.php        # "Me interesa"
      MatchController.php           # lista de matches mutuos
      ReportController.php          # reportar perfil
    Middleware/
      EnsureRoomieProfile.php       # redirige al cuestionario si no hay perfil
    Requests/
      StoreRoomieProfileRequest.php
      UpdateRoomieProfileRequest.php
      StoreReportRequest.php
    Resources/
      ProfileCardResource.php       # tarjeta del feed (sin teléfono)
      ProfileDetailResource.php     # detalle (sin teléfono)
      MatchResource.php             # incluye whatsapp_url
  Models/
    RoomieProfile.php
    Neighborhood.php
    Interest.php
    Report.php
  Services/
    Compatibility/
      CompatibilityService.php
      CompatibilityResult.php
      CriterionResult.php
      MatchExplainer.php            # explicación por plantilla (y luego IA opcional)
    ExploreFeed.php                 # arma el feed de un perfil (lo usan el controlador y las pruebas)
database/
  migrations/                       # ver 03-MODELO-DATOS.md
  seeders/
    NeighborhoodSeeder.php
    RoomieProfileSeeder.php
    DemoScenarioSeeder.php
resources/js/
  pages/
    roomie-profile/create.tsx       # cuestionario por pasos
    roomie-profile/edit.tsx
    explore/index.tsx
    profiles/show.tsx
    matches/index.tsx
  components/
    compatibility-badge.tsx
    profile-card.tsx
    criterion-row.tsx
    initials-avatar.tsx
    step-indicator.tsx
  types/
    roomie.ts                       # interfaces compartidas
tests/
  Unit/CompatibilityServiceTest.php
  Feature/PrivacyTest.php
```

Sigue la convención de nombres de archivos y carpetas que ya usa el starter kit. Si el starter kit usa otra convención (mayúsculas, carpetas), adáptate a la existente.

## Rutas

Todas requieren `auth` y `verified` si el starter kit lo usa en sus rutas protegidas. Las marcadas con "perfil" requieren además el middleware `EnsureRoomieProfile`.

| Método | URI | Nombre | Controlador | Perfil |
|---|---|---|---|---|
| GET | `/perfil/crear` | `roomie-profile.create` | RoomieProfileController@create | No |
| POST | `/perfil` | `roomie-profile.store` | RoomieProfileController@store | No |
| GET | `/mi-perfil` | `roomie-profile.edit` | RoomieProfileController@edit | Sí |
| PUT | `/mi-perfil` | `roomie-profile.update` | RoomieProfileController@update | Sí |
| GET | `/explorar` | `explore` | ExploreController@index | Sí |
| GET | `/perfiles/{roomieProfile}` | `profiles.show` | ProfileViewController@show | Sí |
| POST | `/perfiles/{roomieProfile}/interes` | `profiles.interest` | InterestController@store | Sí |
| POST | `/perfiles/{roomieProfile}/reportar` | `profiles.report` | ReportController@store | Sí |
| GET | `/matches` | `matches.index` | MatchController@index | Sí |

Notas:

- Los nombres usan el prefijo `roomie-profile` para no chocar con las rutas `profile.*` de ajustes de cuenta del starter kit.
- `/dashboard` del starter kit debe redirigir a `/explorar`, y el destino después del login también debe ser `/explorar`. Busca dónde define el starter kit la redirección tras autenticación y cámbiala ahí.
- `/perfil/crear` redirige a `/mi-perfil` si el usuario ya tiene perfil.
- `profiles.show` responde 404 si el perfil es el propio, está inactivo o no pasa los filtros obligatorios contra el perfil del usuario (no se puede ver por URL a alguien que no aparecería en el feed).

### Navegación

Reemplaza los enlaces del menú del starter kit por: Explorar, Matches, Mi perfil. Conserva el menú de cuenta (ajustes, cerrar sesión).

## Flujo de datos y privacidad

Inertia serializa las props como JSON dentro del HTML de la página. Cualquier dato en las props lo puede ver quien abra el código fuente.

- Explorar y Detalle usan `ProfileCardResource` y `ProfileDetailResource`, que listan campos de forma explícita y **no incluyen** `phone`, `email`, `user_id` ni fechas internas.
- Solo `MatchResource` incluye `whatsapp_url`, y solo se usa en `MatchController`, que filtra por interés mutuo.
- Los datos compartidos globales del starter kit (por ejemplo, el usuario autenticado) solo deben contener datos del propio usuario.
- Existe una prueba de feature (`PrivacyTest`) que verifica que la respuesta de `/explorar` y `/perfiles/{id}` no contiene el teléfono de otros usuarios.

## Explorar: cómo se calcula el feed

La lógica vive en `App\Services\ExploreFeed::for(RoomieProfile $viewer)`, que devuelve una colección de pares `[profile, result]` ya ordenada. `ExploreController` solo la llama y transforma el resultado con `ProfileCardResource`. Así las pruebas del escenario de demo pueden usar el feed sin pasar por HTTP.

Para el MVP el cálculo se hace en PHP, sin consultas complejas:

1. Cargar todos los perfiles activos excepto el propio, con su colonia y colonias preferidas.
2. Excluir los que el usuario ya marcó "Me interesa" o reportó.
3. Filtrar con `CompatibilityService::passesHardFilters()`.
4. Calcular `CompatibilityService::score()` para cada uno.
5. Ordenar por puntaje descendente.

Con unos cientos de perfiles esto es instantáneo. Escalarlo (precálculo, colas) queda como `TODO(post-hackaton)`.

## Configuración (.env)

Las variables del starter kit más:

```
APP_NAME=DepaMatch
APP_LOCALE=es
APP_FAKER_LOCALE=es_MX

# Opcional, solo para el extra de explicación con IA
AI_API_KEY=
AI_MODEL=
```

Si `AI_API_KEY` está vacía, `MatchExplainer` usa la explicación por plantilla. La app nunca debe fallar por no tener IA configurada.

## Despliegue

- Plan A (seguro): correr la demo en tu laptop con `composer run dev` y presentarla desde ahí.
- Plan B (si sobra tiempo): desplegar en un servicio que soporte Laravel (por ejemplo Laravel Cloud o Railway). Revisa hoy en la noche cuál te funciona y si tiene costo.
- Con SQLite en un servidor efímero, la base se reinicia en cada despliegue. Agrega `php artisan migrate --force --seed` al proceso de arranque para que siempre existan los datos de demo.
- Después de desplegar, ejecuta `npm run build` localmente o en el servidor según el servicio, y prueba registro, Explorar y Matches desde el celular.
