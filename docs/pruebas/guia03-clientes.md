# Pruebas unitarias del módulo Clientes (Guía 03)

- **Fecha:** 03/12/2026
- **Responsable:** Tu Nombre
- **Módulo:** Clientes (CRUD con Blade y Form Requests)

| Caso | Acción | Resultado esperado | Obtenido | RF/RN |
| :--- | :--- | :--- | :---: | :---: |
| CP01 | Abrir `/clientes` | 10 clientes por página, total de registros y paginación | OK | RF05 |
| CP02 | Buscar un DNI existente | Muestra únicamente al cliente coincidente | OK | RF05 |
| CP03 | Buscar parte de un apellido en minúsculas | Muestra coincidencias sin distinguir mayúsculas (`ilike`) | OK | RF05 |
| CP04 | Con búsqueda activa, ir a la página 2 | La URL conserva el parámetro `?buscar=` | OK | RF05 |
| CP05 | Guardar formulario vacío | Mensajes de error en español en campos obligatorios | OK | RF04 |
| CP06 | Ingresar DNI de 7 dígitos | Error «El DNI debe tener exactamente 8 dígitos.» y conserva datos | OK | RF04 |
| CP07 | Ingresar DNI de un cliente existente | Error «Ya existe un cliente con este DNI.» | OK | RN01 |
| CP08 | Ingresar celular `812345678` | Error «El celular debe empezar con 9.» | OK | RF04 |
| CP09 | Registrar un cliente válido | Redirige a la ficha del cliente con aviso verde | OK | RF04 |
| CP10 | Editar solo el celular del cliente | Actualiza sin error de DNI duplicado y muestra aviso verde | OK | RF06 |
| CP11 | Editar con el DNI de otro cliente | Error «Ya existe un cliente con este DNI.» | OK | RF06, RN01 |
| CP12 | Eliminar un cliente con órdenes de servicio | Aviso rojo indicando que tiene órdenes; el registro permanece | OK | RF07 |
| CP13 | Eliminar el cliente nuevo (sin órdenes) desde su ficha | Aviso verde y redirección al listado | OK | RF07 |
| CP14 | Abrir `/clientes/99999` | Página 404 Not Found | OK | RF05 |