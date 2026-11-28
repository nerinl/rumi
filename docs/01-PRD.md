# 01. Documento de producto (PRD)

## Resumen

DepaMatch conecta a personas que buscan con quién compartir vivienda en San Luis Potosí. Cada persona llena un perfil de estilo de vida y la app le muestra perfiles ordenados por porcentaje de compatibilidad, explicando en qué coinciden y en qué difieren. Cuando dos personas se marcan "Me interesa" mutuamente, se desbloquea el contacto por WhatsApp.

## Problema

Hoy, en SLP, encontrar roomie se resuelve en grupos de Facebook y anuncios genéricos:

- No hay filtros de convivencia: te enteras de que la otra persona trabaja de noche, fuma o hace fiestas cuando ya vives con ella.
- Publicas tu teléfono a desconocidos desde el primer mensaje.
- Nadie considera la realidad local de los turnos rotativos de la zona industrial.

## Usuarios

| Segmento | Situación típica |
|---|---|
| Estudiantes foráneos | Llegan a estudiar a la UASLP, el Tec u otras universidades; presupuesto ajustado. |
| Trabajadores de la zona industrial | Operadores e ingenieros con turnos diurnos, nocturnos o rotativos; buscan vivir cerca de la planta. |
| Profesionistas reubicados | Llegan por trabajo, a veces desde otro país (plantas automotrices); buscan algo amueblado y rápido. |
| Personas con cuarto disponible | Tienen casa o departamento y quieren compartir la renta con alguien compatible. |

## Propuesta de valor

"Sabes qué tan compatibles son antes de escribirse."

## Tipos de perfil

Cada usuario tiene exactamente un perfil de roomie con uno de estos tipos:

| Tipo (código) | Etiqueta en la UI | Descripción |
|---|---|---|
| `seeking_room` | Busco cuarto | Quiere mudarse a un lugar que ya existe. |
| `offering_room` | Tengo cuarto | Tiene un cuarto libre en su casa o departamento. |
| `seeking_partner` | Busco con quién rentar | Quiere encontrar a alguien para rentar juntos un lugar nuevo. |

Qué tipos se ven entre sí (definido formalmente en `04-COMPATIBILIDAD.md`):

| Tú eres | Ves perfiles de tipo |
|---|---|
| Busco cuarto | Tengo cuarto |
| Tengo cuarto | Busco cuarto, Busco con quién rentar |
| Busco con quién rentar | Busco con quién rentar, Tengo cuarto |

## Historias de usuario del MVP

### H1. Registro e inicio de sesión
Como visitante quiero crear una cuenta con nombre, correo y contraseña para usar la app.
- Se usa la autenticación del starter kit, sin cambios funcionales.
- Después de iniciar sesión, si el usuario no tiene perfil de roomie, se le redirige al cuestionario. Si ya lo tiene, va a Explorar.

### H2. Cuestionario de perfil
Como usuario nuevo quiero llenar mi perfil en pasos cortos para que la app sepa con quién soy compatible.
- Cuatro pasos: tipo de perfil, datos básicos, vivienda, estilo de vida (detalle en `05-PANTALLAS-UI.md`).
- Los campos de vivienda cambian según el tipo: quien busca indica presupuesto y colonias; quien ofrece indica colonia, renta y datos del cuarto.
- Se guarda al final del último paso; los errores de validación se muestran en el paso correspondiente.
- Puede editar su perfil después desde "Mi perfil".

### H3. Explorar perfiles compatibles
Como usuario con perfil quiero ver perfiles ordenados por compatibilidad para encontrar rápido a los mejores candidatos.
- Solo aparecen perfiles que pasan los filtros obligatorios (tipo, presupuesto, colonia, mascotas, tabaco, preferencia de género).
- Cada tarjeta muestra: avatar con iniciales, nombre, edad, ocupación, colonia(s), presupuesto o renta, porcentaje y hasta tres coincidencias principales.
- Orden: mayor porcentaje primero.
- No aparecen: mi propio perfil, perfiles que ya marqué "Me interesa", perfiles que reporté.
- Si no hay resultados, se muestra un estado vacío que sugiere ampliar colonias o presupuesto desde "Mi perfil".

### H4. Ver detalle de un perfil
Como usuario quiero ver el detalle de un perfil y el desglose de compatibilidad para decidir si me interesa.
- Muestra toda la información pública del perfil (nunca teléfono ni correo).
- Muestra el porcentaje, el desglose por criterio y una explicación en lenguaje natural de coincidencias y diferencias.
- Botones: "Me interesa" y "Reportar perfil".

### H5. Me interesa y match mutuo
Como usuario quiero marcar "Me interesa" en un perfil y, si la otra persona también lo hizo, poder contactarla.
- Marcar "Me interesa" crea un registro de interés. No se puede duplicar.
- Si ya existía el interés inverso, hay match: se lleva al usuario a Matches y se abre un diálogo con el botón "Escribir por WhatsApp".
- Si no, se regresa a Explorar con el aviso "Listo. Si {nombre} también marca que le interesas, aparecerá en tus matches." y la persona desaparece del feed. (No se envían notificaciones en el MVP.)

### H6. Lista de matches
Como usuario quiero ver mis matches mutuos con un botón para escribirles por WhatsApp.
- Solo aparecen interesados mutuos.
- El botón abre `https://wa.me/52XXXXXXXXXX?text=...` con un mensaje prellenado.
- Si no hay matches, estado vacío con enlace a Explorar.

### H7. Reportar perfil
Como usuario quiero reportar un perfil sospechoso o inapropiado para que no lo vuelva a ver.
- Formulario corto: motivo (lista) y detalle opcional.
- Tras reportar, el perfil deja de aparecer para quien reportó.
- No hay panel de moderación en el MVP; los reportes solo se guardan.

## Extras, solo si sobra tiempo (en este orden)

1. Explicación del match generada con IA, con la explicación por plantilla como respaldo.
2. Filtros rápidos en Explorar (por tipo de perfil y por colonia).
3. Desplegar en un servidor público para que los jueces lo prueben desde su celular.

## Fuera de alcance

No se construye en el hackatón:

- Chat dentro de la app (se usa WhatsApp tras el match).
- Subida de fotos (se usan avatares con iniciales).
- Mapas o geolocalización.
- Verificación de identidad, pagos, suscripciones.
- Notificaciones por correo o push.
- Panel de administración o moderación.
- Bloqueo de usuarios distinto de reportar.
- Varios perfiles por usuario.

## Seguridad y privacidad

- Teléfono y correo nunca aparecen fuera de la pantalla de matches, y ahí solo el teléfono de matches mutuos.
- Solo se guarda la colonia, nunca la dirección.
- Reportar oculta el perfil para quien reporta.
- En el pitch se presenta la verificación de identidad como siguiente paso.

## Criterios de éxito para la demo

- Un juez puede crear un perfil en menos de 2 minutos desde su celular.
- El usuario de demo ve su mejor match arriba con un porcentaje alto y una explicación clara.
- "Me interesa" sobre ese perfil produce un match instantáneo y el botón de WhatsApp funciona.
- Ningún teléfono aparece en el código fuente de Explorar ni del detalle de perfil.

## Modelo de negocio (para el pitch, no se construye)

- Perfil destacado: aparecer más arriba por una semana.
- Verificación de identidad de pago, con insignia visible.
- Alianzas con inmobiliarias y administradores de propiedades para publicar cuartos.
- Convenios con universidades y empresas de la zona industrial que reciben gente foránea.
