Sistema de Reservas de Espacios de Trabajo
1. Descripción

Sistema web donde los administradores publican espacios de trabajo (escritorios, oficinas, salas de reuniones) con horarios y tarifas, y los clientes los buscan, reservan y pagan en línea sin que se crucen los horarios.

2. Actores
Administrador: publica y gestiona espacios, horarios y tarifas, y consulta las reservas.
Cliente: busca, reserva, paga y cancela reservas.
3. Requerimientos funcionales
RF01. Registrarse, iniciar sesión, cerrar sesión y recuperar la contraseña.
RF02. Dos roles, administrador y cliente, con acceso restringido según el rol.
RF03. El administrador gestiona ubicaciones (crear, editar, listar y eliminar).
RF04. El administrador gestiona espacios con nombre, tipo, capacidad, servicios, imagen y tarifas por hora y por día.
RF05. El administrador define el horario de apertura de cada espacio y lo publica u oculta.
RF06. El cliente ve el catálogo de espacios publicados y los filtra por ciudad, tipo, capacidad y precio.
RF07. El cliente consulta el detalle de un espacio y sus horarios libres en una fecha.
RF08. El cliente reserva un espacio indicando fecha, hora de inicio y hora de fin.
RF09. El sistema impide reservas que se crucen con otra del mismo espacio o que estén fuera del horario de apertura.
RF10. El sistema calcula el total y muestra un resumen antes del pago.
RF11. El cliente paga la reserva en línea (pasarela en modo de pruebas) y el sistema registra el pago.
RF12. El cliente ve sus reservas y las cancela; las reservas sin pago vencen y liberan el horario.
RF13. El administrador ve las reservas de sus espacios.
4. Requerimientos no funcionales
RNF01. Seguridad: contraseñas cifradas, rutas protegidas por rol, validación en el servidor y protección CSRF.
RNF02. Integridad: dos usuarios no pueden reservar el mismo espacio en el mismo horario; se valida dentro de una transacción con bloqueo.
RNF03. Disponibilidad actual: los horarios libres se consultan a la base de datos en cada solicitud.
RNF04. Usabilidad: interfaz clara y adaptable a celulares.
RNF05. Rendimiento: listados paginados e índices en las reservas por espacio y fecha.
RNF06. Mantenibilidad: arquitectura MVC de Laravel, pruebas del cruce de reservas y README de instalación.