# 07. Plan de trabajo y prompts para Cursor

Doce horas, una persona. Cada fase tiene un objetivo, un prompt listo para pegar en Cursor (modo Agent, modelo Claude), y una lista de verificación. No avances de fase sin pasar la verificación y hacer commit.

Las horas son relativas al inicio del hackatón.

## Antes del evento (hoy en la noche)

- [ ] Proyecto creado con el starter kit de React, `AGENTS.md` y `docs/` en la raíz, primer commit hecho (ver `README.md`).
- [ ] `composer run dev` funciona y puedes registrarte.
- [ ] Cursor abre el proyecto y responde con un modelo Claude en modo Agent.
- [ ] Revisaste las reglas del hackatón sobre código previo.
- [ ] Validaste nombres de colonias y rangos de renta en `06-DATOS-SEMILLA.md`.
- [ ] Decidiste qué número de WhatsApp tendrá Andrea en la demo.
- [ ] Laptop cargada, cargador, y datos en el celular por si falla el internet del lugar.

## Consejos para trabajar con el agente

- Abre un **chat nuevo por fase**. `AGENTS.md` se carga solo; los documentos los mencionas con `@`.
- Pide que lea antes de escribir. Si la respuesta no cuadra con los documentos, dile cuál sección contradice.
- Revisa los cambios antes de aceptarlos, sobre todo en archivos del starter kit.
- Si te atoras más de 20 minutos en un error, regresa al último commit y vuelve a pedir el cambio en pasos más chicos.

### Prompt de rescate para errores

```
Tengo este error:

[pega el error completo]

Antes de cambiar código: lee los archivos involucrados, explícame la causa en dos o tres frases y propón el cambio mínimo para arreglarlo. No toques nada que no tenga que ver con el error.
```

---

## Fase 0. Arranque (0:00 a 0:15)

**Objetivo:** que el agente entienda el proyecto y detectar dudas antes de escribir código.

```
Lee @AGENTS.md y todos los documentos de @docs. No escribas código todavía.

1. Resume en 10 líneas qué vamos a construir.
2. Revisa composer.json, package.json y la estructura de resources/js y routes del starter kit, y dime: versión de Laravel, de Inertia y de React; dónde está la redirección después del login; qué componentes de shadcn/ui ya existen; si hay un componente de toast.
3. Lista contradicciones o huecos que encuentres en los documentos.
```

Verificación: el resumen es correcto y resolviste las dudas que importan.

## Fase 1. Datos (0:15 a 1:15)

**Objetivo:** enums, migraciones, modelos y relaciones.

```
Implementa la capa de datos según @docs/03-MODELO-DATOS.md:

1. Los enums en app/Enums con label() y options().
2. Las migraciones de neighborhoods, roomie_profiles, neighborhood_roomie_profile, interests y reports.
3. Los modelos RoomieProfile, Neighborhood, Interest y Report con casts, relaciones y los métodos hasRoom(), isMutualMatchWith() y whatsappUrl(). phone debe estar en $hidden.
4. La relación roomieProfile() en User.
5. Las factories de RoomieProfile y Neighborhood (las usaremos en pruebas).

No crees controladores ni páginas todavía. Al terminar, dime qué comando correr para verificar.
```

Verificación:
- [ ] `php artisan migrate:fresh` corre sin errores.
- [ ] En `php artisan tinker`, `RoomieProfile::factory()->create()` funciona.
- [ ] Commit: "Modelo de datos".

## Fase 2. Algoritmo de compatibilidad (1:15 a 2:30)

**Objetivo:** el corazón del producto, con pruebas.

```
Implementa el algoritmo según @docs/04-COMPATIBILIDAD.md, que es la fuente de verdad:

1. CriterionResult, CompatibilityResult, CompatibilityService y MatchExplainer en app/Services/Compatibility, con la estructura de la sección 5. Usa solo la explicación por plantilla (sin IA).
2. Las pruebas de la sección 7 en tests/Unit/CompatibilityServiceTest.php con Pest, usando los perfiles de Mariana, Andrea, Daniela y Sofía de la sección 6. Crea los perfiles en memoria.
3. Corre php artisan test y arregla hasta que todo pase.

Los números esperados (88 y 80) y el texto de la explicación están verificados: si la prueba no da eso, el error está en la implementación, no en el documento.
```

Verificación:
- [ ] `php artisan test` en verde.
- [ ] Commit: "Algoritmo de compatibilidad con pruebas".

## Fase 3. Datos semilla y feed (2:30 a 3:15)

**Objetivo:** datos realistas y el feed calculado.

```
1. Implementa App\Services\ExploreFeed según @docs/02-ARQUITECTURA.md (sección "Explorar: cómo se calcula el feed").
2. Implementa NeighborhoodSeeder, DemoScenarioSeeder y RoomieProfileSeeder según @docs/06-DATOS-SEMILLA.md, y regístralos en DatabaseSeeder en ese orden.
3. Crea tests/Feature/DemoScenarioTest.php con los puntos 1, 2 y 3 de la sección 4 de ese documento (el punto 4 lo agregamos cuando exista "Me interesa").
4. Corre php artisan migrate:fresh --seed y php artisan test.
```

Verificación:
- [ ] El seeder corre sin errores y genera 54 perfiles en total (40 generados y 14 del escenario de demo).
- [ ] La prueba confirma el orden Andrea, Daniela, Fernanda, Regina, Karla, Itzel.
- [ ] Commit: "Seeders y feed".

## Fase 4. Cuestionario de perfil (3:15 a 5:15)

**Objetivo:** que un usuario nuevo pueda crear su perfil. Es la pantalla más larga; no la pulas todavía.

```
Implementa el registro del perfil de roomie:

1. Middleware EnsureRoomieProfile y las rutas de @docs/02-ARQUITECTURA.md (por ahora solo roomie-profile.create y roomie-profile.store; deja las demás para después).
2. Cambia la redirección después del login y de /dashboard para que vaya a /explorar. Mientras /explorar no exista, crea una página temporal que diga "Explorar".
3. StoreRoomieProfileRequest con las reglas de @docs/03-MODELO-DATOS.md.
4. RoomieProfileController@create y @store. create envía las opciones de los enums y el catálogo de colonias.
5. La página resources/js/pages/roomie-profile/create.tsx con los 4 pasos descritos en @docs/05-PANTALLAS-UI.md (pantalla 2), usando useForm de Inertia y componentes de shadcn/ui. Si el servidor devuelve errores, salta al primer paso que tenga un campo con error.
6. Reemplaza los enlaces de navegación del starter kit por Explorar, Matches y Mi perfil.

Textos exactamente como en el documento de pantallas.
```

Verificación:
- [ ] Un usuario nuevo se registra y llega al cuestionario.
- [ ] Probaste los dos caminos del paso 3 (busco y tengo cuarto).
- [ ] Un error de validación te regresa al paso correcto.
- [ ] Commit: "Cuestionario de perfil".

## Descanso (5:15 a 6:00)

Come lejos de la pantalla. En serio: la segunda mitad del día depende de esto.

## Fase 5. Explorar y detalle (6:00 a 7:30)

**Objetivo:** ver perfiles compatibles y el desglose.

```
Implementa Explorar y el detalle de perfil:

1. ProfileCardResource y ProfileDetailResource con los campos de los tipos ProfileCard y ProfileDetail de @docs/03-MODELO-DATOS.md. Nunca incluyas phone, email ni user_id.
2. ExploreController@index usando ExploreFeed y ProfileViewController@show (404 si el perfil es propio, inactivo o no pasa los filtros obligatorios).
3. Los tipos en resources/js/types/roomie.ts.
4. Las páginas explore/index.tsx y profiles/show.tsx y los componentes profile-card, compatibility-badge, criterion-row e initials-avatar según @docs/05-PANTALLAS-UI.md (pantallas 3 y 4).
5. El botón "Me interesa" puede quedar visible pero sin acción por ahora.
```

Verificación:
- [ ] Con `mariana@depamatch.test` ves a Andrea primero con 88 y la explicación esperada.
- [ ] El detalle muestra el desglose y la comparación de escalas.
- [ ] En el código fuente de la página (Ctrl+U) no aparece ningún teléfono.
- [ ] Se ve bien a 390 px.
- [ ] Commit: "Explorar y detalle".

## Fase 6. Me interesa, matches y reportes (7:30 a 8:30)

**Objetivo:** cerrar el flujo completo de la demo.

```
Implementa:

1. InterestController@store: crea el interés (sin duplicar). Si ya existía el interés inverso, redirige a /matches con flash new_match_id; si no, redirige a /explorar con flash success. Textos de @docs/05-PANTALLAS-UI.md.
2. MatchController@index y MatchResource con whatsapp_url y el mensaje prellenado según quién tiene cuarto. Página matches/index.tsx con el diálogo de nuevo match.
3. ReportController@store con StoreReportRequest y el diálogo de reporte en el detalle. Un perfil reportado desaparece del feed de quien reporta.
4. Comparte flash.success y flash.new_match_id en HandleInertiaRequests y muéstralos como se indica en el documento de pantallas.
5. Agrega el punto 4 a tests/Feature/DemoScenarioTest.php.
```

Verificación:
- [ ] Como Mariana, "Me interesa" en Andrea abre el diálogo de match y el botón de WhatsApp abre el chat con el mensaje.
- [ ] "Me interesa" en Daniela muestra el aviso y Daniela desaparece del feed.
- [ ] Reportar oculta el perfil.
- [ ] `php artisan test` en verde.
- [ ] Commit: "Matches, WhatsApp y reportes".

**A partir de aquí la demo ya funciona de punta a punta.** Todo lo que sigue es mejora.

## Fase 7. Inicio, Mi perfil y sistema visual (8:30 a 9:30)

```
1. Reemplaza la página de bienvenida por la pantalla de Inicio de @docs/05-PANTALLAS-UI.md (pantalla 1).
2. Implementa roomie-profile.edit y roomie-profile.update reutilizando los campos del cuestionario en una sola página (pantalla 7). Al cambiar de tipo, limpia los campos que no correspondan.
3. Aplica el sistema visual del documento: tokens de color mapeados a las variables de shadcn, tipografías, radios y solo modo claro. Revisa que no queden etiquetas en mayúsculas ni flechas en botones.
```

Verificación:
- [ ] Inicio claro en celular.
- [ ] Editar perfil cambia los resultados de Explorar.
- [ ] Commit: "Inicio, edición y estilo".

## Fase 8. Privacidad y pruebas en celular (9:30 a 10:15)

```
1. Crea tests/Feature/PrivacyTest.php: como Mariana, la respuesta de /explorar y de /perfiles/{andrea} no contiene el teléfono de Andrea; la de /matches sí contiene el de Lucía.
2. Revisa todas las páginas a 390 px de ancho y corrige desbordes, textos cortados y áreas táctiles menores a 44 px.
3. Revisa que todos los textos visibles estén en español y sigan las reglas del documento de pantallas.
```

Verificación:
- [ ] Pruebas en verde.
- [ ] Recorriste el flujo completo desde tu celular (con la IP local de tu laptop o desplegado).
- [ ] Commit: "Privacidad y ajustes móviles".

## Fase 9. Extras opcionales (10:15 a 11:00)

Solo si todo lo anterior está en verde. Elige **uno**:

**Opción A: explicación con IA**

```
Agrega a MatchExplainer una explicación generada con IA según @docs/02-ARQUITECTURA.md (variables AI_API_KEY y AI_MODEL). Envía al modelo solo el desglose de criterios y los primeros nombres, nunca teléfonos. Pide 2 o 3 frases en español de México, tuteando. Timeout de 8 segundos, guarda el resultado en caché por par de perfiles, y si no hay clave o falla, usa la explicación por plantilla. Las pruebas existentes deben seguir pasando sin clave configurada.
```

**Opción B: despliegue**
Sigue la sección "Despliegue" de `02-ARQUITECTURA.md`. Si en 30 minutos no queda, presenta desde tu laptop.

## Fase 10. Congelar código y pitch (11:00 a 12:00)

- 11:00: **no se escribe más código nuevo**, solo arreglos de errores graves.
- `php artisan migrate:fresh --seed` para dejar la demo en estado limpio (el interés de Andrea hacia Mariana vuelve a existir).
- Prepara el pitch con `08-PITCH.md` y ensáyalo dos veces con cronómetro.
- Deja abiertas en el navegador: Inicio, y una sesión como Mariana en Explorar.

## Si vas atrasado: qué recortar (en este orden)

1. Extras de la fase 9.
2. Mi perfil (edición): los datos de demo no la necesitan; el estado vacío puede apuntar al cuestionario.
3. Reportar perfil: menciónalo en el pitch como siguiente paso.
4. Pantalla de Inicio personalizada: deja una versión mínima con título y botón.

Nunca se recorta: cuestionario, Explorar, detalle con explicación, "Me interesa" con match y WhatsApp.
