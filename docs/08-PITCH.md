# 08. Pitch

Duración objetivo: 3 minutos (ajusta al tiempo que indiquen los organizadores). Lo más importante es la demo en vivo: prueba que lo construiste y que funciona.

## Guion

### 1. El problema (30 segundos)
"¿Cómo encuentras roomie hoy en San Luis? En grupos de Facebook. Publicas tu número, le escribes a desconocidos y te enteras de que trabaja de noche, fuma o hace fiestas cuando ya vives con esa persona. Y aquí hay miles de personas en esa situación: estudiantes foráneos de la UASLP y el Tec, y gente que llega a trabajar a la zona industrial, muchas veces en turnos rotativos."

Si durante el día alcanzas a preguntarle a 5 o 10 asistentes cómo encontraron roomie, menciona el resultado aquí ("De 8 personas que pregunté hoy, 6 lo hicieron por Facebook"). Un dato real del día pesa mucho.

### 2. La solución (20 segundos)
"DepaMatch te muestra qué tan compatible eres con alguien antes de escribirse. Llenas un perfil de convivencia de dos minutos: horario, orden, visitas, presupuesto y colonia. Y tomamos en cuenta algo que ninguna app genérica considera: los turnos de la industria."

### 3. Demo en vivo (1 minuto 30 segundos)
Ten la sesión de Mariana abierta antes de empezar.

1. "Ella es Mariana, viene de Zacatecas a estudiar la maestría." Muestra Explorar: "Ve primero a las personas más compatibles."
2. Señala que Sofía no aparece: "Sofía tiene un cuarto en una colonia que le interesa, pero fuma y Mariana no acepta fumadores. Ni siquiera se la mostramos."
3. Abre el perfil de Andrea: "88% de compatibilidad, y le decimos por qué: mismo horario, la renta está en su presupuesto, piensan igual sobre las reuniones. Y también le decimos la diferencia: Andrea recibe más visitas. Ser honestos con las diferencias es lo que da confianza."
4. Muestra "Cómo conviven" con las escalas de Tú y Andrea.
5. Toca "Me interesa": aparece el match. "Andrea ya había marcado que le interesaba Mariana. Ahora, y solo ahora, se desbloquea el WhatsApp." Toca el botón y deja que se abra el chat.
6. "En ningún momento el teléfono de Andrea estuvo visible antes del match."

### 4. Hacia dónde crece (30 segundos)
"Siguientes pasos: verificación de identidad, y alianzas con universidades y empresas de la zona industrial que reciben gente foránea cada mes. El modelo de negocio: perfiles destacados, verificación de pago y convenios con inmobiliarias que tienen cuartos por rentar."

### 5. Cierre (10 segundos)
"DepaMatch: conoce con quién vas a vivir antes de mudarte."

## Plan B de la demo

- Si falla el internet: corre todo en local antes de empezar y usa la laptop sin depender de la red. El botón de WhatsApp es lo único que necesita conexión; si no hay, muestra el enlace generado.
- Si algo se rompe en vivo: ten grabado un video corto del flujo completo (grábalo en la fase 10) y cámbiate a él sin disculparte demasiado.
- Corre `php artisan migrate:fresh --seed` justo antes de presentar para que el match con Andrea esté disponible.

## Preguntas probables de los jueces

**¿Cómo evitan perfiles falsos o fraudes?**
"Hoy: el teléfono solo se muestra con interés mutuo, nunca guardamos la dirección exacta y cualquiera puede reportar un perfil. Siguiente paso: verificación de identidad, que además es parte del modelo de negocio."

**¿Cómo calculan la compatibilidad?**
"Primero filtros que no se negocian: tipo de búsqueda, presupuesto, colonia, mascotas, tabaco y preferencia de género. Luego un puntaje ponderado de ocho criterios: horario y orden pesan más, después presupuesto y reuniones, luego visitas, fecha de mudanza, trabajo desde casa y edad. Los pesos son ajustables y la idea es calibrarlos con datos de quién termina viviendo junto."

**¿Por qué no usar Facebook o un portal de anuncios?**
"Porque esos te dicen cuánto cuesta el cuarto, no con quién vas a vivir. Lo que falla en la convivencia no es el precio: son los horarios, el orden y las visitas."

**¿Por qué el tema de los turnos?**
"Porque San Luis tiene una zona industrial enorme y mucha gente trabaja de noche o en turnos rotativos. Alguien de noche y alguien de día pueden convivir perfecto porque casi no coinciden; dos personas con turnos rotativos pueden chocar. Eso lo modelamos directamente."

**¿Cómo consiguen usuarios al inicio?**
"Con los lugares donde llega la gente nueva: universidades al inicio de semestre y áreas de recursos humanos de las plantas que reciben personal foráneo. Para ellos es un beneficio para sus nuevos ingresos."

**¿Qué harían con más tiempo?**
"Verificación de identidad, chat dentro de la app, fotos de los cuartos y un modelo que aprenda de qué matches terminan en mudanza."

## Lista de verificación antes de subir

- [ ] Base reiniciada con `migrate:fresh --seed`.
- [ ] Sesión de Mariana abierta en Explorar.
- [ ] Teléfono de Andrea es uno real con permiso.
- [ ] Video de respaldo listo.
- [ ] Brillo de pantalla al máximo y zoom del navegador ajustado para el proyector.
- [ ] Ensayaste con cronómetro al menos dos veces.
