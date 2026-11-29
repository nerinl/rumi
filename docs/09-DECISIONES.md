# 09. Decisiones

Decisiones tomadas en la fase 0, después de revisar los documentos y el starter kit. **Si este documento contradice a cualquier otro de `docs/`, manda este.**

## 1. Hechos verificados del starter kit

No son decisiones, pero las siguientes fases los dan por hechos.

| Paquete | Versión instalada |
|---|---|
| Laravel | 12.74 |
| inertia-laravel | 2.0 |
| @inertiajs/react | 2.0 |
| React | 19.0 |
| Tailwind | 4.0 |
| Pest | 3.8 |
| PHP | 8.2 |

- Las rutas protegidas del starter kit usan solo `auth` (no `verified`). Las rutas nuevas usan solo `auth`, más `EnsureRoomieProfile` donde corresponda.
- La redirección después de autenticarse está repetida en cada controlador de `app/Http/Controllers/Auth/` (`AuthenticatedSessionController`, `RegisteredUserController`, `ConfirmablePasswordController`, `EmailVerificationNotificationController`, `EmailVerificationPromptController`, `VerifyEmailController`). Hay que cambiar todas a `explore`.
- `/dashboard` también está escrito directamente en `app-sidebar.tsx`, `app-header.tsx` y `welcome.tsx`.
- No hay componente de toast. Los avisos se muestran con un `Alert` que se cierra solo a los 4 segundos (plan B de `05-PANTALLAS-UI.md`).
- No existen `Switch`, `Textarea` ni RadioGroup en `components/ui`.

## 2. Componentes de UI

No se instalan paquetes nuevos. En lugar de los componentes que menciona `05-PANTALLAS-UI.md` y no existen:

| Necesidad | Componente |
|---|---|
| Opciones sí/no (amueblado, baño propio, trabajo desde casa, mascotas, tabaco) | `Checkbox` con `Label` |
| Elegir una opción (tipo de perfil, género, horario, preferencia de género, escalas 1 a 5, motivo del reporte) | `ToggleGroup` con `type="single"` |
| Texto largo (bio, descripción del cuarto, detalles del reporte) | `<textarea>` nativo con clases de Tailwind que imiten al `Input` |
| Listas largas (ocupación, colonia del cuarto) | `Select`, que ya existe |

## 3. Layout y navegación

- Las páginas de la app usan `app-header-layout` en lugar del layout con sidebar.
- Se sigue usando la navegación de `05-PANTALLAS-UI.md`: Explorar, Matches y Mi perfil, más el menú de cuenta.

## 4. Textos e idioma

- Solo se traducen al español las pantallas de login y registro del starter kit. El resto de las pantallas de cuenta (recuperar contraseña, verificar correo, ajustes) se quedan en inglés: `TODO(post-hackaton): traducir el resto de auth y ajustes`.
- En `.env.example`: `APP_NAME=DepaMatch` y `APP_LOCALE=es`.

## 5. Configuración

- El teléfono de Andrea se lee de la variable `DEMO_WHATSAPP_PHONE` (a través de `config/`, no con `env()` directo en el seeder). Si está vacía, se usa un número ficticio con el formato `444000XXXX`.
- `.env.example` incluye `DEMO_WHATSAPP_PHONE=` vacío.
- Se quita el `quote` de los datos compartidos en `HandleInertiaRequests`.

## 6. Servicios de compatibilidad

- Los servicios (`CompatibilityService`, `MatchExplainer`, `ExploreFeed`) son **instancias inyectadas** por el contenedor, no métodos estáticos. Si un documento dice estático (por ejemplo `ExploreFeed::for()`), se ignora y se usa `$feed->for($viewer)`.
- El método del servicio es `evaluate(RoomieProfile $viewer, RoomieProfile $other): CompatibilityResult`. Donde `02-ARQUITECTURA.md` dice `score()`, se usa `evaluate()`.
- `MatchExplainer` arma las frases: la `sentence` y el `highlight` de cada criterio, desde la perspectiva del viewer. `CompatibilityResult::explanation()` solo las une según la sección 4 de `04-COMPATIBILIDAD.md`.

## 7. Props y Resources

### Ocupación
`occupation` muestra `occupation_detail` si existe; si no, la etiqueta del enum `Occupation`.

### Colonias
Si un perfil que busca no eligió colonias, `neighborhoods` llega vacío y la tarjeta dice "en cualquier colonia" (por ejemplo, "Busca cuarto en cualquier colonia").

### Criterios
El Resource transforma cada `CriterionResult` de PHP al tipo de TypeScript: `points` sale del método `points()` y `highlight` se incluye como campo.

### Comparación para "Cómo conviven"
`ProfileDetail` agrega un campo `comparison` con los valores del viewer y del otro perfil. Mandar los valores del propio viewer está permitido: son sus datos.

```ts
export interface ScaleComparison {
  key: 'cleanliness' | 'parties' | 'guests';
  label: string;      // 'Orden'
  min_label: string;  // 'Me da igual el desorden'
  max_label: string;  // 'Necesito todo en su lugar'
  viewer: number;     // 1..5
  other: number;      // 1..5
}

export interface FactComparison {
  key: 'schedule' | 'home_office' | 'pets' | 'smoking';
  label: string;      // 'Horario'
  viewer: string;     // 'De día'
  other: string;      // 'De día'
}

export interface ProfileComparison {
  scales: ScaleComparison[];
  facts: FactComparison[];
}

// En ProfileDetail:
comparison: ProfileComparison;
```

### Nuevo match
`flash.new_match_id` es el **id del perfil** (`roomie_profiles.id`) con el que se hizo match, y coincide con `MatchItem.id`.

## 8. Reglas de acceso

| Caso | Respuesta |
|---|---|
| `GET /perfiles/{id}` de un perfil propio, inactivo, que no pasa los filtros obligatorios **o que el viewer reportó** | 404 |
| `POST /perfiles/{id}/interes` o `POST /perfiles/{id}/reportar` hacia un perfil propio, inactivo o que no pasa los filtros obligatorios | 404 |

## 9. Validación

En `UpdateRoomieProfileRequest`, la regla `after_or_equal:today` de `move_in_date` solo aplica si la fecha es distinta de la que ya tiene guardada el perfil. Así Mariana puede editar su perfil aunque su fecha de mudanza ya haya pasado. En `StoreRoomieProfileRequest` la regla aplica siempre.

## 10. Matches

El diálogo de nuevo match muestra también la URL de WhatsApp en texto (además del botón), por si no hay internet durante la demo y hay que enseñar el enlace generado.

## 11. Datos semilla

Los datos que faltan de Sofía, Paola y Luis se inventan con estas restricciones:

- **Sofía Navarro:** mujer, prefiere `female` o `any`, cuarto en Jardín por 4,000, `smokes = true`. Todos sus demás campos deben pasar los filtros contra Mariana, para que **solo** falle el filtro de tabaco.
- **Paola Gutiérrez:** mujer, prefiere `female` o `any`, no fuma, cuarto en Lomas 4ª Sección por 6,000. Falla por colonia y por presupuesto, como dice `06-DATOS-SEMILLA.md`.
- **Luis:** se le agrega apellido y bio. Los demás datos son los de `06-DATOS-SEMILLA.md`.

## 12. Modelo de datos

`neighborhoods.rent_min`, `rent_max` y `reference` se quedan en la tabla aunque ninguna pantalla los use.

## 13. Pruebas

- `tests/Pest.php` extiende `TestCase` también en `Unit`, **sin** `RefreshDatabase`, para que `RoomieProfile::make()` con casts funcione en las pruebas unitarias.
- Cuando el destino después de autenticarse cambie a `/explorar`, se actualizan las pruebas del starter kit que esperan `dashboard` (`AuthenticationTest`, `RegistrationTest`, `EmailVerificationTest`, `DashboardTest`) para que esperen el nuevo comportamiento. No se borran.

## 14. Nombre del producto

En la interfaz el producto se llama **Rumi**, no DepaMatch: logo, título de la pestaña (`APP_NAME=Rumi`) y mensaje prellenado de WhatsApp ("hicimos match en Rumi"). Donde los demás documentos digan "DepaMatch" en un texto visible, se usa "Rumi". Los identificadores internos (carpeta, `config/depamatch.php`, correos `@depamatch.test` de los datos semilla) se quedan igual.
